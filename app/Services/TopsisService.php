<?php

namespace App\Services;

use App\Models\AhpPeriod;
use App\Models\CalculationDetail;
use App\Models\CalculationResult;
use App\Models\Criterion;
use App\Models\Order;
use App\Models\Recommendation;
use App\Models\SupplierAssessment;
use App\Models\SupplierRanking;
use Illuminate\Support\Facades\DB;

class TopsisService
{
    public function calculateForOrder(
        Order $order,
        AhpPeriod $period,
        ?int $userId = null
    ): CalculationResult {

        $criteria = Criterion::orderBy('sort_order')->get();

        // Ambil bobot AHP dari periode yang dipilih/aktif.
        $weights = $period->weights()->pluck('weight', 'criteria_id');
        $ahpResult = $period->result;

        if ($weights->isEmpty()) {
            throw new \RuntimeException(
                'Bobot AHP periode ini belum dihitung atau disimpan.'
            );
        }

        if ($ahpResult && !$ahpResult->is_consistent) {
            throw new \RuntimeException(
                'Bobot AHP belum konsisten. CR harus <= 0,10.'
            );
        }

        // Ambil penilaian supplier untuk pesanan ini.
        $assessments = SupplierAssessment::where('order_id', $order->id)
            ->get()
            ->groupBy('supplier_id');

        if ($assessments->count() < 2) {
            throw new \RuntimeException(
                'TOPSIS membutuhkan minimal dua supplier yang dinilai.'
            );
        }

        // Pastikan seluruh supplier memiliki nilai untuk setiap kriteria.
        foreach ($assessments as $supplierId => $items) {
            foreach ($criteria as $criterion) {
                $item = $items->firstWhere('criteria_id', $criterion->id);

                if (!$item || $item->raw_value === null) {
                    throw new \RuntimeException(
                        "Penilaian supplier ID {$supplierId} untuk {$criterion->name} belum lengkap."
                    );
                }

                if ((float) $item->raw_value < 0) {
                    throw new \RuntimeException(
                        'Nilai penilaian tidak boleh negatif.'
                    );
                }
            }
        }

        // Bobot harus tersedia untuk seluruh kriteria.
        foreach ($criteria as $criterion) {
            if (!isset($weights[$criterion->id])) {
                throw new \RuntimeException(
                    "Bobot AHP {$criterion->name} belum tersedia."
                );
            }
        }

        return DB::transaction(function () use (
            $order,
            $period,
            $criteria,
            $weights,
            $ahpResult,
            $assessments,
            $userId
        ) {

            $weightsSnapshot = [];

            foreach ($criteria as $criterion) {
                $weightsSnapshot[$criterion->code] =
                    (float) $weights[$criterion->id];
            }

            // Simpan identitas metode dan snapshot bobot AHP.
            $calculation = CalculationResult::create([
                'order_id' => $order->id,
                'ahp_period_id' => $period->id,
                'method' => 'AHP-TOPSIS',
                'ahp_cr_snapshot' => $ahpResult?->cr ?? 0,
                'weights_snapshot' => $weightsSnapshot,
                'is_simulation' => $order->is_simulation,
                'calculated_at' => now(),
                'calculated_by' => $userId,
            ]);

            /*
             * LANGKAH 1:
             * Normalisasi matriks keputusan dengan metode vektor.
             * r_ij = x_ij / sqrt(sum(x_ij^2))
             */

            $denominators = [];

            foreach ($criteria as $criterion) {
                $sumSquares = 0;

                foreach ($assessments as $items) {
                    $item = $items->firstWhere(
                        'criteria_id',
                        $criterion->id
                    );

                    $value = (float) $item->raw_value;
                    $sumSquares += ($value * $value);
                }

                $denominators[$criterion->id] = sqrt($sumSquares);

                if ($denominators[$criterion->id] == 0) {
                    throw new \RuntimeException(
                        "Penyebut normalisasi {$criterion->name} bernilai nol."
                    );
                }
            }

            $normalized = [];
            $weighted = [];

            /*
             * LANGKAH 2:
             * Normalisasi terbobot.
             * y_ij = w_j * r_ij
             */

            foreach ($assessments as $supplierId => $items) {
                foreach ($criteria as $criterion) {
                    $item = $items->firstWhere(
                        'criteria_id',
                        $criterion->id
                    );

                    $raw = (float) $item->raw_value;

                    $r = $raw / $denominators[$criterion->id];

                    $w = (float) $weights[$criterion->id];

                    $y = $w * $r;

                    $normalized[$supplierId][$criterion->id] = $r;
                    $weighted[$supplierId][$criterion->id] = $y;

                    CalculationDetail::create([
                        'calculation_result_id' => $calculation->id,
                        'supplier_id' => $supplierId,
                        'criteria_id' => $criterion->id,
                        'raw_value' => $raw,
                        'normalized_value' => round($r, 8),
                        'weighted_value' => round($y, 8),
                    ]);
                }
            }

            /*
             * LANGKAH 3:
             * Tentukan solusi ideal positif (A+) dan negatif (A-).
             *
             * Benefit: A+ = max, A- = min
             * Cost:    A+ = min, A- = max
             */

            $idealPositive = [];
            $idealNegative = [];

            foreach ($criteria as $criterion) {
                $values = [];

                foreach ($weighted as $supplierId => $row) {
                    $values[] = $row[$criterion->id];
                }

                if ($criterion->attribute === 'cost') {
                    $idealPositive[$criterion->id] = min($values);
                    $idealNegative[$criterion->id] = max($values);
                } else {
                    $idealPositive[$criterion->id] = max($values);
                    $idealNegative[$criterion->id] = min($values);
                }
            }

            /*
             * LANGKAH 4:
             * Hitung jarak solusi ideal positif dan negatif.
             *
             * D+ = sqrt(sum((y_ij - A+j)^2))
             * D- = sqrt(sum((y_ij - A-j)^2))
             *
             * LANGKAH 5:
             * Nilai preferensi:
             * V_i = D- / (D+ + D-)
             */

            $results = [];

            foreach ($weighted as $supplierId => $row) {
                $sumPositive = 0;
                $sumNegative = 0;

                foreach ($criteria as $criterion) {
                    $value = $row[$criterion->id];

                    $sumPositive += pow(
                        $value - $idealPositive[$criterion->id],
                        2
                    );

                    $sumNegative += pow(
                        $value - $idealNegative[$criterion->id],
                        2
                    );
                }

                $dPlus = sqrt($sumPositive);
                $dMinus = sqrt($sumNegative);

                $denominator = $dPlus + $dMinus;

                $preference = $denominator > 0
                    ? $dMinus / $denominator
                    : 0;

                $results[] = [
                    'supplier_id' => $supplierId,
                    'd_plus' => $dPlus,
                    'd_minus' => $dMinus,
                    'final_score' => $preference,
                ];
            }

            // Urutkan nilai preferensi dari terbesar ke terkecil.
            usort($results, function ($a, $b) {
                return $b['final_score'] <=> $a['final_score'];
            });

            $topSupplierId = $results[0]['supplier_id'] ?? null;

            foreach ($results as $index => $result) {
                SupplierRanking::create([
                    'calculation_result_id' => $calculation->id,
                    'supplier_id' => $result['supplier_id'],
                    'final_score' => round($result['final_score'], 8),
                    'rank' => $index + 1,
                    'distance_from_best' => round($result['d_plus'], 8),
                    'd_plus' => round($result['d_plus'], 8),
                    'd_minus' => round($result['d_minus'], 8),
                ]);
            }

            if ($topSupplierId) {
                Recommendation::create([
                    'calculation_result_id' => $calculation->id,
                    'recommended_supplier_id' => $topSupplierId,
                    'status' => 'belum_disimpan',
                ]);
            }

            $order->update([
                'status' => 'rekomendasi_selesai'
            ]);

            return $calculation->load([
                'rankings.supplier',
                'details.criterion',
                'recommendation'
            ]);
        });
    }
}
