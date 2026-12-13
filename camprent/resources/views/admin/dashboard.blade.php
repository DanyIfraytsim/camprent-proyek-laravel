<x-layouts.admin title="Ringkasan">
@php
    $stats = [
            ['Pesanan menunggu konfirmasi', $pendingOrders, route('admin.rentals.index', ['status' => 'menunggu_konfirmasi'])],
            ['Bukti bayar menunggu verifikasi', $pendingPayments, route('admin.rentals.index')],
            ['Sedang dipinjam', $activeRentals, route('admin.rentals.index', ['status' => 'dipinjam'])],
            ['Jenis peralatan', $equipmentCount, route('admin.equipment.index')],
        ];
@endphp
    <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Ringkasan</h1>
    <p class="mt-1 text-pine-700">{{ now()->translatedFormat('l, j F Y') }}</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as [$label, $value, $href])
            <a href="{{ $href }}" class="panel transition-colors hover:border-pine-300">
                <p class="text-sm text-pine-700">{{ $label }}</p>
                <p class="mt-1 font-display text-4xl font-extrabold text-pine-900">{{ $value }}</p>
            </a>
        @endforeach
    </div>

    <div class="panel mt-4 flex flex-wrap items-baseline justify-between gap-2">
        <div>
            <p class="text-sm text-pine-700">Pendapatan bulan ini (pembayaran terverifikasi, termasuk denda)</p>
            <p class="font-display text-3xl font-extrabold text-signal-600">@rupiah($monthRevenue)</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline btn-sm">Buka laporan</a>
    </div>

    @if ($overdueRentals->isNotEmpty())
        <section class="mt-8">
            <h2 class="text-lg font-bold text-rose-800">Terlambat dikembalikan</h2>
            <div class="table-wrap mt-3 border-rose-200">
                <table class="table">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Seharusnya kembali</th><th>Terlambat</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($overdueRentals as $r)
                            <tr>
                                <td class="font-semibold">{{ $r->code }}</td>
                                <td>{{ $r->user->name }}<br><span class="text-xs text-pine-600">{{ $r->user->phone }}</span></td>
                                <td>{{ $r->end_date->translatedFormat('j M Y') }}</td>
                                <td class="font-semibold text-rose-700">{{ $r->currentLateDays() }} hari</td>
                                <td class="text-right"><a class="btn btn-outline btn-sm" href="{{ route('admin.rentals.show', $r) }}">Lihat</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <div class="mt-8 grid gap-6 xl:grid-cols-[2fr_1fr]">
        <section>
            <h2 class="text-lg font-bold text-pine-900">Pesanan terbaru</h2>
            <div class="table-wrap mt-3">
                <table class="table">
                    <thead><tr><th>Kode</th><th>Pelanggan</th><th>Status</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                        @forelse ($latest as $r)
                            <tr>
                                <td><a class="font-semibold underline" href="{{ route('admin.rentals.show', $r) }}">{{ $r->code }}</a></td>
                                <td>{{ $r->user->name }}</td>
                                <td><x-status-badge :status="$r->status" /></td>
                                <td class="text-right">@rupiah($r->grandTotal())</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-pine-700">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section>
            <h2 class="text-lg font-bold text-pine-900">Stok menipis</h2>
            <ul class="panel mt-3 divide-y divide-pine-100 !p-0">
                @forelse ($lowStock as $e)
                    <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                        <a href="{{ auth()->user()->isEmployee() ? route('admin.equipment.edit', $e) : route('admin.equipment.index') }}" class="font-semibold hover:underline">{{ $e->name }}</a>
                        <span class="badge ring-amber-300 bg-amber-100 text-amber-900">{{ $e->stock }} unit</span>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-pine-700">Semua stok aman.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.admin>
