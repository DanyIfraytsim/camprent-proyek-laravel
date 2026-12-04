<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Setting;
use App\Services\RentalCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * KF-12 s.d. KF-16: proses pesanan, verifikasi pembayaran, pengembalian & denda.
 */
class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $rentals = Rental::with('user')
            ->when(RentalStatus::tryFrom((string) $status), fn ($query, $s) => $query->where('status', $s->value))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('code', 'like', "%$q%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%"));
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.rentals.index', [
            'rentals' => $rentals,
            'statuses' => RentalStatus::cases(),
            'activeStatus' => $status,
            'q' => $q,
        ]);
    }

    public function show(Rental $rental): View
    {
        return view('admin.rentals.show', [
            'rental' => $rental->load('user', 'items.equipment'),
            'dailyFine' => (int) Setting::get('daily_fine', 0),
        ]);
    }

    /** KF-12 & KF-14: setujui / tolak / tandai dipinjam. */
    public function updateStatus(Request $request, Rental $rental): RedirectResponse
    {
        $allowed = array_map(fn (RentalStatus $s) => $s->value, $rental->status->nextOptions());

        $data = $request->validate([
            'status' => ['required', Rule::in($allowed)],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ], [
            'status.in' => 'Perubahan status ini tidak diizinkan dari status saat ini.',
        ]);

        $next = RentalStatus::from($data['status']);

        // Barang baru boleh keluar bila pembayaran sudah terverifikasi.
        if ($next === RentalStatus::Dipinjam && $rental->payment_status !== PaymentStatus::Terverifikasi) {
            return back()->with('error', 'Verifikasi pembayaran dahulu sebelum menandai pesanan sebagai dipinjam.');
        }

        $rental->update([
            'status' => $next,
            'admin_note' => $data['admin_note'] ?? $rental->admin_note,
        ]);

        return back()->with('success', 'Status pesanan menjadi: '.$next->label().'.');
    }

    /** KF-13: verifikasi atau tolak bukti pembayaran. */
    public function updatePayment(Request $request, Rental $rental): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['verify', 'reject'])],
        ]);

        if ($rental->payment_status !== PaymentStatus::MenungguVerifikasi || ! $rental->payment_proof) {
            return back()->with('error', 'Belum ada bukti pembayaran yang menunggu verifikasi.');
        }

        $verified = $data['decision'] === 'verify';
        $rental->update([
            'payment_status' => $verified ? PaymentStatus::Terverifikasi : PaymentStatus::Ditolak,
        ]);

        return back()->with('success', $verified ? 'Pembayaran terverifikasi.' : 'Bukti pembayaran ditolak. Pelanggan dapat mengunggah ulang.');
    }

    /** KF-15 & KF-16: catat pengembalian, kondisi barang, dan hitung denda otomatis. */
    public function processReturn(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->status !== RentalStatus::Dipinjam) {
            return back()->with('error', 'Pengembalian hanya bisa dicatat untuk pesanan yang sedang dipinjam.');
        }

        $data = $request->validate([
            'returned_at' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.$rental->start_date->toDateString()],
            'return_condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat', 'hilang'])],
            'return_note' => ['nullable', 'string', 'max:500'],
        ]);

        $lateDays = RentalCalculator::lateDays($rental->end_date, $data['returned_at']);
        $fine = RentalCalculator::fine($lateDays, (int) Setting::get('daily_fine', 0));

        $rental->update([
            'status' => RentalStatus::Selesai,
            'returned_at' => $data['returned_at'],
            'return_condition' => $data['return_condition'],
            'return_note' => $data['return_note'] ?? null,
            'late_days' => $lateDays,
            'fine_amount' => $fine,
        ]);

        $msg = $lateDays > 0
            ? "Pengembalian dicatat. Terlambat $lateDays hari, denda ".\App\Support\Money::format($fine).'.'
            : 'Pengembalian dicatat tepat waktu.';

        return back()->with('success', $msg);
    }
}
