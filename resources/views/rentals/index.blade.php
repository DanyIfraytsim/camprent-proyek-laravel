<x-layouts.app title="Pesanan saya">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-3xl font-extrabold text-pine-900">Pesanan saya</h1>
                <p class="mt-1 text-pine-700">Riwayat dan status penyewaan Anda.</p>
            </div>
            <a href="{{ route('rentals.create') }}" class="btn btn-primary">Buat pesanan</a>
        </div>

        <div class="mt-8 space-y-4">
            @forelse ($rentals as $rental)
                <a href="{{ route('rentals.show', $rental) }}" class="gear-tag block p-5 pr-12 transition-shadow hover:shadow-md">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <p class="font-display text-lg font-extrabold text-pine-900">{{ $rental->code }}</p>
                        <x-status-badge :status="$rental->status" />
                        <x-status-badge :status="$rental->payment_status" />
                    </div>
                    <p class="mt-2 text-sm text-pine-800">
                        {{ $rental->start_date->translatedFormat('j M Y') }} sampai {{ $rental->end_date->translatedFormat('j M Y') }} ({{ $rental->days }} hari)
                    </p>
                    <p class="mt-1 truncate text-sm text-pine-700">
                        {{ $rental->items->map(fn ($i) => $i->quantity.' x '.$i->equipment->name)->implode(', ') }}
                    </p>
                    <p class="mt-3 text-lg font-extrabold text-signal-600">@rupiah($rental->grandTotal())</p>
                </a>
            @empty
                <div class="panel text-center">
                    <p class="font-semibold text-pine-900">Belum ada pesanan.</p>
                    <p class="mt-1 text-sm text-pine-700">Pilih alat dan tanggal sewa untuk memulai.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-dark mt-4">Buka katalog</a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">{{ $rentals->links() }}</div>
    </div>
</x-layouts.app>
