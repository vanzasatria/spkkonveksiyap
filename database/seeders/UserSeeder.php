<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@yapkonveksi.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        Notification::create([
            'user_id' => $admin->id,
            'type' => 'info',
            'title' => 'Perhitungan AHP-01 Konsisten',
            'message' => 'Bobot kriteria AHP periode aktif telah dihitung dengan CR 0,0000 (Konsisten).',
        ]);

        Notification::create([
            'user_id' => $admin->id,
            'type' => 'warning',
            'title' => 'Pesanan PSN-002 & PSN-003 Menunggu',
            'message' => 'Terdapat 2 pesanan baru yang menunggu penilaian supplier dan perhitungan TOPSIS.',
        ]);
    }
}
