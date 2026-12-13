<x-layouts.app :title="$equipment->name">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <nav class="text-sm text-pine-700" aria-label="Jejak halaman">
            <a href="{{ route('catalog.index') }}" class="hover:underline">Katalog</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('catalog.index', ['kategori' => $equipment->category?->slug]) }}" class="hover:underline">{{ $equipment->category?->name }}</a>
        </nav>

        <div class="mt-5 grid gap-8 lg:grid-cols-[1.2fr_1fr]">
            <div>
                <div class="gear-tag">
                    <div class="flex h-72 items-center justify-center bg-pine-50 sm:h-96">
                        @if ($equipment->photo_url)
                            <img src="{{ $equipment->photo_url }}" alt="{{ $equipment->name }}" class="h-full w-full object-contain">
                        @else
                            <x-gear-icon :name="$equipment->category?->slug ?? 'umum'" class="h-28 w-28 text-pine-400" />
                        @endif
                    </div>
                </div>

                <h1 class="mt-6 text-3xl font-extrabold text-pine-900">{{ $equipment->name }}</h1>
                @if ($equipment->description)
                    <p class="mt-3 max-w-prose leading-relaxed text-pine-800">{{ $equipment->description }}</p>
                @endif

                @if (count($equipment->spec_list))
                    <h2 class="mt-8 text-lg font-bold text-pine-900">Spesifikasi</h2>
                    <ul class="mt-3 grid max-w-xl gap-x-6 gap-y-2 sm:grid-cols-2">
                        @foreach ($equipment->spec_list as $spec)
                            <li class="border-b border-pine-100 pb-2 text-sm text-pine-800">{{ $spec }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <aside class="gear-tag h-fit lg:sticky lg:top-24"
                  >
                <div class="p-5 pr-12 sm:p-6 sm:pr-14">
                    <p class="text-3xl font-extrabold text-signal-600">@rupiah($equipment->price_per_day)<span class="text-sm font-semibold text-pine-600"> per hari</span></p>
                    <p class="mt-1 text-sm text-pine-700">Stok total {{ $equipment->stock }} unit</p>
                </div>
                <div class="tear-line"></div>
                <div class="space-y-4 p-5 sm:p-6">
                    <h2 class="text-base font-bold text-pine-900">Periode sewa</h2>
                    @if ($period)
                        <p>{{ $period['start_date'] }} — {{ $period['end_date'] }}</p>
                        <p class="font-semibold">{{ $available }} unit tersedia</p>
                        <a class="underline" href="{{ route('catalog.index') }}">Ubah tanggal di katalog</a>
                    @else
                        <a class="btn btn-outline w-full" href="{{ route('catalog.index') }}">Pilih tanggal di katalog</a>
                    @endif

                    @if ($period && $available > 0)
                        @auth
                            @if (auth()->user()->isAdmin())
                                <p class="text-sm text-pine-700">Akun admin tidak membuat pesanan.</p>
                            @else
                                <a href="{{ route('rentals.create', ['alat' => $equipment->slug]) }}" class="btn btn-primary w-full">Sewa alat ini</a>
                            @endif
                        @else
                            <a href="{{ route('rentals.create', ['alat' => $equipment->slug]) }}" class="btn btn-primary w-full">Masuk untuk menyewa</a>
                            <p class="text-center text-xs text-pine-600">Belum punya akun? <a class="font-semibold underline" href="{{ route('register') }}">Daftar</a></p>
                        @endauth
                    @elseif ($period)
                        <p class="text-sm font-semibold text-rose-700">Stok alat ini sedang kosong.</p>
                    @endif
                </div>
            </aside>
        </div>

        @if ($related->isNotEmpty())
            <h2 class="mt-14 text-xl font-bold text-pine-900">Alat lain di kategori {{ $equipment->category?->name }}</h2>
            <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $item)
                    <x-equipment-card :item="$item->setRelation('category', $equipment->category)" />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
