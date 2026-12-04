<x-layouts.app title="Buat pesanan">
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <h1 class="text-3xl font-extrabold text-pine-900">Buat pesanan sewa</h1>
        <p class="mt-1 text-pine-700">Pilih tanggal dulu, lalu tambahkan alat. Stok dicek otomatis untuk tiap alat.</p>

        <form id="rental-form" method="POST" action="{{ route('rentals.store') }}"
              data-availability-url="{{ route('api.availability') }}"
              data-has-old="{{ old('items') ? '1' : '0' }}"
              class="mt-8 grid gap-6 lg:grid-cols-[1fr_18rem]">
            @csrf

            <div class="space-y-6">
                <section class="panel">
                    <h2 class="text-lg font-bold text-pine-900">Periode sewa</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="label" for="start_date">Tanggal mulai</label>
                            <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" required class="input @error('start_date') input-error @enderror">
                            @error('start_date') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="end_date">Tanggal selesai</label>
                            <input id="end_date" type="date" name="end_date" value="{{ old('end_date') }}" required class="input @error('end_date') input-error @enderror">
                            @error('end_date') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <p class="hint">Tanggal mulai dan selesai sama-sama dihitung sebagai hari sewa.</p>
                </section>

                <section class="panel">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-lg font-bold text-pine-900">Alat yang disewa</h2>
                        <button type="button" id="add-item" class="btn btn-outline btn-sm">Tambah alat</button>
                    </div>

                    <div id="item-rows" class="mt-4 space-y-4"></div>
                    <p id="empty-rows" class="mt-4 hidden text-sm text-pine-700">Belum ada alat. Pilih Tambah alat.</p>
                    @error('items') <p class="field-error">{{ $message }}</p> @enderror
                </section>

                <section class="panel">
                    <label class="label" for="note">Catatan untuk admin <span class="font-normal text-pine-600">(opsional)</span></label>
                    <textarea id="note" name="note" rows="3" maxlength="500" class="input" placeholder="Mis. jam pengambilan yang diinginkan">{{ old('note') }}</textarea>
                </section>
            </div>

            <aside class="gear-tag h-fit lg:sticky lg:top-24">
                <div class="p-5 pr-12">
                    <h2 class="text-lg font-bold text-pine-900">Ringkasan</h2>
                </div>
                <div class="tear-line"></div>
                <dl class="space-y-3 p-5 text-sm">
                    <div class="flex justify-between"><dt class="text-pine-700">Lama sewa</dt><dd id="summary-days" class="font-semibold">-</dd></div>
                    <div class="flex items-baseline justify-between border-t border-pine-100 pt-3">
                        <dt class="text-pine-700">Perkiraan total</dt>
                        <dd id="summary-total" class="text-xl font-extrabold text-signal-600">Rp 0</dd>
                    </div>
                </dl>
                <div class="px-5 pb-5">
                    <button id="submit-rental" class="btn btn-primary w-full" disabled>Kirim pesanan</button>
                    <p class="hint">Total akhir dihitung ulang oleh server. Setelah dikirim, Anda akan melihat rekening tujuan transfer.</p>
                </div>
            </aside>
        </form>
    </div>

    {{-- Data untuk JavaScript: JSON di dalam <script type="application/json"> aman dari XSS lewat @json --}}
    <script type="application/json" id="equipment-data">@json($equipment)</script>
    <script type="application/json" id="initial-items">@json($initialItems)</script>

    {{-- Cetakan satu baris alat; JavaScript menggandakannya lewat <template> (materi 5) --}}
    <template id="item-row-template">
        <div data-row class="rounded-lg border border-pine-100 bg-pine-50/60 p-4">
            <div class="grid gap-3 sm:grid-cols-[1fr_9rem]">
                <div>
                    <label class="label">Alat</label>
                    <select class="input" required>
                        <option value="">Pilih alat</option>
                    </select>
                    <p data-stock-info class="mt-1 text-xs text-pine-600"></p>
                </div>
                <div>
                    <label class="label">Jumlah</label>
                    <div class="flex">
                        <button type="button" data-dec class="rounded-l-md border border-r-0 border-pine-200 bg-white px-3 font-bold text-pine-800 hover:bg-pine-50" aria-label="Kurangi jumlah">-</button>
                        <input data-qty type="number" min="1" max="50" value="1" required class="input w-full rounded-none text-center">
                        <button type="button" data-inc class="rounded-r-md border border-l-0 border-pine-200 bg-white px-3 font-bold text-pine-800 hover:bg-pine-50" aria-label="Tambah jumlah">+</button>
                    </div>
                </div>
            </div>
            <div class="mt-3 flex items-center justify-between text-sm">
                <p class="text-pine-700">Subtotal <span data-subtotal class="font-bold text-pine-900">-</span></p>
                <button type="button" data-remove class="font-semibold text-rose-700 hover:underline">Hapus</button>
            </div>
        </div>
    </template>
</x-layouts.app>
