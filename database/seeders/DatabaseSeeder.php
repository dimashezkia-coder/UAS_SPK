<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Criterion;
use App\Models\AhpComparison;
use App\Models\Evaluation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@stikom.edu',
            'password' => Hash::make('password'),
        ]);

        // 2. Default Criteria
        $criteriaData = [
            ['code' => 'C1', 'name' => 'Kualitas Produk', 'type' => 'benefit', 'weight' => 0.35],
            ['code' => 'C2', 'name' => 'Harga Satuan', 'type' => 'cost', 'weight' => 0.25],
            ['code' => 'C3', 'name' => 'Ketepatan Pengiriman', 'type' => 'benefit', 'weight' => 0.20],
            ['code' => 'C4', 'name' => 'Layanan Purna Jual', 'type' => 'benefit', 'weight' => 0.10],
            ['code' => 'C5', 'name' => 'Reputasi Perusahaan', 'type' => 'benefit', 'weight' => 0.10],
        ];

        $criteria = [];
        foreach ($criteriaData as $data) {
            $criteria[] = Criterion::create($data);
        }

        // 3. AHP Pairwise Comparisons
        // To yield weights close to 0.35, 0.25, 0.20, 0.10, 0.10, let's insert comparisons
        // Let's seed comparisons for C1..C5
        $n = count($criteria);
        // We will seed the comparison matrix explicitly
        $matrixValues = [
            [1.0, 1.4, 1.75, 3.5, 3.5], // C1 relative to others
            [0.71, 1.0, 1.25, 2.5, 2.5], // C2 relative to others
            [0.57, 0.8, 1.0, 2.0, 2.0],  // C3 relative to others
            [0.29, 0.4, 0.5, 1.0, 1.0],  // C4 relative to others
            [0.29, 0.4, 0.5, 1.0, 1.0],  // C5 relative to others
        ];

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i !== $j) {
                    AhpComparison::create([
                        'criteria_id_1' => $criteria[$i]->id,
                        'criteria_id_2' => $criteria[$j]->id,
                        'comparison_value' => $matrixValues[$i][$j]
                    ]);
                }
            }
        }

        // 4. Default Suppliers (12 total as in the dashboard mockup)
        $suppliersData = [
            ['name' => 'PT. ATK Jaya', 'contact_person' => 'Budi Santoso', 'phone' => '081234567890', 'address' => 'Denpasar, Bali'],
            ['name' => 'CV. Media Pratama', 'contact_person' => 'Siti Aminah', 'phone' => '081234567891', 'address' => 'Badung, Bali'],
            ['name' => 'Toko Sejahtera Mandiri', 'contact_person' => 'Agus Wijaya', 'phone' => '081234567892', 'address' => 'Gianyar, Bali'],
            ['name' => 'Indo Grafika', 'contact_person' => 'Dewi Lestari', 'phone' => '081234567893', 'address' => 'Denpasar, Bali'],
            ['name' => 'CV. Sinar Terang', 'contact_person' => 'Hadi Wibowo', 'phone' => '081234567894', 'address' => 'Singaraja, Bali'],
            ['name' => 'PT. Global Lestari', 'contact_person' => 'Rina Melati', 'phone' => '081234567895', 'address' => 'Tabanan, Bali'],
            ['name' => 'Toko Bintang Baru', 'contact_person' => 'Joko Susilo', 'phone' => '081234567896', 'address' => 'Klungkung, Bali'],
            ['name' => 'CV. Abadi Jaya', 'contact_person' => 'Rudi Hermawan', 'phone' => '081234567897', 'address' => 'Karangasem, Bali'],
            ['name' => 'PT. Kencana Mandiri', 'contact_person' => 'Yanti Rahayu', 'phone' => '081234567898', 'address' => 'Negara, Bali'],
            ['name' => 'CV. Makmur Sejahtera', 'contact_person' => 'Hendri Pratama', 'phone' => '081234567899', 'address' => 'Bangli, Bali'],
            ['name' => 'PT. Prima Nusa', 'contact_person' => 'Lina Marlina', 'phone' => '081234567900', 'address' => 'Denpasar, Bali'],
            ['name' => 'Toko Utama Raya', 'contact_person' => 'Anwar Ibrahim', 'phone' => '081234567901', 'address' => 'Gianyar, Bali'],
        ];

        $suppliers = [];
        foreach ($suppliersData as $sData) {
            $suppliers[] = Supplier::create($sData);
        }

        // 5. Default evaluations (scores for 12 suppliers across 5 criteria)
        // Scores are on 1-100 scale.
        // For C2 (Harga Satuan) which is a cost criterion, lower is better. Let's make sure the scores reflect this.
        // PT. ATK Jaya: High quality, Low price, High delivery speed, Good service, Good reputation
        // CV. Media Pratama: Good quality, Med price, Good speed, Med service, Good reputation
        // Toko Sejahtera Mandiri: Med quality, Med price, Med speed, Med service, Med reputation
        // Indo Grafika: Low quality, High price, Low speed, Low service, Low reputation
        $evaluationMatrix = [
            // Supplier 1: PT. ATK Jaya
            0 => [
                'C1' => 95, // Kualitas
                'C2' => 40, // Harga (lower is better, cheap)
                'C3' => 90, // Ketepatan
                'C4' => 85, // Layanan
                'C5' => 90, // Reputasi
            ],
            // Supplier 2: CV. Media Pratama
            1 => [
                'C1' => 85,
                'C2' => 50,
                'C3' => 80,
                'C4' => 75,
                'C5' => 80,
            ],
            // Supplier 3: Toko Sejahtera Mandiri
            2 => [
                'C1' => 75,
                'C2' => 60,
                'C3' => 70,
                'C4' => 70,
                'C5' => 75,
            ],
            // Supplier 4: Indo Grafika
            3 => [
                'C1' => 60,
                'C2' => 85, // expensive
                'C3' => 60,
                'C4' => 60,
                'C5' => 65,
            ],
            // Supplier 5: CV. Sinar Terang
            4 => [
                'C1' => 70,
                'C2' => 55,
                'C3' => 65,
                'C4' => 60,
                'C5' => 70,
            ],
            // Supplier 6: PT. Global Lestari
            5 => [
                'C1' => 80,
                'C2' => 70,
                'C3' => 75,
                'C4' => 70,
                'C5' => 75,
            ],
            // Supplier 7: Toko Bintang Baru
            6 => [
                'C1' => 65,
                'C2' => 45,
                'C3' => 65,
                'C4' => 65,
                'C5' => 60,
            ],
            // Supplier 8: CV. Abadi Jaya
            7 => [
                'C1' => 70,
                'C2' => 50,
                'C3' => 70,
                'C4' => 65,
                'C5' => 65,
            ],
            // Supplier 9: PT. Kencana Mandiri
            8 => [
                'C1' => 75,
                'C2' => 55,
                'C3' => 75,
                'C4' => 70,
                'C5' => 70,
            ],
            // Supplier 10: CV. Makmur Sejahtera
            9 => [
                'C1' => 68,
                'C2' => 58,
                'C3' => 68,
                'C4' => 65,
                'C5' => 65,
            ],
            // Supplier 11: PT. Prima Nusa
            10 => [
                'C1' => 82,
                'C2' => 65,
                'C3' => 78,
                'C4' => 72,
                'C5' => 78,
            ],
            // Supplier 12: Toko Utama Raya
            11 => [
                'C1' => 62,
                'C2' => 48,
                'C3' => 60,
                'C4' => 60,
                'C5' => 60,
            ],
        ];

        foreach ($evaluationMatrix as $sIndex => $ratings) {
            $sup = $suppliers[$sIndex];
            foreach ($ratings as $cCode => $score) {
                $crit = Criterion::where('code', $cCode)->first();
                Evaluation::create([
                    'supplier_id' => $sup->id,
                    'criteria_id' => $crit->id,
                    'score' => $score
                ]);
            }
        }
    }
}
