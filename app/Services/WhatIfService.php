<?php

namespace App\Services;

use App\Models\CalculationResult;
use App\Models\Criterion;
use App\Models\Order;
use App\Models\WhatIfResult;
use App\Models\WhatIfSimulation;
use App\Models\WhatIfWeight;
use Illuminate\Support\Facades\DB;

class WhatIfService
{
    /**
     * Run a What-If simulation using existing normalized values from the order's calculation
     * and new simulated weights (must sum to 100%).
     * Does NOT alter operational AHP weights or saved recommendations.
     */
    
public function simulate(Order $order, array $weightPercentages): array
{
    $totalPercent = array_sum($weightPercentages);

    if (abs($totalPercent - 100) > 0.01) {
        throw new \InvalidArgumentException(
            'Total bobot simulasi harus tepat 100%.'
        );
    }

    $calculation = $order->latestCalculation()
        ->with(['details.criterion', 'rankings.supplier'])
        ->first();

    if (!$calculation) {
        throw new \RuntimeException(
            'Pesanan belum memiliki hasil TOPSIS untuk disimulasikan.'
        );
    }

    $criteria = Criterion::orderBy('sort_order')->get();
    $detailsBySupplier = $calculation->details->groupBy('supplier_id');
    $originalRankings = $calculation->rankings->keyBy('supplier_id');

    $weighted = [];

    // 1. Gunakan normalisasi vektor yang tersimpan.
    // 2. Kalikan dengan bobot skenario baru.
    foreach ($detailsBySupplier as $supplierId => $details) {
        foreach ($criteria as $idx => $criterion) {
            $detail = $details->firstWhere('criteria_id', $criterion->id);

            if (!$detail) {
                throw new \RuntimeException(
                    "Data normalisasi {$criterion->name} tidak ditemukan."
                );
            }

            $r = (float) $detail->normalized_value;

            $weight = (
                (float) (
                    $weightPercentages[$criterion->code]
                    ?? $weightPercentages[$idx]
                    ?? 0
                )
            ) / 100;

            $weighted[$supplierId][$criterion->id] = $r * $weight;
        }
    }

    // Tentukan solusi ideal positif dan negatif ulang
    // berdasarkan bobot skenario yang baru.
    $idealPositive = [];
    $idealNegative = [];

    foreach ($criteria as $criterion) {
        $values = [];

        foreach ($weighted as $row) {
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

    // Hitung D+, D-, dan nilai preferensi TOPSIS.
    $simulatedRows = [];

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

        $score = $denominator > 0
            ? $dMinus / $denominator
            : 0;

        $origRank = $originalRankings[$supplierId] ?? null;

        $simulatedRows[] = [
            'supplier_id' => $supplierId,
            'supplier_name' => $origRank?->supplier?->name
                ?? 'Supplier #' . $supplierId,
            'original_score' => $origRank
                ? (float) $origRank->final_score : 0,
            'simulated_score' => round($score, 8),
            'original_rank' => $origRank
                ? (int) $origRank->rank : 0,
            'd_plus' => round($dPlus, 8),
            'd_minus' => round($dMinus, 8),
        ];
    }

    // Peringkat terbesar berdasarkan nilai preferensi.
    usort(
        $simulatedRows,
        fn ($a, $b) =>
            $b['simulated_score'] <=> $a['simulated_score']
    );

    foreach ($simulatedRows as $idx => &$row) {
        $row['simulated_rank'] = $idx + 1;
        $row['rank_change'] =
            $row['original_rank'] - $row['simulated_rank'];
    }

    return $simulatedRows;
}


    /**
     * Persist a What-If simulation explicitly when requested by the user.
     */
    public function saveSimulation(
        Order $order,
        string $name,
        string $scenarioType,
        array $weightPercentages,
        array $results,
        ?int $userId = null
    ): WhatIfSimulation {
        $calculation = $order->latestCalculation;
        $criteria = Criterion::orderBy('sort_order')->get();

        return DB::transaction(function () use ($order, $name, $scenarioType, $weightPercentages, $results, $calculation, $criteria, $userId) {
            $sim = WhatIfSimulation::create([
                'order_id' => $order->id,
                'name' => $name,
                'scenario_type' => $scenarioType,
                'base_ahp_period_id' => $calculation->ahp_period_id,
                'is_saved' => true,
                'created_by' => $userId,
            ]);

            foreach ($criteria as $idx => $criterion) {
                $w = ((float) ($weightPercentages[$criterion->code] ?? $weightPercentages[$idx] ?? 0)) / 100.0;
                WhatIfWeight::create([
                    'simulation_id' => $sim->id,
                    'criteria_id' => $criterion->id,
                    'simulated_weight' => $w,
                ]);
            }

            foreach ($results as $row) {
                WhatIfResult::create([
                    'simulation_id' => $sim->id,
                    'supplier_id' => $row['supplier_id'],
                    'original_score' => $row['original_score'],
                    'simulated_score' => $row['simulated_score'],
                    'original_rank' => $row['original_rank'],
                    'simulated_rank' => $row['simulated_rank'],
                    'rank_change' => $row['rank_change'],
                ]);
            }

            return $sim;
        });
    }
}
