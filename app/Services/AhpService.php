<?php

namespace App\Services;

use App\Models\AhpComparison;
use App\Models\AhpPeriod;
use App\Models\AhpResult;
use App\Models\AhpWeight;
use App\Models\Criterion;
use Illuminate\Support\Facades\DB;

class AhpService
{
    public const RANDOM_INDEX = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
    ];

    /**
     * Calculate AHP matrix, normalized matrix, priority weights, and consistency metrics.
     *
     * @param array<int, array<int, float>> $matrix 0-indexed NxN matrix
     * @return array<string, mixed>
     */
    public function calculate(array $matrix): array
    {
        $n = count($matrix);
        $colSums = array_fill(0, $n, 0.0);

        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += (float) $matrix[$i][$j];
            }
        }

        $normalized = [];
        $weights = [];

        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $val = $colSums[$j] > 0 ? ((float) $matrix[$i][$j] / $colSums[$j]) : 0.0;
                $normalized[$i][$j] = round($val, 6);
                $rowSum += $val;
            }
            $weights[$i] = round($rowSum / $n, 6);
        }

        // Lambda max = average of (weighted sum vector / priority weight)
        $lambdaPerCriteria = [];
        $lambdaSum = 0.0;

        for ($i = 0; $i < $n; $i++) {
            $weightedSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $weightedSum += (float) $matrix[$i][$j] * $weights[$j];
            }
            $lambdaI = $weights[$i] > 0 ? ($weightedSum / $weights[$i]) : 0.0;
            $lambdaPerCriteria[$i] = round($lambdaI, 6);
            $lambdaSum += $lambdaI;
        }

        $lambdaMax = round($lambdaSum / $n, 6);
        $ci = $n > 1 ? round(($lambdaMax - $n) / ($n - 1), 6) : 0.0;
        $ri = self::RANDOM_INDEX[$n] ?? 1.12;
        $cr = $ri > 0 ? round($ci / $ri, 6) : 0.0;
        $isConsistent = $cr <= 0.10;

        return [
            'n' => $n,
            'matrix' => $matrix,
            'col_sums' => array_map(fn ($v) => round($v, 4), $colSums),
            'normalized' => $normalized,
            'weights' => $weights,
            'lambda_per_criteria' => $lambdaPerCriteria,
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'is_consistent' => $isConsistent,
        ];
    }

    /**
     * Save pairwise comparisons, calculated weights, and consistency result for a period.
     */
    public function savePeriodCalculation(AhpPeriod $period, array $matrix, ?int $userId = null): array
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $result = $this->calculate($matrix);

        if (!$result['is_consistent']) {
            throw new \InvalidArgumentException(
                'Matriks tidak konsisten (CR = ' . number_format($result['cr'], 4, ',', '.') . ' > 0,10). Perbaiki perbandingan berpasangan terlebih dahulu.'
            );
        }

        DB::transaction(function () use ($period, $criteria, $matrix, $result, $userId) {
            foreach ($criteria as $i => $critI) {
                foreach ($criteria as $j => $critJ) {
                    AhpComparison::updateOrCreate(
                        [
                            'ahp_period_id' => $period->id,
                            'criteria_i_id' => $critI->id,
                            'criteria_j_id' => $critJ->id,
                        ],
                        ['value' => (float) $matrix[$i][$j]]
                    );
                }

                AhpWeight::updateOrCreate(
                    [
                        'ahp_period_id' => $period->id,
                        'criteria_id' => $critI->id,
                    ],
                    [
                        'normalized_avg' => $result['weights'][$i],
                        'weight' => $result['weights'][$i],
                        'lambda_contribution' => $result['lambda_per_criteria'][$i],
                    ]
                );
            }

            AhpResult::updateOrCreate(
                ['ahp_period_id' => $period->id],
                [
                    'lambda_max' => $result['lambda_max'],
                    'ci' => $result['ci'],
                    'ri' => $result['ri'],
                    'cr' => $result['cr'],
                    'is_consistent' => $result['is_consistent'],
                    'calculated_at' => now(),
                    'calculated_by' => $userId,
                ]
            );
        });

        return $result;
    }

    /**
     * Load the NxN matrix for a given AHP period.
     */
    public function getMatrixForPeriod(AhpPeriod $period): array
    {
        $criteria = Criterion::orderBy('sort_order')->get();
        $comparisons = AhpComparison::where('ahp_period_id', $period->id)->get();

        $map = [];
        foreach ($comparisons as $comp) {
            $map[$comp->criteria_i_id][$comp->criteria_j_id] = (float) $comp->value;
        }

        $matrix = [];
        foreach ($criteria as $i => $critI) {
            foreach ($criteria as $j => $critJ) {
                $matrix[$i][$j] = $map[$critI->id][$critJ->id] ?? 1.0;
            }
        }

        return $matrix;
    }
}
