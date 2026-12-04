{{-- MATERI 13: anonymous component. Dipakai di kedua layout. --}}
<div class="mx-auto max-w-6xl space-y-3 px-4 pt-4 empty:hidden sm:px-0">
    @if (session('success'))
        <div data-flash="success" role="status" class="flex items-start justify-between gap-3 rounded-md border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            <span>{{ session('success') }}</span>
            <button type="button" data-flash-close class="font-semibold" aria-label="Tutup pesan">Tutup</button>
        </div>
    @endif
    @if (session('error'))
        <div data-flash="error" role="alert" class="flex items-start justify-between gap-3 rounded-md border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900">
            <span>{{ session('error') }}</span>
            <button type="button" data-flash-close class="font-semibold" aria-label="Tutup pesan">Tutup</button>
        </div>
    @endif
    @if ($errors->any() && request()->routeIs('rentals.create', 'rentals.store'))
        <div role="alert" class="rounded-md border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900">
            <p class="font-semibold">Pesanan belum bisa dikirim:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
