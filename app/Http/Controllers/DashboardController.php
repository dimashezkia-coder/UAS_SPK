<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Criterion;
use App\Models\Evaluation;
use App\Models\AhpComparison;
use App\Services\AhpService;
use App\Services\TopsisService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $ahpService;
    protected $topsisService;

    public function __construct(AhpService $ahpService, TopsisService $topsisService)
    {
        $this->ahpService = $ahpService;
        $this->topsisService = $topsisService;
    }

    public function index()
    {
        $totalSuppliers = Supplier::count();
        $totalCriteria = Criterion::count();
        $totalPenilaian = Evaluation::distinct('supplier_id')->count();

        $suppliers = Supplier::all();
        $criteria = Criterion::orderBy('code')->get();

        // Load evaluations into matrix format
        $evaluationsRaw = Evaluation::all();
        $evaluations = [];
        foreach ($evaluationsRaw as $eval) {
            $evaluations[$eval->supplier_id][$eval->criteria_id] = $eval->score;
        }

        // Run TOPSIS to find rankings and best ranking
        $topsisData = $this->topsisService->calculate($suppliers->all(), $criteria->all(), $evaluations);
        $rankings = $topsisData['rankings'] ?? [];
        
        $bestRanking = 'N/A';
        if (!empty($rankings)) {
            $bestRanking = $rankings[0]['supplier_name'];
        }

        // Calculate current AHP Consistency Ratio
        $n = count($criteria);
        $cr = 0.0;
        if ($n > 0) {
            $matrix = array_fill(0, $n, array_fill(0, $n, 1.0));
            $criteriaIds = $criteria->pluck('id')->toArray();
            
            // Build pairwise matrix from database
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    if ($i === $j) {
                        $matrix[$i][$j] = 1.0;
                    } else {
                        $comp = AhpComparison::where('criteria_id_1', $criteriaIds[$i])
                                            ->where('criteria_id_2', $criteriaIds[$j])
                                            ->first();
                        $matrix[$i][$j] = $comp ? (float)$comp->comparison_value : 1.0;
                    }
                }
            }
            $ahpResult = $this->ahpService->calculate($matrix);
            $cr = $ahpResult['cr'] ?? 0.0;
        }

        // Mock recent activities (matching the Figma dashboard design)
        $activities = [
            [
                'title' => 'Penilaian Updated',
                'description' => 'Admin updated evaluation for PT. ATK Jaya',
                'time' => '2 minutes ago'
            ],
            [
                'title' => 'Kriteria Adjusted',
                'description' => 'Weight for \'Kualitas\' increased to 35%',
                'time' => '1 hour ago'
            ],
            [
                'title' => 'System Log',
                'description' => 'Monthly report generated automatically',
                'time' => '5 hours ago'
            ],
            [
                'title' => 'New Supplier',
                'description' => 'Added \'Indo Grafika\' to the pool',
                'time' => 'Yesterday'
            ]
        ];

        return view('dashboard', compact(
            'totalSuppliers',
            'totalCriteria',
            'totalPenilaian',
            'bestRanking',
            'rankings',
            'criteria',
            'cr',
            'activities'
        ));
    }
}
