<?php

namespace Tests\Unit;

use App\Services\RentalCalculator;
use PHPUnit\Framework\TestCase;

class RentalCalculatorTest extends TestCase
{
    public function test_duration_counts_both_start_and_end_day(): void
    {
        $this->assertSame(3, RentalCalculator::days('2026-12-05', '2026-12-07'));
        $this->assertSame(1, RentalCalculator::days('2026-12-05', '2026-12-05'));
    }

    public function test_total_is_price_times_quantity_times_days(): void
    {
        $this->assertSame(210000, RentalCalculator::total(35000, 2, 3));
    }

    public function test_late_days_never_negative(): void
    {
        $this->assertSame(3, RentalCalculator::lateDays('2026-12-07', '2026-12-10'));
        $this->assertSame(0, RentalCalculator::lateDays('2026-12-07', '2026-12-07'));
        $this->assertSame(0, RentalCalculator::lateDays('2026-12-07', '2026-12-05'));
    }

    public function test_fine_uses_daily_rate(): void
    {
        $this->assertSame(75000, RentalCalculator::fine(3, 25000));
        $this->assertSame(0, RentalCalculator::fine(0, 25000));
    }
}
