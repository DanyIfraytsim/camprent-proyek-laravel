<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::put('daily_fine', 25000);   // KF-16: tarif denda per hari keterlambatan
        Setting::put('bank_account', "Bank BRI 1234-5678-9012-3456\na.n. CampRent Jember");
    }
}
