<?php

namespace App\Services;

use App\Enums\RentalStatus;
use App\Models\Equipment;
use App\Models\RentalItem;

/**
 * KF-05: cek ketersediaan berdasarkan tanggal mulai & selesai.
 * Dua rentang tanggal bertabrakan bila: mulai_A <= selesai_B DAN selesai_A >= mulai_B.
 */
final class AvailabilityService
{
    public function reserved(int $equipmentId, string $start, string $end): int
    {
        return (int) RentalItem::query()
            ->where('equipment_id', $equipmentId)
            ->whereHas('rental', function ($q) use ($start, $end) {
                $q->whereIn('status', RentalStatus::blockingValues())
                    ->whereDate('start_date', '<=', $end)
                    ->whereDate('end_date', '>=', $start);
            })
            ->sum('quantity');
    }

    public function available(Equipment $equipment, string $start, string $end): int
    {
        return max(0, $equipment->stock - $this->reserved($equipment->id, $start, $end));
    }
}
