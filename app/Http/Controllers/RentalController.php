<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\Setting;
use App\Services\AvailabilityService;
use App\Services\RentalCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sisi pelanggan: KF-05 s.d. KF-08.
 */
class RentalController extends Controller
{
    /** KF-08: riwayat penyewaan. */
    public function index(Request $request): View
    {
        $rentals = $request->user()->rentals()
            ->with('items.equipment')
            ->latest()
            ->paginate(8);

        return view('rentals.index', ['rentals' => $rentals]);
    }

    /** Form pemesanan. ?alat=slug akan memilih alat itu sebagai baris pertama. */
    public function create(Request $request): View
    {
        $equipment = Equipment::active()->where('stock', '>', 0)->with('category:id,name,slug')->orderBy('name')->get();

        $preselected = [];
        if ($slug = $request->query('alat')) {
            if ($found = $equipment->firstWhere('slug', $slug)) {
                $preselected = [['equipment_id' => $found->id, 'quantity' => 1]];
            }
        }

        return view('rentals.create', [
            'equipment' => $equipment->map(fn ($e) => [
                'id' => $e->id,
                'name' => $e->name,
                'category' => $e->category?->name,
                'category_slug' => $e->category?->slug,
                'price' => $e->price_per_day,
                'stock' => $e->stock,
            ])->values(),
            'initialItems' => old('items', $preselected),
        ]);
    }

    /**
     * KF-06: buat pesanan. Total dihitung ULANG di server (angka dari browser tidak dipercaya).
     * Stok dikunci di dalam transaksi supaya dua pesanan serentak tidak bisa
     * mengambil unit terakhir yang sama.
     */
    public function store(Request $request, AvailabilityService $availability): RedirectResponse
    {
        $data = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'items' => ['required', 'array', 'min:1', 'max:15'],
            'items.*.equipment_id' => ['required', 'integer', 'distinct', 'exists:equipment,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $days = RentalCalculator::days($data['start_date'], $data['end_date']);

        $rental = DB::transaction(function () use ($data, $days, $availability, $request) {
            $ids = collect($data['items'])->pluck('equipment_id');
            $stock = Equipment::active()->whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');

            $lines = [];
            $total = 0;

            foreach (array_values($data['items']) as $i => $line) {
                $eq = $stock->get((int) $line['equipment_id']);
                $qty = (int) $line['quantity'];

                if (! $eq) {
                    throw ValidationException::withMessages(["items.$i.equipment_id" => 'Alat ini tidak tersedia untuk disewa.']);
                }

                $free = $availability->available($eq, $data['start_date'], $data['end_date']);
                if ($qty > $free) {
                    throw ValidationException::withMessages([
                        "items.$i.quantity" => "{$eq->name}: sisa $free unit pada tanggal tersebut.",
                    ]);
                }

                $subtotal = RentalCalculator::total($eq->price_per_day, $qty, $days);
                $total += $subtotal;
                $lines[] = [
                    'equipment_id' => $eq->id,
                    'quantity' => $qty,
                    'price_per_day' => $eq->price_per_day,
                    'subtotal' => $subtotal,
                ];
            }

            $rental = Rental::create([
                'code' => Rental::generateCode(),
                'user_id' => $request->user()->id,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'days' => $days,
                'total_price' => $total,
                'status' => RentalStatus::MenungguKonfirmasi,
                'payment_status' => PaymentStatus::BelumBayar,
                'note' => $data['note'] ?? null,
            ]);
            $rental->items()->createMany($lines);

            return $rental;
        });

        return redirect()->route('rentals.show', $rental)
            ->with('success', 'Pesanan dibuat. Lakukan transfer lalu unggah bukti pembayaran di halaman ini.');
    }

    public function show(Rental $rental): View
    {
        Gate::authorize('view', $rental);

        return view('rentals.show', [
            'rental' => $rental->load('items.equipment'),
            'bankAccount' => Setting::get('bank_account'),
            'dailyFine' => (int) Setting::get('daily_fine', 0),
            'canUpload' => Gate::allows('uploadProof', $rental),
        ]);
    }

    /** KF-07: unggah bukti transfer. Disimpan di disk privat, bukan folder publik. */
    public function uploadProof(Request $request, Rental $rental): RedirectResponse
    {
        Gate::authorize('uploadProof', $rental);

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'proof.max' => 'Ukuran berkas maksimal 2 MB.',
            'proof.mimes' => 'Berkas harus berformat JPG, PNG, atau PDF.',
        ]);

        if ($rental->payment_proof) {
            Storage::disk('local')->delete($rental->payment_proof);
        }

        // nama berkas diacak oleh Laravel, ekstensi ditentukan dari isi berkas
        $path = $request->file('proof')->store('payment-proofs', 'local');

        $rental->update([
            'payment_proof' => $path,
            'payment_status' => PaymentStatus::MenungguVerifikasi,
        ]);

        return back()->with('success', 'Bukti pembayaran terkirim. Admin akan memeriksanya.');
    }

    /** Menampilkan bukti transfer hanya untuk pemilik pesanan atau admin. */
    public function proof(Rental $rental): Response
    {
        Gate::authorize('view', $rental);
        abort_unless($rental->payment_proof && Storage::disk('local')->exists($rental->payment_proof), 404);

        return Storage::disk('local')->response($rental->payment_proof, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
