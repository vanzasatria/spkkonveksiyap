<?php

namespace Database\Seeders;

use App\Models\AhpPeriod;
use App\Models\Criterion;
use App\Models\Material;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\SupplierAssessment;
use App\Models\User;
use App\Services\TOPSISService;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $combed = Material::where('code', 'B01')->first();
        $drill = Material::where('code', 'B04')->first();
        $fleece = Material::where('code', 'B03')->first();
        $period = AhpPeriod::where('is_active', true)->first();

        $psn1 = Order::updateOrCreate(
            ['code' => 'PSN-001'],
            [
                'customer_name' => 'Toko Seragam Jaya',
                'material_id' => $combed->id,
                'quantity' => 200,
                'unit' => 'kg',
                'specification' => '24s · hitam · lebar 180 cm',
                'deadline' => '2026-11-30',
                'status' => 'rekomendasi_selesai',
                'is_simulation' => true,
                'created_by' => $admin?->id,
            ]
        );

        Order::updateOrCreate(
            ['code' => 'PSN-002'],
            [
                'customer_name' => 'Konveksi Maju Bersama',
                'material_id' => $drill->id,
                'quantity' => 100,
                'unit' => 'meter',
                'specification' => 'Seragam kerja navy',
                'deadline' => '2026-12-05',
                'status' => 'menunggu_penilaian',
                'is_simulation' => true,
                'created_by' => $admin?->id,
            ]
        );

        Order::updateOrCreate(
            ['code' => 'PSN-003'],
            [
                'customer_name' => 'Distro Hoodie Nusantara',
                'material_id' => $fleece->id,
                'quantity' => 150,
                'unit' => 'meter',
                'specification' => 'Fleece 280gsm hitam',
                'deadline' => '2026-12-10',
                'status' => 'belum_dihitung',
                'is_simulation' => true,
                'created_by' => $admin?->id,
            ]
        );

        // Seed exact assessment scores from wireframe for PSN-001
        $criteria = Criterion::pluck('id', 'code');
        $scores = [
            'S-001' => ['C1' => 50000, 'C2' => 5, 'C3' => 4, 'C4' => 5, 'C5' => 4],
            'S-002' => ['C1' => 48000, 'C2' => 4, 'C3' => 4, 'C4' => 5, 'C5' => 5],
            'S-003' => ['C1' => 52000, 'C2' => 5, 'C3' => 4, 'C4' => 3, 'C5' => 5],
            'S-004' => ['C1' => 55000, 'C2' => 4, 'C3' => 5, 'C4' => 4, 'C5' => 2],
            'S-005' => ['C1' => 60000, 'C2' => 4, 'C3' => 3, 'C4' => 4, 'C5' => 4],
        ];

        foreach ($scores as $supCode => $vals) {
            $sup = Supplier::where('code', $supCode)->first();
            if (!$sup) continue;

            foreach ($vals as $cCode => $val) {
                SupplierAssessment::updateOrCreate(
                    [
                        'order_id' => $psn1->id,
                        'supplier_id' => $sup->id,
                        'criteria_id' => $criteria[$cCode],
                    ],
                    ['raw_value' => $val]
                );
            }
        }

        if ($period && $psn1->calculationResults()->count() === 0) {
            app(TOPSISService::class)->calculateForOrder($psn1, $period, $admin?->id);
        }
    }
}
