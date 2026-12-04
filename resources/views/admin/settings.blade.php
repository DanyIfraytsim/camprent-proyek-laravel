<x-layouts.admin title="Pengaturan">
    <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Pengaturan</h1>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="panel mt-6 max-w-xl space-y-5">
        @csrf @method('PUT')
        <div>
            <label class="label" for="daily_fine">Tarif denda per hari keterlambatan (Rp)</label>
            <input id="daily_fine" type="number" min="0" step="500" name="daily_fine" value="{{ old('daily_fine', $dailyFine) }}" required class="input @error('daily_fine') input-error @enderror">
            <p class="hint">Denda = jumlah hari terlambat x tarif ini, dihitung saat pengembalian dicatat.</p>
            @error('daily_fine') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="bank_account">Rekening tujuan transfer</label>
            <textarea id="bank_account" name="bank_account" rows="3" class="input @error('bank_account') input-error @enderror">{{ old('bank_account', $bankAccount) }}</textarea>
            <p class="hint">Ditampilkan kepada pelanggan di halaman pesanan.</p>
            @error('bank_account') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <button class="btn btn-dark">Simpan pengaturan</button>
    </form>
</x-layouts.admin>
