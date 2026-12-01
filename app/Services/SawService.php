<?php

namespace App\Services;

use App\Models\AhpPeriod;
use App\Models\CalculationDetail;
use App\Models\CalculationResult;
use App\Models\Criterion;
use App\Models\Order;
use App\Models\Recommendation;
use App\Models\Supplier;
use App\Models\SupplierAssessment;
use App\Models\SupplierRanking;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TOPSISService
{
    /**
     * Compute TOPSIS normalization, weighted scores, and rankings for an order.
     *
     * Benefit: r_ij = x_ij / max(x_j)
     * Cost:    r_ij = min(x_j) / x_ij
     * Score:   V_i  = sum(w_j * r_ij)
     */
    public function calculateForOrder(Order $order, AhpPeriod $period, ?int $userId = null): CalculationResult
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $weights = $period->weights()->pluck('weight', 'criteria_id');
        $ahpResult = $period->result;

        if ($weights->isEmpty()) {
            throw new \RuntimeException('Bobot AHP untuk periode aktif belum dihitung atau disimpan.');
        }

        if ($ahpResult && !$ahpResult->is_consistent) {
            throw new \RuntimeException('Bobot AHP periode aktif belum konsisten (CR > 0,10).');
        }

        // Load all assessments for this order grouped by supplier
        $assessments = SupplierAssessment::where('order_id', $order->id)
            ->get()
            ->groupBy('supplier_id');

        if ($assessments->isEmpty()) {
            throw new \RuntimeException('Belum ada data penilaian supplier untuk pesanan ini.');
        }

        // Compute min/max per criterion across all assessed suppliers
        $extremes = [];
        foreach ($criteria as $criterion) {
            $values = [];
            foreach ($assessments as $supplierId => $items) {
                $item = $items->firstWhere('criteria_id', $criterion->id);
                if ($item) {
                    $values[] = (float) $item->raw_value;
                }
            }

            $extremes[$criterion->id] = [
                'min' => !empty($values) ? min($values) : 0.0,
                'max' => !empty($values) ? max($values) : 0.0,
            ];
        }

        return DB::transaction(function () use ($order, $period, $criteria, $weights, $ahpResult, $assessments, $extremes, $userId) {
            $weightsSnapshot = [];
            foreach ($criteria as $c) {
                $weightsSnapshot[$c->code] = (float) ($weights[$c->id] ?? 0);
            }

            $calcResult = CalculationResult::create([
                'order_id' => $order->id,
                'ahp_period_id' => $period->id,
                'method' => 'AHP-TOPSIS',
                'ahp_cr_snapshot' => $ahpResult ? $ahpResult->cr : 0,
                'weights_snapshot' => $weightsSnapshot,
                'is_simulation' => $order->is_simulation,
                'calculated_at' => now(),
                'calculated_by' => $userId,
            ]);

            $supplierScores = [];

            foreach ($assessments as $supplierId => $items) {
                $totalScore = 0.0;

                foreach ($criteria as $criterion) {
                    $item = $items->firstWhere('criteria_id', $criterion->id);
                    $raw = $item ? (float) $item->raw_value : 0.0;
                    $w = (float) ($weights[$criterion->id] ?? 0.0);

                    if ($criterion->attribute === 'cost') {
                        $min = $extremes[$criterion->id]['min'];
                        $normalized = ($raw > 0 && $min > 0) ? ($min / $raw) : 0.0;
                    } else {
                        $max = $extremes[$criterion->id]['max'];
                        $normalized = $max > 0 ? ($raw / $max) : 0.0;
                    }

                    $normalized = round($normalized, 6);
                    $weighted = round($w * $normalized, 6);
                    $totalScore += $weighted;

                    CalculationDetail::create([
                        'calculation_result_id' => $calcResult->id,
                        'supplier_id' => $supplierId,
                        'criteria_id' => $criterion->id,
                        'raw_value' => $raw,
                        'normalized_value' => $normalized,
                        'weighted_value' => $weighted,
                    ]);
                }

                $supplierScores[] = [
                    'supplier_id' => $supplierId,
                    'final_score' => round($totalScore, 6),
                ];
            }

            // Sort descending by final_score
            usort($supplierScores, fn ($a, $b) => $b['final_score'] <=> $a['final_score']);

            $bestScore = $supplierScores[0]['final_score'] ?? 0.0;
            $topSupplierId = $supplierScores[0]['supplier_id'] ?? null;

            foreach ($supplierScores as $idx => $row) {
                SupplierRanking::create([
                    'calculation_result_id' => $calcResult->id,
                    'supplier_id' => $row['supplier_id'],
                    'final_score' => $row['final_score'],
                    'rank' => $idx + 1,
                    'distance_from_best' => round($bestScore - $row['final_score'], 6),
                ]);
            }

            if ($topSupplierId) {
                Recommendation::create([
                    'calculation_result_id' => $calcResult->id,
                    'recommended_supplier_id' => $topSupplierId,
                    'status' => 'belum_disimpan',
                ]);
            }

            $order->update(['status' => 'rekomendasi_selesai']);

            return $calcResult->load(['rankings.supplier', 'details.criterion', 'recommendation']);
        });
    }
}
