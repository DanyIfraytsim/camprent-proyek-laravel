<x-layouts.app :title="'Pesanan '.$rental->code">
    @if (session('rental_created'))
        <span hidden data-clear-rental-draft="camprent:draft:v2:{{ auth()->id() }}"></span>
    @endif
    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <a href="{{ route('rentals.index') }}" class="text-sm font-semibold text-pine-700 hover:underline">Kembali ke pesanan saya</a>

        <div class="mt-3 flex flex-wrap items-center gap-3">
            <h1 class="text-3xl font-extrabold text-pine-900">{{ $rental->code }}</h1>
            <x-status-badge :status="$rental->status" />
        </div>
        <p class="mt-1 text-pine-700">
            {{ $rental->start_date->translatedFormat('l, j F Y') }} sampai {{ $rental->end_date->translatedFormat('l, j F Y') }} ({{ $rental->days }} hari)
        </p>

        @if ($rental->admin_note)
            <div class="mt-5 rounded-md border border-pine-200 bg-pine-50 px-4 py-3 text-sm text-pine-900">
                <p class="font-semibold">Catatan dari admin</p>
                <p class="mt-0.5">{{ $rental->admin_note }}</p>
            </div>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
            <div class="space-y-6">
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
                            <tr><td colspan="3" class="px-4 py-3 text-right text-pine-700">Biaya sewa seluruh alat</td><td class="px-4 py-3 text-right font-semibold">@rupiah($rental->total_price)</td></tr>
                            @if ($rental->fine_amount > 0)
                                <tr><td colspan="3" class="px-4 py-3 text-right text-rose-700">Denda terlambat {{ $rental->late_days }} hari</td><td class="px-4 py-3 text-right font-semibold text-rose-700">@rupiah($rental->fine_amount)</td></tr>
                            @endif
                            <tr class="bg-pine-50"><td colspan="3" class="px-4 py-3 text-right font-bold">Total</td><td class="px-4 py-3 text-right text-lg font-extrabold text-signal-600">@rupiah($rental->grandTotal())</td></tr>
                        </tfoot>
                    </table>
                </section>

                @if ($rental->status === \App\Enums\RentalStatus::Dipinjam)
                    <div class="rounded-md border border-orange-300 bg-orange-50 px-4 py-3 text-sm text-orange-900">
                        Tanggal akhir seluruh pesanan: {{ $rental->end_date->translatedFormat('j F Y') }}.
                        @if ($dailyFine > 0) Keterlambatan dikenai denda @rupiah($dailyFine) per hari. @endif
                        @if ($rental->isOverdue())
                            <strong class="block">Pesanan ini sudah terlambat {{ $rental->currentLateDays() }} hari.</strong>
                        @endif
                    </div>
                @endif

                @if ($rental->status === \App\Enums\RentalStatus::Selesai)
                    <section class="panel text-sm">
                        <h2 class="text-base font-bold text-pine-900">Pengembalian</h2>
                        <p class="mt-2">Dikembalikan {{ $rental->returned_at?->translatedFormat('j F Y') }}, kondisi: {{ str_replace('_', ' ', $rental->return_condition) }}.</p>
                        @if ($rental->return_note) <p class="mt-1 text-pine-700">{{ $rental->return_note }}</p> @endif
                    </section>
                @endif

                @if ($rental->note)
                    <section class="panel text-sm">
                        <h2 class="text-base font-bold text-pine-900">Catatan Anda</h2>
                        <p class="mt-2 text-pine-800">{{ $rental->note }}</p>
                    </section>
                @endif
            </div>

            
            <aside class="gear-tag h-fit">
                <div class="p-5 pr-12">
                    <h2 class="text-lg font-bold text-pine-900">Pembayaran</h2>
                    <div class="mt-2"><x-status-badge :status="$rental->payment_status" /></div>
                </div>
                <div class="tear-line"></div>
                <div class="space-y-4 p-5 text-sm">
                    @if ($rental->status !== \App\Enums\RentalStatus::Ditolak)
                        <div>
                            <p class="font-semibold text-pine-900">Transfer ke</p>
                            <p class="mt-1 whitespace-pre-line text-pine-800">{{ $bankAccount ?: 'Rekening belum diatur admin.' }}</p>
                            <p class="mt-2 text-pine-700">Jumlah: <strong>@rupiah($rental->total_price)</strong></p>
                        </div>
                    @endif

                    @if ($rental->payment_proof)
                        <a href="{{ route('rentals.proof', $rental) }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm w-full">Lihat bukti yang diunggah</a>
                    @endif

                    @if ($canUpload)
                        <form method="POST" action="{{ route('rentals.upload', $rental) }}" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <label class="label" for="proof">{{ $rental->payment_proof ? 'Unggah ulang bukti' : 'Unggah bukti transfer' }}</label>
                                <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required
                                       data-file-label="#proof-name" data-max-bytes="2097152"
                                       class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-pine-100 file:px-3 file:py-2 file:font-semibold file:text-pine-800">
                                <p id="proof-name" class="hint">JPG, PNG, atau PDF. Maksimal 2 MB.</p>
                                @error('proof') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                            <button class="btn btn-primary w-full">Kirim bukti</button>
                        </form>
                    @elseif ($rental->payment_status === \App\Enums\PaymentStatus::MenungguVerifikasi)
                        <p class="text-pine-700">Bukti sudah diterima. Admin sedang memeriksanya.</p>
                    @endif
                </div>
            </aside>
        </div>
    </div>
</x-layouts.app>
