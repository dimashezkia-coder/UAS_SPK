<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\AhpComparison;
use App\Services\AhpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AhpController extends Controller
{
    protected $ahpService;

    public function __construct(AhpService $ahpService)
    {
        $this->ahpService = $ahpService;
    }

    public function index()
    {
        $criteria = Criterion::orderBy('code')->get();
        $n = count($criteria);

        // Fetch comparisons from DB
        $comparisons = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $comparisons[$criteria[$i]->id][$criteria[$j]->id] = 1.0;
                } else {
                    $comp = AhpComparison::where('criteria_id_1', $criteria[$i]->id)
                                        ->where('criteria_id_2', $criteria[$j]->id)
                                        ->first();
                    $comparisons[$criteria[$i]->id][$criteria[$j]->id] = $comp ? (float)$comp->comparison_value : 1.0;
                }
            }
        }

        // Calculate current weights & consistency to display in UI
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $matrix[$i][$j] = $comparisons[$criteria[$i]->id][$criteria[$j]->id];
            }
        }
        
        $ahpResult = $this->ahpService->calculate($matrix);

        return view('ahp.index', compact('criteria', 'comparisons', 'ahpResult'));
    }

    public function update(Request $request)
    {
        $criteria = Criterion::orderBy('code')->get();
        $n = count($criteria);
        $comparisonsInput = $request->input('comparisons', []);

        DB::transaction(function () use ($criteria, $n, $comparisonsInput) {
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    $c1 = $criteria[$i]->id;
                    $c2 = $criteria[$j]->id;

                    if ($i === $j) {
                        continue;
                    }

                    // We only process the upper triangle of the matrix (i < j) from user input,
                    // and automatically calculate the inverse for the lower triangle (i > j).
                    if ($i < $j) {
                        $value = (float)($comparisonsInput[$c1][$c2] ?? 1.0);
                        
                        // Save upper triangle
                        AhpComparison::updateOrCreate(
                            ['criteria_id_1' => $c1, 'criteria_id_2' => $c2],
                            ['comparison_value' => $value]
                        );

                        // Save lower triangle with reciprocal value
                        $inverseValue = ($value > 0) ? (1.0 / $value) : 1.0;
                        AhpComparison::updateOrCreate(
                            ['criteria_id_1' => $c2, 'criteria_id_2' => $c1],
                            ['comparison_value' => $inverseValue]
                        );
                    }
                }
            }
        });

        // Re-calculate weights and update criteria table
        $criteria = Criterion::orderBy('code')->get();
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $comp = AhpComparison::where('criteria_id_1', $criteria[$i]->id)
                                    ->where('criteria_id_2', $criteria[$j]->id)
                                    ->first();
                $matrix[$i][$j] = $comp ? (float)$comp->comparison_value : 1.0;
            }
        }

        $ahpResult = $this->ahpService->calculate($matrix);

        // Update weights in criteria table
        foreach ($criteria as $index => $criterion) {
            $criterion->update([
                'weight' => $ahpResult['weights'][$index] ?? 0.0
            ]);
        }

        if ($ahpResult['is_consistent']) {
            return redirect()->route('ahp.index')->with('success', 'AHP weights calculated successfully! The comparison matrix is consistent (CR = ' . $ahpResult['cr'] . ' < 0.1).');
        } else {
            return redirect()->route('ahp.index')->with('warning', 'AHP weights updated, but the matrix is INCONSISTENT (CR = ' . $ahpResult['cr'] . ' >= 0.1). Please adjust your comparisons.');
        }
    }
}
