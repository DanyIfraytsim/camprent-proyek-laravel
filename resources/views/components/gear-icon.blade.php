@props(['name' => 'umum'])
{{-- Ikon garis sederhana per kategori; dipakai sebagai pengganti foto bila belum ada foto. --}}
<svg {{ $attributes->merge(['class' => 'h-6 w-6']) }} viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('tenda')
            <path d="M4 40 24 8l20 32Z"/><path d="M24 8v32"/><path d="M24 40 15 40M24 40h9"/>
            @break
        @case('carrier-tas')
            <rect x="11" y="12" width="26" height="30" rx="7"/><path d="M18 12V9a6 6 0 0 1 12 0v3"/><rect x="17" y="26" width="14" height="10" rx="3"/><path d="M11 20H7v12h4M37 20h4v12h-4"/>
            @break
        @case('sleeping-bag')
            <path d="M8 14c0-3 2-5 5-5h22c3 0 5 2 5 5v20c0 3-2 5-5 5H13c-3 0-5-2-5-5Z"/><path d="M8 18h32"/><path d="M24 18v21"/>
            @break
        @case('matras')
            <rect x="6" y="14" width="32" height="20" rx="3"/><circle cx="38" cy="24" r="6"/><circle cx="38" cy="24" r="1.5"/>
            @break
        @case('alat-masak')
            <rect x="8" y="26" width="32" height="10" rx="3"/><path d="M14 26v-4h20v4"/><path d="M24 10c3 3 3 5 0 8-3-3-3-5 0-8Z"/><path d="M14 36v4M34 36v4"/>
            @break
        @case('penerangan')
            <path d="M18 18h12v20a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4Z"/><path d="M20 18v-5a4 4 0 0 1 8 0v5"/><path d="M24 4v3M10 12l3 3M38 12l-3 3"/>
            @break
        @case('aksesori')
            <path d="M12 42 30 6"/><path d="M26 6h8"/><path d="M36 42 18 6"/><path d="M14 6h8"/>
            @break
        @default
            <circle cx="24" cy="24" r="17"/><path d="m29 19-3 10-10 3 3-10Z"/>
    @endswitch
</svg>
