<?php

namespace Database\Seeders;

use App\Models\AhpPeriod;
use App\Models\User;
use App\Services\AhpService;
use Illuminate\Database\Seeder;

class AhpPeriodSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        $period = AhpPeriod::updateOrCreate(
            ['code' => 'AHP-01'],
            [
                'name' => 'Periode November 2026',
                'period_month' => 11,
                'period_year' => 2026,
                'is_active' => true,
                'is_simulation' => true,
                'created_by' => $admin?->id,
            ]
        );

        // Pairwise matrix producing exactly 40%, 20%, 20%, 10%, 10% (CR = 0.0000)
        $matrix = [
            [1,    2,   2,   4,   4],
            [0.5,  1,   1,   2,   2],
            [0.5,  1,   1,   2,   2],
            [0.25, 0.5, 0.5, 1,   1],
            [0.25, 0.5, 0.5, 1,   1],
        ];

        app(AhpService::class)->savePeriodCalculation($period, $matrix, $admin?->id);
    }
}
