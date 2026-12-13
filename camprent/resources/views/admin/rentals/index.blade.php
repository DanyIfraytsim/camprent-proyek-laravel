<x-layouts.admin title="Pesanan">
    <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Pesanan masuk</h1>

    <form method="GET" class="mt-5 grid gap-3 sm:grid-cols-[1fr_14rem_auto]">
        <div>
            <label for="q" class="sr-only">Cari kode atau nama pelanggan</label>
            <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Cari kode atau nama pelanggan">
        </div>
        <div>
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="input" data-autosubmit>
                <option value="">Semua status</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s->value }}" @selected($activeStatus === $s->value)>{{ $s->label() }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-dark">Cari</button>
    </form>

    <div class="table-wrap mt-5">
        <table class="table">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Periode</th><th>Status</th><th>Pembayaran</th><th class="text-right">Total</th><th></th></tr></thead>
            <tbody>
                @forelse ($rentals as $r)
                    <tr>
                        <td class="font-semibold">{{ $r->code }}</td>
                        <td>{{ $r->user->name }}</td>
                        <td class="whitespace-nowrap">{{ $r->start_date->translatedFormat('j M') }} - {{ $r->end_date->translatedFormat('j M Y') }}</td>
                        <td>
                            <x-status-badge :status="$r->status" />
                            @if ($r->isOverdue()) <span class="mt-1 block text-xs font-semibold text-rose-700">Terlambat {{ $r->currentLateDays() }} hari</span> @endif
                        </td>
                        <td><x-status-badge :status="$r->payment_status" /></td>
                        <td class="text-right">@rupiah($r->grandTotal())</td>
                        <td class="text-right"><a href="{{ route('admin.rentals.show', $r) }}" class="btn btn-outline btn-sm">Buka</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-pine-700">Tidak ada pesanan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $rentals->links() }}</div>
</x-layouts.admin>
