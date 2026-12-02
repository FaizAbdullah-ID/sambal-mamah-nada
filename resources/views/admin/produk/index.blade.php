@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="font-headline-md text-2xl md:text-3xl text-primary font-bold">Kelola Produk</h1>
        <p class="text-sm text-on-surface-variant mt-1">Edit deskripsi, foto, harga, dan stok sambal.</p>
    </div>
    <a href="{{ route('admin.produk.create') }}"
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-white text-sm font-semibold shadow-sm transition-all">
        <span class="material-symbols-outlined text-[18px]">add</span>
        <span>Tambah Produk</span>
    </a>
</div>

<div class="bg-white rounded-2xl border border-parchment-container shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-parchment-base text-on-surface-variant">
                <tr>
                    <th class="px-6 py-3 font-semibold">Produk</th>
                    <th class="px-6 py-3 font-semibold">Kategori</th>
                    <th class="px-6 py-3 font-semibold">Harga</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-parchment-container">
                @forelse ($products as $item)
                    <tr class="hover:bg-parchment-base/50">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="w-12 h-12 rounded-xl object-cover bg-parchment-base border border-parchment-container">
                                <div>
                                    <div class="font-semibold text-on-surface">{{ $item->nama }}</div>
                                    <div class="text-xs text-on-surface-variant">{{ $item->berat }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-on-surface-variant">{{ $item->kategori ?? '-' }}</td>
                        <td class="px-6 py-4 font-medium">{{ $item->harga_formatted }}</td>
                        <td class="px-6 py-4">
                            @if ($item->aktif)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right space-x-3">
                            <a href="{{ route('admin.produk.edit', $item) }}" class="text-primary font-semibold hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.produk.destroy', $item) }}" class="inline"
                                onsubmit="return confirm('Yakin ingin menghapus produk {{ $item->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-on-surface-variant">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
