<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Tenda', 'tenda', 'Tenda dome dan tenda keluarga untuk berbagai kapasitas.'],
            ['Carrier dan tas', 'carrier-tas', 'Carrier dan daypack untuk pendakian dan perjalanan panjang.'],
            ['Sleeping bag', 'sleeping-bag', 'Sleeping bag untuk suhu dingin maupun sejuk.'],
            ['Matras', 'matras', 'Matras dan alas tidur yang ringan dan mudah dilipat.'],
            ['Alat masak', 'alat-masak', 'Kompor portable, nesting, dan perlengkapan makan.'],
            ['Penerangan', 'penerangan', 'Headlamp dan lampu tenda.'],
            ['Aksesori', 'aksesori', 'Trekking pole, kursi lipat, dan perlengkapan pendukung.'],
        ];

        foreach ($rows as [$name, $slug, $desc]) {
            Category::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $desc]);
        }
    }
}
