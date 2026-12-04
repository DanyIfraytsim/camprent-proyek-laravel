@php $editing = $equipment->exists; @endphp
<x-layouts.admin :title="$editing ? 'Ubah peralatan' : 'Tambah peralatan'">
    <a href="{{ route('admin.equipment.index') }}" class="text-sm font-semibold text-pine-700 hover:underline">Kembali ke peralatan</a>
    <h1 class="mt-2 text-2xl font-extrabold text-pine-900 sm:text-3xl">{{ $editing ? 'Ubah peralatan' : 'Tambah peralatan' }}</h1>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.equipment.update', $equipment) : route('admin.equipment.store') }}"
          class="panel mt-6 grid max-w-3xl gap-5 sm:grid-cols-2">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="sm:col-span-2">
            <label class="label" for="name">Nama alat</label>
            <input id="name" name="name" value="{{ old('name', $equipment->name) }}" required class="input @error('name') input-error @enderror">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label" for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required class="input @error('category_id') input-error @enderror">
                <option value="">Pilih kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected((int) old('category_id', $equipment->category_id) === $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="label" for="price_per_day">Tarif per hari (Rp)</label>
                <input id="price_per_day" type="number" min="1000" step="500" name="price_per_day" value="{{ old('price_per_day', $equipment->price_per_day) }}" required class="input @error('price_per_day') input-error @enderror">
                @error('price_per_day') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="stock">Jumlah stok</label>
                <input id="stock" type="number" min="0" name="stock" value="{{ old('stock', $equipment->stock) }}" required class="input @error('stock') input-error @enderror">
                @error('stock') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="input">{{ old('description', $equipment->description) }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="specs">Spesifikasi</label>
            <textarea id="specs" name="specs" rows="4" class="input" placeholder="Satu spesifikasi per baris">{{ old('specs', $equipment->specs) }}</textarea>
            <p class="hint">Setiap baris tampil sebagai satu butir di halaman detail.</p>
            @error('specs') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label class="label" for="photo">Foto</label>
            <div class="flex items-center gap-4">
                <img id="photo-preview" src="{{ $equipment->photo_url }}" alt="Foto alat" class="{{ $equipment->photo_url ? '' : 'hidden' }} h-20 w-20 rounded-md object-cover">
                <input id="photo" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp" data-preview="#photo-preview"
                       class="block w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-pine-100 file:px-3 file:py-2 file:font-semibold file:text-pine-800">
            </div>
            <p class="hint">JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan untuk mempertahankan foto saat ini.</p>
            @error('photo') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label class="flex items-center gap-2 text-sm font-semibold text-pine-900">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $equipment->is_active)) class="rounded border-pine-300 text-pine-700 focus:ring-pine-300">
                Tampilkan di katalog
            </label>
        </div>

        <div class="sm:col-span-2">
            <button class="btn btn-dark">{{ $editing ? 'Simpan perubahan' : 'Simpan peralatan' }}</button>
        </div>
    </form>
</x-layouts.admin>
