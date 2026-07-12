<?php

namespace App\Services;

class TopsisService
{
    /**
     * Calculate TOPSIS rankings.
     *
     * @param array $suppliers Array of models/objects with 'id' and 'name'
     * @param array $criteria Array of models/objects with 'id', 'name', 'type' ('benefit'/'cost'), and 'weight' (float)
     * @param array $evaluations Matrix: [supplier_id][criteria_id] => score (float)
     * @return array Step-by-step details and final rankings.
     */
    public function calculate(array $suppliers, array $criteria, array $evaluations): array
    {
        // 1. Build Decision Matrix (X)
        $matrixX = [];
        foreach ($suppliers as $supplier) {
            foreach ($criteria as $criterion) {
                $score = $evaluations[$supplier->id][$criterion->id] ?? 0.0;
                $matrixX[$supplier->id][$criterion->id] = (float)$score;
            }
        }

        if (empty($suppliers) || empty($criteria)) {
            return [
                'rankings' => [],
                'steps' => []
            ];
        }

        // 2. Normalize Decision Matrix (R)
        // r_ij = x_ij / sqrt(sum_k(x_kj^2))
        $divider = [];
        foreach ($criteria as $criterion) {
            $sumSq = 0.0;
            foreach ($suppliers as $supplier) {
                $score = $matrixX[$supplier->id][$criterion->id] ?? 0.0;
                $sumSq += pow($score, 2);
            }
            $divider[$criterion->id] = sqrt($sumSq);
        }

        $matrixR = [];
        foreach ($suppliers as $supplier) {
            foreach ($criteria as $criterion) {
                $div = $divider[$criterion->id];
                $score = $matrixX[$supplier->id][$criterion->id] ?? 0.0;
                $matrixR[$supplier->id][$criterion->id] = ($div > 0) ? ($score / $div) : 0.0;
            }
        }

        // 3. Calculate Weighted Normalized Matrix (Y)
        // y_ij = w_j * r_ij
        $matrixY = [];
        foreach ($suppliers as $supplier) {
            foreach ($criteria as $criterion) {
                $w = (float)($criterion->weight ?? 0.0);
                $r = $matrixR[$supplier->id][$criterion->id];
                $matrixY[$supplier->id][$criterion->id] = $w * $r;
            }
        }

        // 4. Determine Positive Ideal Solution (A+) and Negative Ideal Solution (A-)
        // For Benefit: A+ = max, A- = min
        // For Cost: A+ = min, A- = max
        $idealPositive = [];
        $idealNegative = [];
        foreach ($criteria as $criterion) {
            $yValues = [];
            foreach ($suppliers as $supplier) {
                $yValues[] = $matrixY[$supplier->id][$criterion->id];
            }

            if (empty($yValues)) {
                $idealPositive[$criterion->id] = 0.0;
                $idealNegative[$criterion->id] = 0.0;
                continue;
            }

            if ($criterion->type === 'benefit') {
                $idealPositive[$criterion->id] = max($yValues);
                $idealNegative[$criterion->id] = min($yValues);
            } else {
                // cost
                $idealPositive[$criterion->id] = min($yValues);
                $idealNegative[$criterion->id] = max($yValues);
            }
        }

        // 5. Calculate Separation Measures (D+ and D-)
        // D+_i = sqrt(sum_j (y_ij - A+_j)^2)
        // D-_i = sqrt(sum_j (y_ij - A-_j)^2)
        $distancePositive = [];
        $distanceNegative = [];
        foreach ($suppliers as $supplier) {
            $sumSqPos = 0.0;
            $sumSqNeg = 0.0;
            foreach ($criteria as $criterion) {
                $y = $matrixY[$supplier->id][$criterion->id];
                $aPos = $idealPositive[$criterion->id];
                $aNeg = $idealNegative[$criterion->id];

                $sumSqPos += pow($y - $aPos, 2);
                $sumSqNeg += pow($y - $aNeg, 2);
            }
            $distancePositive[$supplier->id] = sqrt($sumSqPos);
            $distanceNegative[$supplier->id] = sqrt($sumSqNeg);
        }

        // 6. Calculate Preference Score / Closeness Coefficient (V)
        // V_i = D-_i / (D+_i + D-_i)
        $scores = [];
        $rankings = [];
        foreach ($suppliers as $supplier) {
            $dPos = $distancePositive[$supplier->id];
            $dNeg = $distanceNegative[$supplier->id];
            $denom = $dPos + $dNeg;
            $v = ($denom > 0) ? ($dNeg / $denom) : 0.0;

            $scores[$supplier->id] = $v;
            $rankings[] = [
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->name,
                'd_plus' => round($dPos, 4),
                'd_minus' => round($dNeg, 4),
                'score' => round($v, 4)
            ];
        }

        // Sort rankings in descending order of score
        usort($rankings, function ($a, $b) {
            if ($b['score'] == $a['score']) {
                return 0;
            }
            return ($b['score'] < $a['score']) ? -1 : 1;
        });

        // Add rank number
        foreach ($rankings as $index => &$rank) {
            $rank['rank'] = $index + 1;
        }

        return [
            'rankings' => $rankings,
            'steps' => [
                'matrix_x' => $matrixX,
                'matrix_r' => $matrixR,
                'matrix_y' => $matrixY,
                'ideal_positive' => $idealPositive,
                'ideal_negative' => $idealNegative,
                'distance_positive' => $distancePositive,
                'distance_negative' => $distanceNegative,
                'divider' => $divider
            ]
        ];
    }
}
