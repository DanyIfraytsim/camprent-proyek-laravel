<x-layouts.admin title="Laporan">
    <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Laporan penyewaan</h1>

    <form method="GET" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="label" for="from">Dari tanggal pesan</label>
            <input id="from" type="date" name="from" value="{{ $from }}" class="input">
        </div>
        <div>
            <label class="label" for="to">Sampai</label>
            <input id="to" type="date" name="to" value="{{ $to }}" class="input">
        </div>
        <button class="btn btn-dark">Tampilkan</button>
        <a href="{{ route('admin.reports.index', ['from' => $from, 'to' => $to, 'export' => 'csv']) }}" class="btn btn-outline">Unduh CSV</a>
    </form>
    @error('to') <p class="field-error">{{ $message }}</p> @enderror

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="panel"><p class="text-sm text-pine-700">Jumlah pesanan</p><p class="mt-1 font-display text-3xl font-extrabold">{{ $rentals->count() }}</p></div>
        <div class="panel"><p class="text-sm text-pine-700">Pendapatan sewa</p><p class="mt-1 font-display text-2xl font-extrabold">@rupiah($rentalIncome)</p></div>
        <div class="panel"><p class="text-sm text-pine-700">Pendapatan denda</p><p class="mt-1 font-display text-2xl font-extrabold">@rupiah($fineIncome)</p></div>
        <div class="panel"><p class="text-sm text-pine-700">Total pendapatan</p><p class="mt-1 font-display text-2xl font-extrabold text-signal-600">@rupiah($rentalIncome + $fineIncome)</p></div>
    </div>
    <p class="hint">Pendapatan hanya menghitung pesanan dengan pembayaran terverifikasi dan tidak ditolak.</p>

    <div class="mt-5 flex flex-wrap gap-2">
        @foreach (\App\Enums\RentalStatus::cases() as $s)
            <span class="badge {{ $s->badge() }}">{{ $s->label() }}: {{ $byStatus[$s->value] }}</span>
        @endforeach
    </div>

    <div class="table-wrap mt-5">
        <table class="table">
            <thead><tr><th>Kode</th><th>Dipesan</th><th>Pelanggan</th><th>Alat</th><th>Status</th><th class="text-right">Sewa</th><th class="text-right">Denda</th><th class="text-right">Total</th></tr></thead>
            <tbody>
                @forelse ($rentals as $r)
                    <tr>
                        <td><a href="{{ route('admin.rentals.show', $r) }}" class="font-semibold underline">{{ $r->code }}</a></td>
                        <td class="whitespace-nowrap">{{ $r->created_at->translatedFormat('j M Y') }}</td>
                        <td>{{ $r->user->name }}</td>
                        <td class="max-w-xs text-pine-700">{{ $r->items->map(fn ($i) => $i->quantity.' x '.$i->equipment->name)->implode(', ') }}</td>
                        <td><x-status-badge :status="$r->status" /></td>
                        <td class="text-right">@rupiah($r->total_price)</td>
                        <td class="text-right">@rupiah($r->fine_amount)</td>
                        <td class="text-right font-semibold">@rupiah($r->grandTotal())</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-pine-700">Tidak ada pesanan pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
