<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * KF-11: kelola peralatan (nama, deskripsi, foto, tarif) dan perbarui stok.
 */
class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        return view('admin.equipment.index', [
            'items' => Equipment::with('category')->search($q)->orderBy('name')->paginate(12)->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.equipment.form', [
            'equipment' => new Equipment(['is_active' => true, 'stock' => 1]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('equipment', 'public');
        }

        Equipment::create($data);

        return redirect()->route('admin.equipment.index')->with('success', 'Peralatan ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipment.form', [
            'equipment' => $equipment,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name'], $equipment->id);

        if ($request->hasFile('photo')) {
            if ($equipment->photo) {
                Storage::disk('public')->delete($equipment->photo);
            }
            $data['photo'] = $request->file('photo')->store('equipment', 'public');
        }

        $equipment->update($data);

        return redirect()->route('admin.equipment.index')->with('success', 'Peralatan diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        // Riwayat pesanan harus tetap utuh: alat yang pernah disewa hanya dinonaktifkan.
        if ($equipment->rentalItems()->exists()) {
            $equipment->update(['is_active' => false]);

            return back()->with('success', 'Alat ini punya riwayat sewa, jadi hanya dinonaktifkan dari katalog.');
        }

        if ($equipment->photo) {
            Storage::disk('public')->delete($equipment->photo);
        }
        $equipment->delete();

        return back()->with('success', 'Peralatan dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'specs' => ['nullable', 'string', 'max:1000'],
            'price_per_day' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        unset($data['photo']);   // berkas diproses terpisah, bukan diisi massal

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $n = 2;

        while (Equipment::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
