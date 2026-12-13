<?php
namespace Database\Seeders;
use App\Models\User;
use App\Enums\Role;
use Illuminate\Database\Seeder;
class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'karyawan@camprent.test'], ['name' => 'Karyawan CampRent', 'role' => Role::Employee, 'password' => 'password']);
    }
}
