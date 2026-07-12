<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class TopsisController extends Controller
{
    protected $topsisService;

    public function __construct(TopsisService $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    public function index()
    {
        $suppliers = Supplier::all();
        $criteria = Criterion::orderBy('code')->get();

        $evaluationsRaw = Evaluation::all();
        $evaluations = [];
        foreach ($evaluationsRaw as $eval) {
            $evaluations[$eval->supplier_id][$eval->criteria_id] = $eval->score;
        }

        $topsisData = $this->topsisService->calculate($suppliers->all(), $criteria->all(), $evaluations);
        
        $rankings = $topsisData['rankings'] ?? [];
        $steps = $topsisData['steps'] ?? [];

        return view('topsis.index', compact('suppliers', 'criteria', 'rankings', 'steps'));
    }

    public function report()
    {
        $suppliers = Supplier::all();
        $criteria = Criterion::orderBy('code')->get();

        $evaluationsRaw = Evaluation::all();
        $evaluations = [];
        foreach ($evaluationsRaw as $eval) {
            $evaluations[$eval->supplier_id][$eval->criteria_id] = $eval->score;
        }

        $topsisData = $this->topsisService->calculate($suppliers->all(), $criteria->all(), $evaluations);
        $rankings = $topsisData['rankings'] ?? [];

        return view('reports.index', compact('suppliers', 'criteria', 'rankings'));
    }
}
