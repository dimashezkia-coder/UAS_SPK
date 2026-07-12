<?php

namespace App\Services;

class AhpService
{
    // Random Index (RI) table for AHP Consistency calculation (size 1 to 10)
    private static $randomIndex = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49
    ];

    /**
     * Calculate AHP Weights and Consistency Ratio (CR).
     *
     * @param array $matrix 2D square matrix where matrix[i][j] is the pairwise comparison value.
     * @return array Contains: 'weights' (array), 'lambda_max' (float), 'ci' (float), 'cr' (float), 'is_consistent' (bool)
     */
    public function calculate(array $matrix): array
    {
        $n = count($matrix);
        if ($n === 0) {
            return [
                'weights' => [],
                'lambda_max' => 0.0,
                'ci' => 0.0,
                'cr' => 0.0,
                'is_consistent' => true
            ];
        }

        if ($n === 1) {
            return [
                'weights' => [0 => 1.0],
                'lambda_max' => 1.0,
                'ci' => 0.0,
                'cr' => 0.0,
                'is_consistent' => true
            ];
        }

        // 1. Calculate column sums
        $columnSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $columnSums[$j] += $matrix[$i][$j];
            }
        }

        // 2. Normalize the matrix and calculate row averages (priority vector / weights)
        $normalizedMatrix = [];
        $weights = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $val = ($columnSums[$j] > 0) ? ($matrix[$i][$j] / $columnSums[$j]) : 0.0;
                $normalizedMatrix[$i][$j] = $val;
                $rowSum += $val;
            }
            $weights[$i] = $rowSum / $n;
        }

        // 3. Calculate Consistency Index (CI) and Consistency Ratio (CR)
        // Find principal eigenvalue (lambda max)
        // A * w
        $aW = array_fill(0, $n, 0.0);
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $aW[$i] += $matrix[$i][$j] * $weights[$j];
            }
        }

        // Lambda max = average of (A * w)_i / w_i
        $lambdaSum = 0.0;
        for ($i = 0; $i < $n; $i++) {
            if ($weights[$i] > 0) {
                $lambdaSum += $aW[$i] / $weights[$i];
            }
        }
        $lambdaMax = $lambdaSum / $n;

        // CI = (lambda_max - n) / (n - 1)
        $ci = ($lambdaMax - $n) / ($n - 1);

        // CR = CI / RI
        $ri = self::$randomIndex[$n] ?? 1.49;
        $cr = ($ri > 0) ? ($ci / $ri) : 0.0;

        // Standard threshold for CR is < 0.1
        $isConsistent = ($cr < 0.1);

        return [
            'weights' => $weights,
            'lambda_max' => round($lambdaMax, 4),
            'ci' => round($ci, 4),
            'cr' => round($cr, 4),
            'is_consistent' => $isConsistent
        ];
    }
}
