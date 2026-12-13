<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;








final class RentalCalculator
{
    private const DAY = 86400;

    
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
