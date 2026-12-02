@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.produk.index') }}" class="text-sm text-primary hover:underline">← Kembali ke Daftar Produk</a>
    <h1 class="font-headline-md text-2xl md:text-3xl text-primary font-bold mt-2">Tambah Produk Baru</h1>
</div>

@if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
        <ul class="space-y-1">
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data"
    class="bg-white rounded-2xl border border-parchment-container shadow-sm p-6 md:p-8 space-y-6 max-w-3xl">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="nama" class="block text-sm font-semibold mb-1.5">Nama Produk *</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="kategori" class="block text-sm font-semibold mb-1.5">Kategori</label>
            <input type="text" id="kategori" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Seafood, Khas Kalimantan"
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="berat" class="block text-sm font-semibold mb-1.5">Berat Bersih *</label>
            <input type="text" id="berat" name="berat" value="{{ old('berat', '150 gr') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="harga" class="block text-sm font-semibold mb-1.5">Harga (Rp) *</label>
            <input type="number" id="harga" name="harga" value="{{ old('harga', 0) }}" min="0" required
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="badge" class="block text-sm font-semibold mb-1.5">Badge (Opsional)</label>
            <input type="text" id="badge" name="badge" value="{{ old('badge') }}" placeholder="Contoh: Best Seller, Baru"
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
    </div>

    <div>
        <label for="deskripsi" class="block text-sm font-semibold mb-1.5">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
            class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">{{ old('deskripsi') }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div>
            <label for="rasa" class="block text-sm font-semibold mb-1.5">Profil Rasa</label>
            <input type="text" id="rasa" name="rasa" value="{{ old('rasa') }}"
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="saran_penyajian" class="block text-sm font-semibold mb-1.5">Saran Penyajian</label>
            <input type="text" id="saran_penyajian" name="saran_penyajian" value="{{ old('saran_penyajian') }}"
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="daya_tahan_segel" class="block text-sm font-semibold mb-1.5">Daya Tahan (Tersegel)</label>
            <input type="text" id="daya_tahan_segel" name="daya_tahan_segel" value="{{ old('daya_tahan_segel') }}"
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
        <div>
            <label for="daya_tahan_buka" class="block text-sm font-semibold mb-1.5">Daya Tahan (Setelah Dibuka)</label>
            <input type="text" id="daya_tahan_buka" name="daya_tahan_buka" value="{{ old('daya_tahan_buka') }}"
                class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
        </div>
    </div>

    <div>
        <label for="shopee_url" class="block text-sm font-semibold mb-1.5">Link Produk Shopee (Opsional)</label>
        <input type="url" id="shopee_url" name="shopee_url" value="{{ old('shopee_url') }}" placeholder="https://shopee.co.id/..."
            class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30">
    </div>

    <div>
        <label for="gambar" class="block text-sm font-semibold mb-1.5">Foto Produk (JPG/PNG/WEBP, maks. 2MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/webp"
            class="w-full text-sm text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
    </div>

    <div class="flex flex-wrap gap-6 pt-2">
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="aktif" value="1" checked class="w-4 h-4 rounded text-primary">
            <span class="text-sm font-medium">Tampilkan di Katalog</span>
        </label>
        <label class="inline-flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="best_seller" value="1" class="w-4 h-4 rounded text-primary">
            <span class="text-sm font-medium">Best Seller</span>
        </label>
    </div>

    <div class="pt-4">
        <button type="submit"
            class="px-6 py-3 rounded-xl bg-primary hover:bg-primary-container text-white font-semibold shadow-sm transition-all">
            Simpan Produk
        </button>
    </div>
</form>
@endsection
