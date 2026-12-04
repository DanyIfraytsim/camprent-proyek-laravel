<?php

namespace Database\Seeders;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use App\Services\RentalCalculator;
use Illuminate\Database\Seeder;

/**
 * Pesanan contoh agar dashboard dan laporan admin tidak kosong saat demo.
 */
class RentalSeeder extends Seeder
{
    public function run(): void
    {
        $budi = User::where('email', 'budi@camprent.test')->first();
        $sari = User::where('email', 'sari@camprent.test')->first();

        // 1. Sudah selesai, terlambat 2 hari (denda 2 x 25.000)
        $this->make($budi, '-14 days', '-11 days', RentalStatus::Selesai, PaymentStatus::Terverifikasi, [
            ['tenda-dome-kapasitas-2', 1], ['sleeping-bag-polar', 2], ['matras-gulung', 2],
        ], ['returned_at' => now()->subDays(9)->toDateString(), 'return_condition' => 'baik', 'late_days' => 2, 'fine_amount' => 50000]);

        // 2. Sedang dipinjam, lewat tanggal selesai (muncul sebagai terlambat)
        $this->make($sari, '-5 days', '-1 day', RentalStatus::Dipinjam, PaymentStatus::Terverifikasi, [
            ['carrier-60-liter', 2], ['kompor-portable', 1],
        ]);

        // 3. Menunggu konfirmasi, bukti transfer belum diunggah
        $this->make($budi, '+3 days', '+5 days', RentalStatus::MenungguKonfirmasi, PaymentStatus::BelumBayar, [
            ['tenda-dome-kapasitas-4', 1], ['headlamp', 3],
        ]);
    }

    private function make(User $user, string $start, string $end, RentalStatus $status, PaymentStatus $pay, array $items, array $extra = []): void
    {
        $startDate = now()->modify($start)->toDateString();
        $endDate = now()->modify($end)->toDateString();
        $days = RentalCalculator::days($startDate, $endDate);

        $rental = Rental::create([
            'code' => Rental::generateCode(),
            'user_id' => $user->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days' => $days,
            'total_price' => 0,
            'status' => $status,
            'payment_status' => $pay,
        ] + $extra);

        $total = 0;
        foreach ($items as [$slug, $qty]) {
            $eq = Equipment::where('slug', $slug)->firstOrFail();
            $sub = RentalCalculator::total($eq->price_per_day, $qty, $days);
            $rental->items()->create([
                'equipment_id' => $eq->id,
                'quantity' => $qty,
                'price_per_day' => $eq->price_per_day,
                'subtotal' => $sub,
            ]);
            $total += $sub;
        }

        $rental->update(['total_price' => $total]);
    }
}
