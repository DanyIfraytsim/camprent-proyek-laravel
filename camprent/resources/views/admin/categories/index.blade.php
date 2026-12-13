<x-layouts.admin title="Kategori">
    <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Kategori peralatan</h1>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_20rem]">
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Nama</th><th>Deskripsi</th><th class="text-right">Alat</th><th></th></tr></thead>
                <tbody>
                    @forelse ($categories as $c)
                        <tr>
                            <td class="font-semibold">{{ $c->name }}</td>
                            <td class="text-pine-700">{{ $c->description ?: '-' }}</td>
                            <td class="text-right">{{ $c->equipment_count }}</td>
                            <td class="whitespace-nowrap text-right">
                                @if(auth()->user()->isEmployee())<a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-outline btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline" data-confirm="Hapus kategori {{ $c->name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>@endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-pine-700">Belum ada kategori. Tambahkan lewat form di samping.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(auth()->user()->isEmployee())<form method="POST" action="{{ route('admin.categories.store') }}" class="panel h-fit space-y-4">
            @csrf
            <h2 class="text-lg font-bold text-pine-900">Tambah kategori</h2>
            <div>
                <label class="label" for="name">Nama</label>
                <input id="name" name="name" value="{{ old('name') }}" required class="input @error('name') input-error @enderror">
                @error('name') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label" for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="3" class="input">{{ old('description') }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <button class="btn btn-dark w-full">Simpan kategori</button>
        </form>@endif
    </div>
</x-layouts.admin>
