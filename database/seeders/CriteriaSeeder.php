<?php

namespace Database\Seeders;

use App\Models\Criterion;
use Illuminate\Database\Seeder;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            [
                'code' => 'C1',
                'name' => 'Harga bahan',
                'definition' => 'Harga penawaran untuk spesifikasi sama',
                'attribute' => 'cost',
                'scale_min' => 1,
                'scale_max' => 5,
                'unit' => 'Rp / kg atau meter',
                'sort_order' => 1,
            ],
            [
                'code' => 'C2',
                'name' => 'Kualitas bahan',
                'definition' => 'Kesesuaian gramasi, warna, serat & mutu',
                'attribute' => 'benefit',
                'scale_min' => 1,
                'scale_max' => 5,
                'unit' => '1–5',
                'sort_order' => 2,
            ],
            [
                'code' => 'C3',
                'name' => 'Ketepatan pengiriman',
                'definition' => 'Ketepatan waktu terhadap tenggat pesanan',
                'attribute' => 'benefit',
                'scale_min' => 1,
                'scale_max' => 5,
                'unit' => '1–5',
                'sort_order' => 3,
            ],
            [
                'code' => 'C4',
                'name' => 'Ketersediaan stok',
                'definition' => 'Kemampuan memenuhi jumlah kebutuhan',
                'attribute' => 'benefit',
                'scale_min' => 1,
                'scale_max' => 5,
                'unit' => '1–5',
                'sort_order' => 4,
            ],
            [
                'code' => 'C5',
                'name' => 'Pelayanan supplier',
                'definition' => 'Respons, komunikasi & penanganan keluhan',
                'attribute' => 'benefit',
                'scale_min' => 1,
                'scale_max' => 5,
                'unit' => '1–5',
                'sort_order' => 5,
            ],
        ];

        foreach ($criteria as $c) {
            Criterion::updateOrCreate(['code' => $c['code']], $c);
        }
    }
}
