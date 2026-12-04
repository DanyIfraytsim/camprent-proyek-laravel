<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * MATERI 10 - Seeding. Jalankan:  php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            EquipmentSeeder::class,
            RentalSeeder::class,
        ]);
    }
}
