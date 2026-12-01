<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Supplier;
use App\Models\SupplierMaterial;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $combed = Material::where('code', 'B01')->first();
        $fleece = Material::where('code', 'B03')->first();
        $drill = Material::where('code', 'B04')->first();

        $suppliers = [
            ['code' => 'S-001', 'name' => 'CV Sumber Kain', 'city' => 'Bandung', 'status' => 'aktual', 'verification_status' => 'terverifikasi', 'price' => 50000, 'stock' => 1000, 'lead' => 3],
            ['code' => 'S-002', 'name' => 'PT Tekstil Mandiri', 'city' => 'Solo', 'status' => 'kandidat', 'verification_status' => 'terverifikasi', 'price' => 48000, 'stock' => 800, 'lead' => 3],
            ['code' => 'S-003', 'name' => 'UD Mitra Kain', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'terverifikasi', 'price' => 52000, 'stock' => 600, 'lead' => 3],
            ['code' => 'S-004', 'name' => 'CV Kain Nusantara', 'city' => 'Yogyakarta', 'status' => 'kandidat', 'verification_status' => 'terverifikasi', 'price' => 55000, 'stock' => 500, 'lead' => 2],
            ['code' => 'S-005', 'name' => 'PT Sentra Tekstil', 'city' => 'Semarang', 'status' => 'kandidat', 'verification_status' => 'terverifikasi', 'price' => 60000, 'stock' => 500, 'lead' => 4],
            ['code' => 'S-006', 'name' => 'CV Prima Kain', 'city' => 'Bandung', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-007', 'name' => 'UD Jaya Textile', 'city' => 'Solo', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-008', 'name' => 'CV Tirta Sandang', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-009', 'name' => 'PT Bumi Serat', 'city' => 'Yogyakarta', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-010', 'name' => 'UD Sinar Kain', 'city' => 'Semarang', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-011', 'name' => 'UD Gita Sarana', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-012', 'name' => 'Kranggan Textile', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-013', 'name' => 'Toko Kain Agung', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-014', 'name' => 'Toko Kain Sumber Baru', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-015', 'name' => 'Toko Kain Gloria', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-016', 'name' => 'Bintang Warna', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-017', 'name' => 'Moro Seneng', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-018', 'name' => 'Valent Textile', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-019', 'name' => 'Centra Moda Textile', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-020', 'name' => 'Jangkrik Textile', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-021', 'name' => 'Rajatex', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-022', 'name' => 'Sumber Mas Textile', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-023', 'name' => 'Knitto', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-024', 'name' => 'Weva Textile', 'city' => 'Surabaya', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-025', 'name' => 'Toko Tekstil Sentral', 'city' => 'Gresik', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-026', 'name' => 'Toko Tekstil Ramayana', 'city' => 'Gresik', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-027', 'name' => 'Toko Nasyatex', 'city' => 'Gresik', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-028', 'name' => 'Toko Progres', 'city' => 'Gresik', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-029', 'name' => 'Toko Textile Javatex', 'city' => 'Sidoarjo', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
            ['code' => 'S-030', 'name' => 'Istana Textile', 'city' => 'Sidoarjo', 'status' => 'kandidat', 'verification_status' => 'belum_diverifikasi'],
        ];

        foreach ($suppliers as $data) {
            $price = $data['price'] ?? null;
            $stock = $data['stock'] ?? null;
            $lead = $data['lead'] ?? 3;
            unset($data['price'], $data['stock'], $data['lead']);

            $supplier = Supplier::updateOrCreate(
                ['code' => $data['code']],
                array_merge($data, [
                    'address' => 'Jl. Industri Tekstil No. ' . substr($data['code'], 2),
                    'province' => 'Jawa',
                    'phone' => '0812-0000-' . substr($data['code'], 2),
                    'email' => strtolower(str_replace(' ', '', $data['name'])) . '@example.com',
                    'contact_person' => 'Bpk. Pengelola ' . substr($data['code'], 2),
                    'is_simulation' => true,
                ])
            );

            if ($price && $combed) {
                SupplierMaterial::updateOrCreate(
                    [
                        'supplier_id' => $supplier->id,
                        'material_id' => $combed->id,
                        'specification' => '24s · hitam · lebar 180 cm',
                    ],
                    [
                        'unit_price' => $price,
                        'min_order' => 50,
                        'stock_capacity' => $stock,
                        'lead_time_days' => $lead,
                        'is_active' => true,
                    ]
                );
            }

            if ($fleece) {
                SupplierMaterial::updateOrCreate(
                    [
                        'supplier_id' => $supplier->id,
                        'material_id' => $fleece->id,
                        'specification' => '280gsm · navy',
                    ],
                    [
                        'unit_price' => 45000,
                        'min_order' => 50,
                        'stock_capacity' => 500,
                        'lead_time_days' => 4,
                        'is_active' => true,
                    ]
                );
            }

            if ($drill) {
                SupplierMaterial::updateOrCreate(
                    [
                        'supplier_id' => $supplier->id,
                        'material_id' => $drill->id,
                        'specification' => 'Seragam standar',
                    ],
                    [
                        'unit_price' => 38000,
                        'min_order' => 50,
                        'stock_capacity' => 400,
                        'lead_time_days' => 4,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
