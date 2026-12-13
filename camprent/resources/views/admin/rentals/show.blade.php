@php
    use App\Enums\PaymentStatus;
    use App\Enums\RentalStatus;
@endphp
<x-layouts.admin :title="'Pesanan '.$rental->code">
    <a href="{{ route('admin.rentals.index') }}" class="text-sm font-semibold text-pine-700 hover:underline">Kembali ke pesanan</a>

    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">{{ $rental->code }}</h1>
        <x-status-badge :status="$rental->status" />
        <x-status-badge :status="$rental->payment_status" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <section class="panel text-sm">
                <h2 class="text-base font-bold text-pine-900">Pelanggan</h2>
                <dl class="mt-3 grid gap-x-6 gap-y-2 sm:grid-cols-2">
                    <div><dt class="text-pine-600">Nama</dt><dd class="font-semibold">{{ $rental->user->name }}</dd></div>
                    <div><dt class="text-pine-600">Telepon</dt><dd class="font-semibold">{{ $rental->user->phone }}</dd></div>
                    <div><dt class="text-pine-600">Email</dt><dd class="font-semibold">{{ $rental->user->email }}</dd></div>
                    <div><dt class="text-pine-600">Alamat</dt><dd class="font-semibold">{{ $rental->user->address ?: '-' }}</dd></div>
                    <div><dt class="text-pine-600">Periode sewa</dt><dd class="font-semibold">{{ $rental->start_date->translatedFormat('j M Y') }} sampai {{ $rental->end_date->translatedFormat('j M Y') }} ({{ $rental->days }} hari)</dd></div>
                    <div><dt class="text-pine-600">Dipesan</dt><dd class="font-semibold">{{ $rental->created_at->translatedFormat('j M Y, H:i') }}</dd></div>
                </dl>
                @if ($rental->note)
                    <p class="mt-3 border-t border-pine-100 pt-3"><span class="text-pine-600">Catatan pelanggan:</span> {{ $rental->note }}</p>
                @endif
            </section>

            <section class="table-wrap">
                <table class="table">
                    <thead><tr><th>Alat</th><th class="text-right">Jumlah</th><th class="text-right">Tarif/hari</th><th class="text-right">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($rental->items as $item)
                            <tr>
                                <td class="font-semibold">{{ $item->equipment->name }}<div class="text-xs font-normal">{{ ($item->start_date ?? $rental->start_date)->format('d/m/Y') }} – {{ ($item->end_date ?? $rental->end_date)->format('d/m/Y') }} ({{ \App\Services\RentalCalculator::days($item->start_date ?? $rental->start_date, $item->end_date ?? $rental->end_date) }} hari)</div></td>
                                <td class="text-right">{{ $item->quantity }}</td>
                                <td class="text-right">@rupiah($item->price_per_day)</td>
                                <td class="text-right">@rupiah($item->subtotal)</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="px-4 py-3 text-right text-pine-700">Biaya sewa</td><td class="px-4 py-3 text-right font-semibold">@rupiah($rental->total_price)</td></tr>
                        @if ($rental->fine_amount > 0)
                            <tr><td colspan="3" class="px-4 py-3 text-right text-rose-700">Denda ({{ $rental->late_days }} hari)</td><td class="px-4 py-3 text-right font-semibold text-rose-700">@rupiah($rental->fine_amount)</td></tr>
                        @endif
                        <tr class="bg-pine-50"><td colspan="3" class="px-4 py-3 text-right font-bold">Total</td><td class="px-4 py-3 text-right text-lg font-extrabold text-signal-600">@rupiah($rental->grandTotal())</td></tr>
                    </tfoot>
                </table>
            </section>

            @if ($rental->status === RentalStatus::Selesai)
                <section class="panel text-sm">
                    <h2 class="text-base font-bold text-pine-900">Pengembalian tercatat</h2>
                    <p class="mt-2">Dikembalikan {{ $rental->returned_at?->translatedFormat('j F Y') }}, kondisi {{ str_replace('_', ' ', $rental->return_condition) }}, terlambat {{ $rental->late_days }} hari.</p>
                    @if ($rental->return_note) <p class="mt-1 text-pine-700">{{ $rental->return_note }}</p> @endif
                </section>
            @endif
        </div>

        <div class="space-y-6">
            
            <section class="gear-tag">
                <div class="p-5 pr-12"><h2 class="text-base font-bold text-pine-900">Bukti pembayaran</h2></div>
                <div class="tear-line"></div>
                <div class="space-y-3 p-5 text-sm">
                    @if ($rental->payment_proof)
                        <a href="{{ route('rentals.proof', $rental) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm w-full">Buka bukti transfer</a>
                    @else
                        <p class="text-pine-700">Pelanggan belum mengunggah bukti.</p>
                    @endif

                    @if (auth()->user()->isEmployee() && $rental->payment_status === PaymentStatus::MenungguVerifikasi)
                        <div class="grid grid-cols-2 gap-2">
                            <form method="POST" action="{{ route('admin.rentals.payment', $rental) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="decision" value="verify">
                                <button class="btn btn-dark w-full">Verifikasi</button>
                            </form>
                            <form method="POST" action="{{ route('admin.rentals.payment', $rental) }}" data-confirm="Tolak bukti pembayaran ini?">
                                @csrf @method('PATCH')
                                <input type="hidden" name="decision" value="reject">
                                <button class="btn btn-danger w-full">Tolak</button>
                            </form>
                        </div>
                    @endif
                </div>
            </section>

            
            @if (auth()->user()->isEmployee() && count($rental->status->nextOptions()))
                <section class="panel text-sm">
                    <h2 class="text-base font-bold text-pine-900">Ubah status</h2>
                    <form method="POST" action="{{ route('admin.rentals.status', $rental) }}" class="mt-3 space-y-3">
                        @csrf @method('PATCH')
                        <div>
                            <label class="label" for="status">Status baru</label>
                            <select id="status" name="status" class="input @error('status') input-error @enderror" required>
                                @foreach ($rental->status->nextOptions() as $opt)
                                    <option value="{{ $opt->value }}">{{ $opt->label() }}</option>
                                @endforeach
                            </select>
                            @error('status') <p class="field-error">{{ $message }}</p> @enderror
                            @if ($rental->payment_status !== PaymentStatus::Terverifikasi)
                                <p class="hint">Status "Sedang dipinjam" butuh pembayaran terverifikasi.</p>
                            @endif
                        </div>
                        <div>
                            <label class="label" for="admin_note">Catatan untuk pelanggan</label>
                            <textarea id="admin_note" name="admin_note" rows="2" class="input">{{ old('admin_note', $rental->admin_note) }}</textarea>
                        </div>
                        <button class="btn btn-dark w-full">Simpan status</button>
                    </form>
                </section>
            @endif

            
            @if (auth()->user()->isEmployee() && $rental->status === RentalStatus::Dipinjam)
                <section class="panel text-sm">
                    <h2 class="text-base font-bold text-pine-900">Catat pengembalian</h2>
                    @if ($rental->isOverdue())
                        <p class="mt-2 rounded-md bg-rose-50 px-3 py-2 text-rose-800">Sudah terlambat {{ $rental->currentLateDays() }} hari dari {{ $rental->end_date->translatedFormat('j M Y') }}.</p>
                    @endif
                    <form method="POST" action="{{ route('admin.rentals.return', $rental) }}" class="mt-3 space-y-3">
                        @csrf
                        <div>
                            <label class="label" for="returned_at">Tanggal dikembalikan</label>
                            <input id="returned_at" type="date" name="returned_at" value="{{ old('returned_at', today()->toDateString()) }}"
                                   min="{{ $rental->start_date->toDateString() }}" max="{{ today()->toDateString() }}" required class="input @error('returned_at') input-error @enderror">
                            @error('returned_at') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label" for="return_condition">Kondisi barang</label>
                            <select id="return_condition" name="return_condition" class="input" required>
                                <option value="baik">Baik</option>
                                <option value="rusak_ringan">Rusak ringan</option>
                                <option value="rusak_berat">Rusak berat</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>
                        <div>
                            <label class="label" for="return_note">Catatan kondisi</label>
                            <textarea id="return_note" name="return_note" rows="2" class="input">{{ old('return_note') }}</textarea>
                        </div>
                        <p class="hint">Denda terlambat dihitung otomatis: hari terlambat x @rupiah($dailyFine) per hari.</p>
                        <button class="btn btn-primary w-full">Simpan pengembalian</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
</x-layouts.admin>
