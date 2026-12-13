@props(['title' => 'Admin'])
@php
    $nav = [
        ['admin.dashboard', 'Ringkasan', 'admin.dashboard'],
        ['admin.rentals.index', 'Pesanan', 'admin.rentals.*'],
        ['admin.equipment.index', 'Peralatan', 'admin.equipment.*'],
        ['admin.categories.index', 'Kategori', 'admin.categories.*'],
        ['admin.reports.index', 'Laporan', 'admin.reports.*'],
        ...(auth()->user()->isEmployee() ? [['admin.settings.edit', 'Pengaturan', 'admin.settings.*']] : []),
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | {{ auth()->user()->role->label() }} CampRent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Public+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen lg:flex">
    <aside class="bg-pine-900 text-pine-100 lg:sticky lg:top-0 lg:h-screen lg:w-60 lg:shrink-0">
        <div class="flex items-center justify-between px-4 py-4 lg:block lg:px-5 lg:py-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-display text-xl font-extrabold text-white">
                <x-gear-icon name="tenda" class="h-7 w-7 text-signal-400" />
                CampRent
            </a>
            <p class="hidden text-xs text-pine-300 lg:mt-1 lg:block">Panel {{ auth()->user()->role->label() }}</p>
            <button type="button" class="rounded-md p-2 hover:bg-pine-800 lg:hidden" data-nav-toggle="#admin-nav" aria-expanded="false" aria-controls="admin-nav" aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
        <nav id="admin-nav" class="hidden px-3 pb-4 lg:block" aria-label="Menu admin">
            @foreach ($nav as [$route, $label, $pattern])
                <a href="{{ route($route) }}"
                   class="mb-1 block rounded-md px-3 py-2.5 text-sm font-semibold {{ request()->routeIs($pattern) ? 'bg-pine-700 text-white' : 'text-pine-200 hover:bg-pine-800' }}">
                    {{ $label }}
                </a>
            @endforeach
            <div class="mt-4 border-t border-pine-700 pt-4">
                <p class="px-3 text-xs text-pine-300">{{ auth()->user()->name }}</p>
                <a href="{{ route('home') }}" class="mt-1 block rounded-md px-3 py-2 text-sm text-pine-200 hover:bg-pine-800">Lihat situs</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full rounded-md px-3 py-2 text-left text-sm text-pine-200 hover:bg-pine-800">Keluar</button>
                </form>
            </div>
        </nav>
    </aside>

    <main class="min-w-0 flex-1 px-4 py-6 sm:px-8 sm:py-8">
        <x-flash />
        {{ $slot }}
    </main>
</body>
</html>
