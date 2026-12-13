<x-layouts.admin title="Peralatan">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <h1 class="text-2xl font-extrabold text-pine-900 sm:text-3xl">Peralatan</h1>
        @if(auth()->user()->isEmployee())<a href="{{ route('admin.equipment.create') }}" class="btn btn-primary">Tambah peralatan</a>@endif
    </div>

    <form method="GET" class="mt-5 flex max-w-md gap-2">
        <label for="q" class="sr-only">Cari nama alat</label>
        <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Cari nama alat">
        <button class="btn btn-dark">Cari</button>
    </form>

    <div class="table-wrap mt-5">
        <table class="table">
            <thead><tr><th>Alat</th><th>Kategori</th><th class="text-right">Tarif/hari</th><th class="text-right">Stok</th><th>Katalog</th><th></th></tr></thead>
            <tbody>
                @forelse ($items as $e)
                    <tr>
                        <td class="font-semibold"><div class="flex items-center gap-3">@if($e->photo_url)<img src="{{ $e->photo_url }}" class="h-12 w-16 rounded object-cover" alt="{{ $e->name }}">@endif{{ $e->name }}</div></td>
                        <td>{{ $e->category?->name }}</td>
                        <td class="text-right">@rupiah($e->price_per_day)</td>
                        <td class="text-right {{ $e->stock <= 2 ? 'font-bold text-amber-700' : '' }}">{{ $e->stock }}</td>
                        <td>
                            @if ($e->is_active)
                                <span class="badge bg-emerald-100 text-emerald-900 ring-emerald-300">Tampil</span>
                            @else
                                <span class="badge bg-slate-100 text-slate-800 ring-slate-300">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap text-right">
                            @if(auth()->user()->isEmployee())<a href="{{ route('admin.equipment.edit', $e) }}" class="btn btn-outline btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.equipment.destroy', $e) }}" class="inline" data-confirm="Hapus {{ $e->name }}? Alat yang punya riwayat sewa hanya disembunyikan.">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>@endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-pine-700">Tidak ada peralatan yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $items->links() }}</div>
</x-layouts.admin>
