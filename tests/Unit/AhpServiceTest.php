<?php

namespace Tests\Unit;

use App\Services\AhpService;
use PHPUnit\Framework\TestCase;

class AhpServiceTest extends TestCase
{
    public function test_ahp_calculation_with_identity_matrix()
    {
        $service = new AhpService();
        
        // 3x3 identity matrix (all criteria are equally important)
        $matrix = [
            [1.0, 1.0, 1.0],
            [1.0, 1.0, 1.0],
            [1.0, 1.0, 1.0]
        ];

        $result = $service->calculate($matrix);

        $this->assertCount(3, $result['weights']);
        $this->assertEquals(0.3333, round($result['weights'][0], 4));
        $this->assertEquals(0.3333, round($result['weights'][1], 4));
        $this->assertEquals(0.3333, round($result['weights'][2], 4));
        
        // Identity matrix is perfectly consistent
        $this->assertEquals(0.0, $result['ci']);
        $this->assertEquals(0.0, $result['cr']);
        $this->assertTrue($result['is_consistent']);
    }

    public function test_ahp_calculation_with_typical_comparison_matrix()
    {
        $service = new AhpService();

        // 3x3 standard consistent matrix
        // C1 vs C2 = 3.0 (moderately more important)
        // C1 vs C3 = 5.0 (strongly more important)
        // C2 vs C3 = 2.0
        $matrix = [
            [1.0, 3.0, 5.0],
            [1.0/3.0, 1.0, 2.0],
            [0.2, 0.5, 1.0]
        ];

        $result = $service->calculate($matrix);

        $this->assertCount(3, $result['weights']);
        // C1 should have highest weight, C3 lowest
        $this->assertTrue($result['weights'][0] > $result['weights'][1]);
        $this->assertTrue($result['weights'][1] > $result['weights'][2]);
        
        // CR should be consistent (< 0.1)
        $this->assertTrue($result['cr'] < 0.1);
        $this->assertTrue($result['is_consistent']);
    }
}
