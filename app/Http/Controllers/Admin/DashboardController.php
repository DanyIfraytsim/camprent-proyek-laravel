<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Rental;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $revenueStatuses = [RentalStatus::Disetujui->value, RentalStatus::Dipinjam->value, RentalStatus::Selesai->value];

        $monthRentals = Rental::query()
            ->where('payment_status', PaymentStatus::Terverifikasi->value)
            ->whereIn('status', $revenueStatuses)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);

        return view('admin.dashboard', [
            'pendingOrders' => Rental::where('status', RentalStatus::MenungguKonfirmasi->value)->count(),
            'pendingPayments' => Rental::where('payment_status', PaymentStatus::MenungguVerifikasi->value)->count(),
            'activeRentals' => Rental::where('status', RentalStatus::Dipinjam->value)->count(),
            'overdueRentals' => Rental::overdue()->with('user')->orderBy('end_date')->get(),
            'monthRevenue' => (int) $monthRentals->sum('total_price') + (int) (clone $monthRentals)->sum('fine_amount'),
            'equipmentCount' => Equipment::count(),
            'lowStock' => Equipment::active()->where('stock', '<=', 2)->orderBy('stock')->take(5)->get(),
            'latest' => Rental::with('user')->latest()->take(6)->get(),
        ]);
    }
}
