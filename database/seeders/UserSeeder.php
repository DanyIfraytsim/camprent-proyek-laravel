<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo. GANTI kata sandi ini bila aplikasi dipakai di luar kebutuhan tugas.
        User::updateOrCreate(['email' => 'admin@camprent.test'], [
            'name' => 'Admin CampRent',
            'phone' => '081234567890',
            'address' => 'Jl. Kalimantan No. 37, Jember',
            'role' => Role::Admin,
            'password' => 'password',
        ]);

        User::updateOrCreate(['email' => 'budi@camprent.test'], [
            'name' => 'Budi Santoso',
            'phone' => '081355501234',
            'address' => 'Jl. Jawa No. 12, Sumbersari, Jember',
            'role' => Role::Customer,
            'password' => 'password',
        ]);

        User::updateOrCreate(['email' => 'sari@camprent.test'], [
            'name' => 'Sari Wulandari',
            'phone' => '085266607788',
            'address' => 'Jl. Mastrip, Jember',
            'role' => Role::Customer,
            'password' => 'password',
        ]);
    }
}
