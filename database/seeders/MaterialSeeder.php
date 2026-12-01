<?php

namespace Database\Seeders;

use App\Models\Material;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['code' => 'B01', 'name' => 'Cotton Combed', 'definition' => 'Serat kapas halus untuk kaus', 'unit' => 'kg'],
            ['code' => 'B02', 'name' => 'Cotton Carded', 'definition' => 'Kapas untuk kaus kebutuhan umum', 'unit' => 'kg'],
            ['code' => 'B03', 'name' => 'Fleece', 'definition' => 'Bahan hangat untuk jaket / hoodie', 'unit' => 'meter'],
            ['code' => 'B04', 'name' => 'Drill', 'definition' => 'Tenunan diagonal untuk seragam', 'unit' => 'meter'],
            ['code' => 'B05', 'name' => 'American Drill', 'definition' => 'Drill untuk pakaian kerja', 'unit' => 'meter'],
            ['code' => 'B06', 'name' => 'Japan Drill', 'definition' => 'Drill untuk seragam formal', 'unit' => 'meter'],
            ['code' => 'B07', 'name' => 'Polyester', 'definition' => 'Serat sintetis untuk aneka produk', 'unit' => 'meter'],
            ['code' => 'B08', 'name' => 'Kanvas', 'definition' => 'Bahan tebal untuk tas / aksesori', 'unit' => 'meter'],
        ];

        foreach ($materials as $item) {
            Material::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
