<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            // MATERI 13: eager loading (with) & withCount mencegah query N+1
            'categories' => Category::withCount(['equipment' => fn ($q) => $q->active()])->orderBy('name')->get(),
            'featured' => Equipment::active()->with('category')->orderByDesc('stock')->take(4)->get(),
            'equipmentCount' => Equipment::active()->count(),
        ]);
    }
}
