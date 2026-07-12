<?php

namespace Tests\Unit;

use App\Services\TopsisService;
use PHPUnit\Framework\TestCase;
use stdClass;

class TopsisServiceTest extends TestCase
{
    public function test_topsis_ranking_calculation()
    {
        $service = new TopsisService();

        // 1. Mock Suppliers
        $s1 = new stdClass(); $s1->id = 1; $s1->name = 'Supplier A';
        $s2 = new stdClass(); $s2->id = 2; $s2->name = 'Supplier B';
        $suppliers = [$s1, $s2];

        // 2. Mock Criteria
        $c1 = new stdClass(); $c1->id = 1; $c1->name = 'Harga'; $c1->type = 'cost'; $c1->weight = 0.6;
        $c2 = new stdClass(); $c2->id = 2; $c2->name = 'Kualitas'; $c2->type = 'benefit'; $c2->weight = 0.4;
        $criteria = [$c1, $c2];

        // 3. Mock Evaluations
        // Supplier A: Cost=50, Benefit=80
        // Supplier B: Cost=70, Benefit=90
        $evaluations = [
            1 => [1 => 50, 2 => 80],
            2 => [1 => 70, 2 => 90],
        ];

        $result = $service->calculate($suppliers, $criteria, $evaluations);

        $rankings = $result['rankings'];

        $this->assertCount(2, $rankings);
        
        // Since C1 is COST and Supplier A has lower Cost (50 vs 70), and C1 has a heavy weight (0.6),
        // Supplier A should rank 1st because of lower cost.
        $this->assertEquals(1, $rankings[0]['rank']);
        $this->assertEquals('Supplier A', $rankings[0]['supplier_name']);
        $this->assertEquals('Supplier B', $rankings[1]['supplier_name']);
    }
}
