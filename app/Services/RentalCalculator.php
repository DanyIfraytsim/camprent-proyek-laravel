<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * MATERI 8 - PHP (OOP): logika hitung biaya dipisah dari controller
 * agar mudah diuji. Rumus mengikuti laporan (KF-06 dan KF-16):
 *
 *   total = tarif per hari x jumlah unit x durasi (hari)
 *   denda = hari terlambat x tarif denda harian
 */
final class RentalCalculator
{
    private const DAY = 86400;

    /** Durasi sewa inklusif: 5 s.d. 7 Desember = 3 hari. */
    public static function days(CarbonInterface|string $start, CarbonInterface|string $end): int
    {
        $s = Carbon::parse($start)->startOfDay();
        $e = Carbon::parse($end)->startOfDay();

        return max(1, (int) round(($e->getTimestamp() - $s->getTimestamp()) / self::DAY) + 1);
    }

    public static function total(int $pricePerDay, int $quantity, int $days): int
    {
        return $pricePerDay * $quantity * $days;
    }

    /** Hari keterlambatan; 0 bila dikembalikan tepat waktu atau lebih awal. */
    public static function lateDays(CarbonInterface|string $end, CarbonInterface|string $returned): int
    {
        $e = Carbon::parse($end)->startOfDay();
        $r = Carbon::parse($returned)->startOfDay();

        return max(0, (int) round(($r->getTimestamp() - $e->getTimestamp()) / self::DAY));
    }

    public static function fine(int $lateDays, int $dailyFine): int
    {
        return $lateDays * $dailyFine;
    }
}
