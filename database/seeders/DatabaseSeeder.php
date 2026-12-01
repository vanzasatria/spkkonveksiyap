<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MaterialSeeder::class,
            CriteriaSeeder::class,
            SupplierSeeder::class,
            AhpPeriodSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
