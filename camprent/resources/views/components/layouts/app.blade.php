@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' | CampRent' : 'CampRent | Sewa peralatan camping dan outdoor' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-3 focus:top-3 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Lewati ke konten</a>

    <header class="sticky top-0 z-40 border-b border-pine-100 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-xl font-extrabold text-pine-800">
                <x-gear-icon name="tenda" class="h-7 w-7 text-signal-500" />
                CampRent
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                <a href="{{ route('catalog.index') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-pine-800 hover:bg-pine-50 {{ request()->routeIs('catalog.*') ? 'bg-pine-50' : '' }}">Katalog</a>
                @auth
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-pine-800 hover:bg-pine-50">Dashboard admin</a>
                    @else
                        <a href="{{ route('rentals.index') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-pine-800 hover:bg-pine-50 {{ request()->routeIs('rentals.*') ? 'bg-pine-50' : '' }}">Pesanan saya</a>
                        <a href="{{ route('profile.edit') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-pine-800 hover:bg-pine-50">Profil</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-pine-800 hover:bg-pine-50">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm ml-1">Daftar</a>
                @endauth
            </nav>

            <button type="button" class="rounded-md p-2 text-pine-800 hover:bg-pine-50 md:hidden" data-nav-toggle="#mobile-nav" aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <nav id="mobile-nav" class="hidden border-t border-pine-100 px-4 pb-4 pt-2 md:hidden" aria-label="Navigasi seluler">
            <a href="{{ route('catalog.index') }}" class="block rounded-md px-3 py-2.5 text-sm font-semibold text-pine-800">Katalog</a>
            @auth
                @if (auth()->user()->isStaff())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-md px-3 py-2.5 text-sm font-semibold text-pine-800">Dashboard admin</a>
                @else
                    <a href="{{ route('rentals.index') }}" class="block rounded-md px-3 py-2.5 text-sm font-semibold text-pine-800">Pesanan saya</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-md px-3 py-2.5 text-sm font-semibold text-pine-800">Profil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-2 px-3">
                    @csrf
                    <button class="btn btn-outline btn-sm">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-md px-3 py-2.5 text-sm font-semibold text-pine-800">Masuk</a>
                <a href="{{ route('register') }}" class="mx-3 mt-2 btn btn-primary btn-sm">Daftar</a>
            @endauth
        </nav>
    </header>

    <main id="main" class="flex-1">
        <x-flash />
        {{ $slot }}
    </main>

    <footer class="mt-16 bg-pine-900 text-pine-100">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3">
            <div>
                <p class="font-display text-lg font-extrabold text-white">CampRent</p>
                <p class="mt-2 max-w-xs text-sm text-pine-200">Penyewaan peralatan camping dan outdoor. Cek stok, pesan, dan pantau pesanan dari satu tempat.</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold text-white">Jelajahi</p>
                <ul class="mt-2 space-y-1.5">
                    <li><a class="hover:underline" href="{{ route('catalog.index') }}">Katalog peralatan</a></li>
                    <li><a class="hover:underline" href="{{ route('home') }}#cara-sewa">Cara menyewa</a></li>
                    <li><a class="hover:underline" href="{{ route('home') }}#faq">Pertanyaan umum</a></li>
                </ul>
            </div>
            <div class="text-sm">
                <p class="font-semibold text-white">Proyek akhir Pemrograman Berbasis Website</p>
                <p class="mt-2 text-pine-200">Universitas Jember, tahun akademik 2026/2027 gasal. Kelompok 2.</p>
            </div>
        </div>
    </footer>
</body>
</html>
