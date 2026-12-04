<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /** KF-01 & KF-04: katalog publik dengan pencarian nama dan filter kategori. */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $category = $request->query('kategori');

        $items = Equipment::active()
            ->with('category')
            ->search($q)
            ->inCategory($category)
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('catalog.index', [
            'items' => $items,
            'categories' => Category::orderBy('name')->get(),
            'q' => $q,
            'activeCategory' => $category,
        ]);
    }

    /** KF-01: detail alat (spesifikasi, tarif, stok). */
    public function show(Equipment $equipment): View
    {
        abort_unless($equipment->is_active, 404);

        $related = Equipment::active()
            ->where('category_id', $equipment->category_id)
            ->whereKeyNot($equipment->id)
            ->take(3)
            ->get();

        return view('catalog.show', [
            'equipment' => $equipment->load('category'),
            'related' => $related,
        ]);
    }
}
