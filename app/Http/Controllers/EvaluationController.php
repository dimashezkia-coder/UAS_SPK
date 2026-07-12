<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Criterion;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EvaluationController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        $criteria = Criterion::orderBy('code')->get();
        
        $evaluationsRaw = Evaluation::all();
        $evaluations = [];
        foreach ($evaluationsRaw as $eval) {
            $evaluations[$eval->supplier_id][$eval->criteria_id] = $eval->score;
        }

        return view('evaluations.index', compact('suppliers', 'criteria', 'evaluations'));
    }

    public function store(Request $request)
    {
        $scoresInput = $request->input('scores', []);
        
        DB::transaction(function () use ($scoresInput) {
            foreach ($scoresInput as $supplierId => $criteriaScores) {
                foreach ($criteriaScores as $criteriaId => $score) {
                    if ($score !== null && $score !== '') {
                        Evaluation::updateOrCreate(
                            ['supplier_id' => $supplierId, 'criteria_id' => $criteriaId],
                            ['score' => (float)$score]
                        );
                    }
                }
            }
        });

        return redirect()->route('evaluations.index')->with('success', 'Evaluations saved successfully.');
    }
}
