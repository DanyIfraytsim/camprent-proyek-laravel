<x-layouts.app title="Katalog peralatan">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-extrabold text-pine-900">Katalog peralatan</h1>
        <p class="mt-1 text-pine-700">Pilih periode sewa sekali. Tanggal yang sama digunakan hingga pemesanan.</p>

        <form method="GET" action="{{ route('catalog.index') }}" class="panel mt-6 grid gap-3 sm:grid-cols-3">
            <input type="hidden" name="q" value="{{ $q }}">
            <input type="hidden" name="kategori" value="{{ $activeCategory }}">
            <div><label class="label" for="start_date">Tanggal mulai</label><input class="input" type="date" id="start_date" name="start_date" min="{{ now()->toDateString() }}" value="{{ old('start_date', $period['start_date'] ?? '') }}" required>@error('start_date')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label class="label" for="end_date">Tanggal selesai</label><input class="input" type="date" id="end_date" name="end_date" min="{{ now()->toDateString() }}" value="{{ old('end_date', $period['end_date'] ?? '') }}" required>@error('end_date')<p class="field-error">{{ $message }}</p>@enderror</div>
            <button class="btn btn-primary self-end">Terapkan tanggal sewa</button>
        </form>
        
        <form method="GET" action="{{ route('catalog.index') }}" class="mt-6 grid gap-3 sm:grid-cols-[1fr_14rem_auto]">
            <div>
                <label for="q" class="sr-only">Cari nama alat</label>
                <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Cari nama alat, mis. tenda">
            </div>
            <div>
                <label for="kategori" class="sr-only">Kategori</label>
                <select id="kategori" name="kategori" class="input" data-autosubmit>
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($activeCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-dark">Cari</button>
        </form>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($items as $item)
                <x-equipment-card :item="$item" />
            @empty
                <div class="panel sm:col-span-2 lg:col-span-3">
                    <p class="font-semibold text-pine-900">Tidak ada alat yang cocok.</p>
                    <p class="mt-1 text-sm text-pine-700">Ubah kata kunci atau pilih kategori lain.</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-outline btn-sm mt-4">Hapus filter</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $items->links() }}</div>
    </div>
</x-layouts.app>
