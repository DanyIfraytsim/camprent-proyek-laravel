<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

/** KF-17: laporan penyewaan dan rekapitulasi transaksi, dengan ekspor CSV. */
class ReportController extends Controller
{
    public function index(Request $request): View|StreamedResponse
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = Carbon::parse($data['from'] ?? now()->startOfMonth())->toDateString();
        $to = Carbon::parse($data['to'] ?? now())->toDateString();

        $rentals = Rental::with('user', 'items.equipment')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->orderBy('created_at')
            ->get();

        if ($request->query('export') === 'csv') {
            return $this->csv($rentals, $from, $to);
        }

        $counted = $rentals->filter(fn (Rental $r) => $r->payment_status === PaymentStatus::Terverifikasi
            && $r->status !== RentalStatus::Ditolak);

        return view('admin.reports', [
            'rentals' => $rentals,
            'from' => $from,
            'to' => $to,
            'byStatus' => collect(RentalStatus::cases())->mapWithKeys(
                fn (RentalStatus $s) => [$s->value => $rentals->where('status', $s)->count()]
            ),
            'rentalIncome' => $counted->sum('total_price'),
            'fineIncome' => $counted->sum('fine_amount'),
        ]);
    }

    private function csv($rentals, string $from, string $to): StreamedResponse
    {
        return response()->streamDownload(function () use ($rentals) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode', 'Tanggal pesan', 'Pelanggan', 'Mulai', 'Selesai', 'Hari', 'Status', 'Pembayaran', 'Biaya sewa', 'Denda', 'Total']);
            foreach ($rentals as $r) {
                fputcsv($out, [
                    $r->code, $r->created_at->format('Y-m-d'), $r->user->name,
                    $r->start_date->format('Y-m-d'), $r->end_date->format('Y-m-d'), $r->days,
                    $r->status->label(), $r->payment_status->label(),
                    $r->total_price, $r->fine_amount, $r->grandTotal(),
                ]);
            }
            fclose($out);
        }, "laporan-camprent-$from-sd-$to.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
