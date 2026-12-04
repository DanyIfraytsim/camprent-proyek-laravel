<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $cats = Category::pluck('id', 'slug');

        // [kategori, nama, tarif/hari, stok, deskripsi, spesifikasi (satu per baris)]
        $rows = [
            ['tenda', 'Tenda Dome Kapasitas 2', 35000, 6, 'Tenda ringan untuk dua orang, mudah dipasang sendiri.', "Kapasitas 2 orang\nDouble layer\nBerat 2,4 kg\nWaterproof 3000 mm"],
            ['tenda', 'Tenda Dome Kapasitas 4', 55000, 5, 'Ruang lega untuk empat orang dengan vestibule.', "Kapasitas 4 orang\nDouble layer\nBerat 3,8 kg\nWaterproof 3000 mm"],
            ['tenda', 'Tenda Keluarga Kapasitas 6', 90000, 2, 'Tenda besar untuk kemah keluarga di area camping ground.', "Kapasitas 6 orang\nDua pintu\nBerat 6,5 kg\nWaterproof 2000 mm"],
            ['carrier-tas', 'Carrier 60 Liter', 40000, 8, 'Carrier dengan back system yang bisa disesuaikan.', "Volume 60 L\nRain cover termasuk\nBerat 1,9 kg"],
            ['carrier-tas', 'Daypack 30 Liter', 20000, 10, 'Tas harian untuk tektok atau bawaan tambahan.', "Volume 30 L\nBahan ripstop\nBerat 0,8 kg"],
            ['sleeping-bag', 'Sleeping Bag Polar', 15000, 14, 'Hangat untuk suhu 10 sampai 15 derajat Celsius.', "Bahan polar\nBerat 1,1 kg\nSuhu nyaman 12 C"],
            ['sleeping-bag', 'Sleeping Bag Dacron', 20000, 9, 'Lebih ringan dan padat, cocok untuk dataran tinggi.', "Bahan dacron\nBerat 0,9 kg\nSuhu nyaman 8 C"],
            ['matras', 'Matras Gulung', 8000, 20, 'Matras busa lipat, ringan dan tahan basah.', "Tebal 8 mm\nPanjang 180 cm\nBerat 0,4 kg"],
            ['matras', 'Matras Tiup', 25000, 6, 'Lebih empuk untuk tidur beberapa malam.', "Tebal 5 cm\nTermasuk pompa kaki\nBerat 0,9 kg"],
            ['alat-masak', 'Kompor Portable', 15000, 10, 'Kompor gas mini dengan pemantik.', "Memakai gas kaleng\nBerat 0,3 kg\nTermasuk hardcase"],
            ['alat-masak', 'Nesting Set 4 Pcs', 12000, 8, 'Satu set panci dan wajan lipat untuk dua sampai tiga orang.', "Bahan aluminium\n4 komponen\nBerat 0,7 kg"],
            ['penerangan', 'Headlamp', 10000, 12, 'Headlamp LED terang dengan tiga mode.', "300 lumen\nBaterai AAA\nTahan percikan air"],
            ['penerangan', 'Lampu Tenda LED', 8000, 10, 'Lampu gantung hemat daya untuk dalam tenda.', "Isi ulang USB\nNyala 12 jam\nBerat 0,15 kg"],
            ['aksesori', 'Trekking Pole (sepasang)', 15000, 9, 'Sepasang tongkat ringan yang bisa dipanjangkan.', "Bahan aluminium\nPanjang 65 sampai 135 cm\nBerat 0,5 kg"],
            ['aksesori', 'Kursi Lipat', 12000, 7, 'Kursi lipat ringan untuk area camping ground.', "Beban maksimal 100 kg\nBerat 1,2 kg"],
            ['aksesori', 'Flysheet 3x4 m', 15000, 5, 'Pelindung hujan dan matahari untuk area masak.', "Ukuran 3 x 4 m\nBahan polyester\nTermasuk tali dan pasak"],
        ];

        foreach ($rows as [$cat, $name, $price, $stock, $desc, $specs]) {
            Equipment::updateOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $cats[$cat],
                'name' => $name,
                'description' => $desc,
                'specs' => $specs,
                'price_per_day' => $price,
                'stock' => $stock,
                'is_active' => true,
            ]);
        }
    }
}
