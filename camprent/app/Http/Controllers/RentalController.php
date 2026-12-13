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




class RentalController extends Controller
{
    
    public function index(Request $request): View
    {
        $rentals = $request->user()->rentals()
            ->with('items.equipment')
            ->latest()
            ->paginate(8);

        return view('rentals.index', ['rentals' => $rentals]);
    }

    
    public function create(Request $request): View|RedirectResponse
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
            'initialItems' => array_values((array) old('items', $preselected)),
        ]);
    }

    




    public function store(Request $request, AvailabilityService $availability): RedirectResponse
    {
        $data = $request->validate([
            'items.*.start_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'items.*.end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:items.*.start_date'],
            'items' => ['required', 'array', 'min:1', 'max:15'],
            'items.*.equipment_id' => ['required', 'integer', 'distinct', 'exists:equipment,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $start = min(array_column($data['items'], 'start_date'));
        $end = max(array_column($data['items'], 'end_date'));
        $days = RentalCalculator::days($start, $end);

        $rental = DB::transaction(function () use ($data, $days, $start, $end, $availability, $request) {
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

                $free = $availability->available($eq, $line['start_date'], $line['end_date']);
                if ($qty > $free) {
                    throw ValidationException::withMessages([
                        "items.$i.quantity" => "{$eq->name}: sisa $free unit pada tanggal tersebut.",
                    ]);
                }

                $subtotal = RentalCalculator::total($eq->price_per_day, $qty, RentalCalculator::days($line['start_date'], $line['end_date']));
                $total += $subtotal;
                $lines[] = [
                    'equipment_id' => $eq->id,
                    'quantity' => $qty,
                    'price_per_day' => $eq->price_per_day,
                    'subtotal' => $subtotal,
                    'start_date' => $line['start_date'],
                    'end_date' => $line['end_date'],
                ];
            }

            $rental = Rental::create([
                'code' => Rental::generateCode(),
                'user_id' => $request->user()->id,
                'start_date' => $start,
                'end_date' => $end,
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
            ->with('rental_created', true)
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

    
    public function uploadProof(Request $request, Rental $rental): RedirectResponse
    {
        Gate::authorize('view', $rental);
        abort_unless((string) $rental->user_id === (string) $request->user()->id, 403);

        if (! Gate::allows('uploadProof', $rental)) {
            $message = match ($rental->payment_status) {
                PaymentStatus::MenungguVerifikasi => 'Bukti pembayaran sudah diterima dan sedang menunggu verifikasi karyawan.',
                PaymentStatus::Terverifikasi => 'Pembayaran sudah terverifikasi. Tidak perlu mengunggah ulang.',
                default => 'Status pesanan saat ini tidak mengizinkan unggah bukti pembayaran.',
            };

            return redirect()->route('rentals.show', $rental)->with('error', $message);
        }

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'proof.max' => 'Ukuran berkas maksimal 2 MB.',
            'proof.mimes' => 'Berkas harus berformat JPG, PNG, atau PDF.',
        ]);

        $path = $request->file('proof')->store('payment-proofs', 'local');
        if (! $path) {
            return redirect()->route('rentals.show', $rental)->with('error', 'Bukti gagal disimpan. Silakan coba kembali.');
        }

        try {
            $updated = Rental::query()->whereKey($rental->id)
                ->where('user_id', $request->user()->id)
                ->whereIn('status', [RentalStatus::MenungguKonfirmasi->value, RentalStatus::Disetujui->value])
                ->whereIn('payment_status', [PaymentStatus::BelumBayar->value, PaymentStatus::Ditolak->value])
                ->update([
                    'payment_proof' => $path,
                    'payment_status' => PaymentStatus::MenungguVerifikasi->value,
                ]);
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        if (! $updated) {
            Storage::disk('local')->delete($path);
            return redirect()->route('rentals.show', $rental)->with('error', 'Status pembayaran sudah berubah. Periksa detail pesanan.');
        }

        if ($rental->payment_proof) {
            Storage::disk('local')->delete($rental->payment_proof);
        }

        return redirect()->route('rentals.show', $rental)->with('success', 'Bukti pembayaran terkirim. Karyawan akan memeriksanya.');
    }

    
    public function proof(Rental $rental): Response
    {
        Gate::authorize('view', $rental);
        abort_unless($rental->payment_proof && Storage::disk('local')->exists($rental->payment_proof), 404);

        return Storage::disk('local')->response($rental->payment_proof, null, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
