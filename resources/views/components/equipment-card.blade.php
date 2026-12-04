@props(['item'])
{{-- Kartu "label alat": foto atau ikon, nama, tarif, stok. Eager loading category dilakukan di controller. --}}
<a href="{{ route('catalog.show', $item) }}" class="gear-tag group block transition-shadow hover:shadow-md focus-visible:shadow-md">
    <div class="flex h-40 items-center justify-center bg-pine-50">
        @if ($item->photo_url)
            <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" loading="lazy" class="h-full w-full object-cover">
        @else
            <x-gear-icon :name="$item->category?->slug ?? 'umum'" class="h-16 w-16 text-pine-400" />
        @endif
    </div>
    <div class="tear-line"></div>
    <div class="p-4">
        <p class="text-xs font-semibold text-pine-600">{{ $item->category?->name }}</p>
        <h3 class="mt-0.5 text-base font-bold leading-snug text-pine-900 group-hover:underline">{{ $item->name }}</h3>
        <div class="mt-3 flex items-end justify-between">
            <p class="text-lg font-extrabold text-signal-600">@rupiah($item->price_per_day)<span class="text-xs font-semibold text-pine-600"> /hari</span></p>
            <p class="text-xs font-semibold {{ $item->stock > 0 ? 'text-pine-700' : 'text-rose-700' }}">
                {{ $item->stock > 0 ? $item->stock.' unit' : 'Stok kosong' }}
            </p>
        </div>
    </div>
</a>
