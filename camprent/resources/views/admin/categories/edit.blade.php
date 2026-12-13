<x-layouts.admin title="Ubah kategori">
    <a href="{{ route('admin.categories.index') }}" class="text-sm font-semibold text-pine-700 hover:underline">Kembali ke kategori</a>
    <h1 class="mt-2 text-2xl font-extrabold text-pine-900 sm:text-3xl">Ubah kategori</h1>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="panel mt-6 max-w-xl space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="label" for="name">Nama</label>
            <input id="name" name="name" value="{{ old('name', $category->name) }}" required class="input @error('name') input-error @enderror">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="input">{{ old('description', $category->description) }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <button class="btn btn-dark">Simpan perubahan</button>
    </form>
</x-layouts.admin>
