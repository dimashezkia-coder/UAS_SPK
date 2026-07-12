<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\AhpComparison;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CriterionController extends Controller
{
    public function index()
    {
        $criteria = Criterion::orderBy('code')->get();
        return view('criteria.index', compact('criteria'));
    }

    public function create()
    {
        return view('criteria.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:criteria,code',
            'name' => 'required|string|max:255',
            'type' => 'required|in:benefit,cost',
        ]);

        DB::transaction(function () use ($validated) {
            $newCriterion = Criterion::create($validated);
            
            // Re-seed AHP comparisons for new criterion with all existing ones
            $existingCriteria = Criterion::where('id', '!=', $newCriterion->id)->get();
            
            foreach ($existingCriteria as $exist) {
                // new compared to exist = 1.0
                AhpComparison::create([
                    'criteria_id_1' => $newCriterion->id,
                    'criteria_id_2' => $exist->id,
                    'comparison_value' => 1.0
                ]);
                // exist compared to new = 1.0
                AhpComparison::create([
                    'criteria_id_1' => $exist->id,
                    'criteria_id_2' => $newCriterion->id,
                    'comparison_value' => 1.0
                ]);
            }
        });

        return redirect()->route('criteria.index')->with('success', 'Criterion created successfully.');
    }

    public function edit(Criterion $criterion)
    {
        return view('criteria.edit', compact('criterion'));
    }

    public function update(Request $request, Criterion $criterion)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:benefit,cost',
        ]);

        $criterion->update($validated);

        return redirect()->route('criteria.index')->with('success', 'Criterion updated successfully.');
    }

    public function destroy(Criterion $criterion)
    {
        // comparisons are deleted on cascade
        $criterion->delete();
        return redirect()->route('criteria.index')->with('success', 'Criterion deleted successfully.');
    }
}
