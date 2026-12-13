<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\AvailabilityService;

class CatalogController extends Controller
{
    
    public function index(Request $request, AvailabilityService $availability): View
    {
        if ($request->filled('start_date') || $request->filled('end_date')) {
            $period = $request->validate([
                'start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
                'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            ]);
            $request->session()->put('rental_period', $period);
        }
        $period = $request->session()->get('rental_period');
        if ($period && $period['start_date'] < now()->toDateString()) {
            $request->session()->forget('rental_period');
            $period = null;
        }
        $q = trim((string) $request->query('q', ''));
        $category = $request->query('kategori');

        $items = Equipment::active()
            ->with('category')
            ->search($q)
            ->inCategory($category)
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        if ($period) {
            foreach ($items as $item) {
                $item->available_for_period = $availability->available($item, $period['start_date'], $period['end_date']);
            }
        }
        return view('catalog.index', [
            'period' => $period,
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
            'q' => $q,
            'activeCategory' => $category,
        ]);
    }

    
    public function show(Equipment $equipment, Request $request, AvailabilityService $availability): View
    {
        abort_unless($equipment->is_active, 404);

        $related = Equipment::active()
            ->where('category_id', $equipment->category_id)
            ->whereKeyNot($equipment->id)
            ->take(3)
            ->get();

        $period = $request->session()->get('rental_period');
        if ($period && $period['start_date'] < now()->toDateString()) $period = null;
        return view('catalog.show', [
            'period' => $period,
            'available' => $period ? $availability->available($equipment, $period['start_date'], $period['end_date']) : null,
            'equipment' => $equipment->load('category'),
            'related' => $related,
        ]);
    }
}
