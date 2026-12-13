<?php
namespace App\Services;
use App\Enums\RentalStatus;
use App\Models\Equipment;
use App\Models\RentalItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
final class AvailabilityService
{
    public function reserved(int $equipmentId, string $start, string $end): int
    {
        $items = RentalItem::query()->join('rentals', 'rentals.id', '=', 'rental_items.rental_id')
            ->where('equipment_id', $equipmentId)->whereIn('rentals.status', RentalStatus::blockingValues())
            ->whereDate(DB::raw('COALESCE(rental_items.start_date, rentals.start_date)'), '<=', $end)
            ->whereDate(DB::raw('COALESCE(rental_items.end_date, rentals.end_date)'), '>=', $start)
            ->selectRaw('rental_items.quantity, COALESCE(rental_items.start_date, rentals.start_date) AS period_start, COALESCE(rental_items.end_date, rentals.end_date) AS period_end')->get();
        $events = [];
        foreach ($items as $item) {
            $s = max($start, Carbon::parse($item->period_start)->toDateString());
            $e = Carbon::parse(min($end, Carbon::parse($item->period_end)->toDateString()))->addDay()->toDateString();
            $events[$s] = ($events[$s] ?? 0) + $item->quantity;
            $events[$e] = ($events[$e] ?? 0) - $item->quantity;
        }
        ksort($events);
        $current = $peak = 0;
        foreach ($events as $delta) { $current += $delta; $peak = max($peak, $current); }
        return $peak;
    }
    public function available(Equipment $equipment, string $start, string $end): int
    {
        return max(0, $equipment->stock - $this->reserved($equipment->id, $start, $end));
    }
}
