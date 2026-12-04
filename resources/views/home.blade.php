{{--
  MATERI 6 - Slicing website: halaman ini dipotong menjadi bagian-bagian terpisah
  (hero, kategori, unggulan, cara sewa, FAQ, ajakan). Tiap bagian = satu <section>.
--}}
<x-layouts.app>
@php
    $steps = [
                ['Daftar dan pilih alat', 'Buat akun pelanggan, lalu pilih alat dan jumlahnya. Katalog bisa dilihat tanpa login.'],
                ['Tentukan tanggal sewa', 'Sistem mengecek stok untuk tanggal itu dan menghitung total: tarif per hari x jumlah x lama sewa.'],
                ['Transfer dan unggah bukti', 'Bayar ke rekening yang tertera, lalu unggah foto atau PDF bukti transfer di halaman pesanan.'],
                ['Ambil dan kembalikan', 'Setelah admin memverifikasi, ambil alatnya. Kembalikan tepat waktu agar tidak kena denda harian.'],
    ];
    $faqs = [
                ['Apakah harus login untuk melihat katalog?', 'Tidak. Katalog, detail alat, dan cek stok terbuka untuk semua pengunjung. Login hanya dibutuhkan saat memesan.'],
                ['Bagaimana cara membayar?', 'Transfer manual ke rekening pengelola. Setelah itu unggah bukti transfer. Sistem tidak memproses pembayaran otomatis, admin yang memverifikasinya.'],
                ['Bagaimana total biaya dihitung?', 'Tarif sewa per hari dikali jumlah unit dikali lama sewa. Tanggal mulai dan selesai sama-sama dihitung, jadi 5 sampai 7 Desember berarti 3 hari.'],
                ['Apa yang terjadi bila terlambat mengembalikan?', 'Denda dihitung otomatis: jumlah hari terlambat dikali tarif denda harian yang ditetapkan pengelola.'],
                ['Bisakah stok berubah setelah saya memesan?', 'Pesanan yang menunggu konfirmasi, disetujui, atau sedang dipinjam menahan stok pada tanggalnya. Pesanan yang ditolak melepas stok kembali.'],
    ];
@endphp
    {{-- ===== Hero: pengecek stok adalah elemen utama ===== --}}
    <section class="contour text-white">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-14 sm:px-6 md:py-20 lg:grid-cols-[1.1fr_1fr]">
            <div>
                <h1 class="text-4xl font-extrabold leading-[1.05] sm:text-5xl lg:text-6xl">
                    Berangkat besok?<br>Cek dulu alat mana yang masih ada.
                </h1>
                <p class="mt-5 max-w-lg text-lg text-pine-100">
                    Pilih tanggal sewa, lihat stok tenda, carrier, dan sleeping bag saat itu juga. Tanpa tanya satu per satu lewat chat.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('catalog.index') }}" class="btn btn-primary">Lihat katalog</a>
                    @guest
                        <a href="{{ route('register') }}" class="btn border border-white/40 text-white hover:bg-white/10">Buat akun pelanggan</a>
                    @endguest
                </div>
                <p class="mt-8 text-sm text-pine-200">{{ $equipmentCount }} jenis peralatan di {{ $categories->count() }} kategori. Pembayaran lewat transfer, dicek langsung oleh admin.</p>
            </div>

            <div class="gear-tag text-ink shadow-xl"
                 data-availability data-url="{{ route('api.availability') }}" data-limit="6">
                <div class="p-5 pr-12 sm:p-6 sm:pr-14">
                    <h2 class="text-lg font-bold text-pine-900">Cek stok untuk tanggal sewa</h2>
                    <p class="mt-1 text-sm text-pine-700">Hasil diambil dari data pesanan yang sedang berjalan.</p>
                </div>
                <div class="tear-line"></div>
                <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <label class="label" for="hero-start">Mulai</label>
                        <input id="hero-start" type="date" class="input" data-start>
                    </div>
                    <div>
                        <label class="label" for="hero-end">Selesai</label>
                        <input id="hero-end" type="date" class="input" data-end>
                    </div>
                    <p class="text-xs font-semibold text-pine-700 sm:col-span-2" data-days aria-live="polite"></p>
                </div>
                <div class="min-h-24 border-t border-pine-100 px-5 py-3 sm:px-6" data-result aria-live="polite">
                    <p class="py-3 text-sm text-pine-700">Pilih tanggal mulai dan selesai untuk melihat stok.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== Kategori ===== --}}
    <section class="mx-auto max-w-6xl px-4 pt-14 sm:px-6">
        <h2 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Cari berdasarkan kebutuhan</h2>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['kategori' => $category->slug]) }}"
                   class="flex items-center gap-3 rounded-lg border border-pine-100 bg-white p-4 transition-colors hover:border-pine-300 hover:bg-pine-50">
                    <x-gear-icon :name="$category->slug" class="h-9 w-9 shrink-0 text-pine-500" />
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold text-pine-900">{{ $category->name }}</span>
                        <span class="text-xs text-pine-600">{{ $category->equipment_count }} alat</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ===== Stok terbanyak ===== --}}
    <section class="mx-auto max-w-6xl px-4 pt-14 sm:px-6">
        <div class="flex items-end justify-between gap-4">
            <h2 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Paling banyak tersedia</h2>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-signal-600 hover:underline">Semua peralatan</a>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($featured as $item)
                <x-equipment-card :item="$item" />
            @empty
                <p class="text-sm text-pine-700 sm:col-span-4">Belum ada peralatan di katalog.</p>
            @endforelse
        </div>
    </section>

    {{-- ===== Cara sewa: ini urutan langkah sungguhan, jadi diberi nomor ===== --}}
    <section id="cara-sewa" class="mx-auto max-w-6xl scroll-mt-20 px-4 pt-16 sm:px-6">
        <h2 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Dari memilih sampai mengembalikan</h2>
        <ol class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $i => [$title, $text])
                <li class="border-t-4 border-pine-700 pt-4">
                    <p class="font-display text-3xl font-extrabold text-signal-500">{{ $i + 1 }}</p>
                    <h3 class="mt-2 text-lg font-bold text-pine-900">{{ $title }}</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-pine-800">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- ===== FAQ (aksordeon dikendalikan JavaScript) ===== --}}
    <section id="faq" class="mx-auto max-w-3xl scroll-mt-20 px-4 pt-16 sm:px-6">
        <h2 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Pertanyaan yang sering muncul</h2>
        <div class="mt-6 divide-y divide-pine-100 rounded-lg border border-pine-100 bg-white" data-accordion>
            @foreach ($faqs as $i => [$q, $a])
                <div>
                    <h3>
                        <button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-base font-semibold text-pine-900"
                                data-accordion-trigger aria-expanded="false" aria-controls="faq-{{ $i }}" id="faq-btn-{{ $i }}">
                            {{ $q }}
                            <span class="accordion-icon text-2xl leading-none text-signal-500" aria-hidden="true">+</span>
                        </button>
                    </h3>
                    <div id="faq-{{ $i }}" class="accordion-panel" role="region" aria-labelledby="faq-btn-{{ $i }}" data-open="false">
                        <div><p class="px-5 pb-5 text-sm leading-relaxed text-pine-800">{{ $a }}</p></div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== Ajakan ===== --}}
    <section class="mx-auto mt-16 max-w-6xl px-4 sm:px-6">
        <div class="contour flex flex-col items-start justify-between gap-6 rounded-xl px-6 py-10 text-white sm:flex-row sm:items-center sm:px-10">
            <div>
                <h2 class="text-2xl font-extrabold sm:text-3xl">Rencana naik gunung akhir pekan ini?</h2>
                <p class="mt-1.5 text-pine-100">Pesan hari ini supaya alatnya tidak keburu dipakai orang lain.</p>
            </div>
            <a href="{{ auth()->check() ? route('rentals.create') : route('register') }}" class="btn btn-primary shrink-0">
                {{ auth()->check() ? 'Buat pesanan' : 'Daftar dan pesan' }}
            </a>
        </div>
    </section>
</x-layouts.app>
