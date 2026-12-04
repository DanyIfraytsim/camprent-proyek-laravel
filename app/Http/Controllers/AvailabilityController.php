<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Services\AvailabilityService;
use App\Services\RentalCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * MATERI 5 (sisi server): endpoint JSON yang dipanggil JavaScript lewat fetch().
 *
 *   GET /api/ketersediaan?start_date=...&end_date=...                  -> semua alat aktif
 *   GET /api/ketersediaan?start_date=...&end_date=...&equipment_id=3   -> satu alat
 */
class AvailabilityController extends Controller
{
    public function __invoke(Request $request, AvailabilityService $availability): JsonResponse
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'equipment_id' => ['nullable', 'integer', 'exists:equipment,id'],
        ]);

        $days = RentalCalculator::days($data['start_date'], $data['end_date']);

        $query = Equipment::active()->with('category:id,name');
        if (! empty($data['equipment_id'])) {
            $query->whereKey($data['equipment_id']);
        }

        $items = $query->orderBy('name')->get()->map(fn (Equipment $e) => [
            'id' => $e->id,
            'name' => $e->name,
            'slug' => $e->slug,
            'category' => $e->category?->name,
            'price_per_day' => $e->price_per_day,
            'stock' => $e->stock,
            'available' => $availability->available($e, $data['start_date'], $data['end_date']),
        ])->values();

        return response()->json([
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'days' => $days,
            'items' => $items,
        ]);
    }
}
