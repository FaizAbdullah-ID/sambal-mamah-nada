@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-8">
    <h1 class="font-headline-md text-2xl md:text-3xl text-primary font-bold">Dashboard Admin</h1>
    <p class="text-sm text-on-surface-variant mt-1">Ringkasan toko dan produk Sambal Mamah Nada.</p>
</div>

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">
    <div class="bg-white rounded-2xl p-6 border border-parchment-container shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-sm text-on-surface-variant">Total Produk</span>
            <span class="material-symbols-outlined text-primary">inventory_2</span>
        </div>
        <div class="text-3xl font-bold text-primary mt-2">{{ $totalProduk }}</div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-parchment-container shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-sm text-on-surface-variant">Produk Aktif</span>
            <span class="material-symbols-outlined text-halal-emerald">check_circle</span>
        </div>
        <div class="text-3xl font-bold text-halal-emerald mt-2">{{ $produkAktif }}</div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-parchment-container shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-sm text-on-surface-variant">Pelanggan Terdaftar</span>
            <span class="material-symbols-outlined text-primary">group</span>
        </div>
        <div class="text-3xl font-bold text-on-surface mt-2">{{ $totalUser }}</div>
    </div>
</div>

{{-- Produk Terbaru --}}
<div class="bg-white rounded-2xl border border-parchment-container shadow-sm overflow-hidden">
    <div class="p-6 border-b border-parchment-container flex items-center justify-between">
        <h2 class="font-headline-sm text-lg font-bold text-primary">Daftar Produk</h2>
        <a href="{{ route('admin.produk.index') }}" class="text-sm font-semibold text-primary hover:underline">
            Kelola Semua →
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-parchment-base text-on-surface-variant">
                <tr>
                    <th class="px-6 py-3 font-semibold">Produk</th>
                    <th class="px-6 py-3 font-semibold">Harga</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-parchment-container">
                @forelse ($produkTerbaru as $item)
                    <tr class="hover:bg-parchment-base/50">
                        <td class="px-6 py-4 flex items-center gap-3">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="w-10 h-10 rounded-lg object-cover bg-parchment-base border border-parchment-container">
                            <div>
                                <div class="font-semibold text-on-surface">{{ $item->nama }}</div>
                                <div class="text-xs text-on-surface-variant">{{ $item->berat }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-medium">{{ $item->harga_formatted }}</td>
                        <td class="px-6 py-4">
                            @if ($item->aktif)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.produk.edit', $item) }}" class="text-primary font-semibold hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-on-surface-variant">Belum ada produk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
