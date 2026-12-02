@extends('layouts.app')

@section('title', 'Katalog Varian ' . config('sambal.brand') . ' - ' . config('sambal.tagline'))
@section('description', config('sambal.deskripsi_singkat'))

@section('content')

    {{-- Judul halaman & filter --}}
    <section class="w-full bg-parchment-surface relative overflow-hidden">
        <div
            class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-pastry-gold/10 pointer-events-none">
        </div>
        <div class="w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop py-space-xl relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
                <div class="max-w-2xl">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary font-label-md text-label-md uppercase tracking-widest mb-3">
                        <span class="material-symbols-outlined text-[16px]">verified</span>
                        <span>{{ config('sambal.brand') }} &bull; {{ config('sambal.asal') }}</span>
                    </div>
                    <h1 class="font-display text-display text-primary tracking-tight">
                        Katalog Resmi Varian Sambal
                    </h1>
                    <p class="font-body-lg text-body-lg text-on-surface-variant mt-3 leading-relaxed">
                        {{ config('sambal.deskripsi_singkat') }}
                    </p>
                </div>

                @php
                    $filters = ['semua' => 'Semua Varian'];
                    foreach ($produk as $item) {
                        $filters[$item['kategori']] = $item['nama'];
                    }
                @endphp
                <div class="max-w-full min-w-0 bg-parchment-base p-1.5 rounded-full shadow-sm">
                    <div role="tablist" aria-label="Filter Kategori"
                        class="flex items-center gap-2 overflow-x-auto scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden px-1.5 rounded-full">
                        @foreach ($filters as $key => $label)
                            <button type="button" data-filter="{{ $key }}"
                                class="filter-btn shrink-0 whitespace-nowrap px-5 py-2.5 rounded-full font-label-lg text-label-lg transition-all {{ $loop->first
                                    ? 'bg-primary text-on-primary shadow-sm'
                                    : 'text-on-surface-variant hover:text-primary hover:bg-surface-container' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Catatan Alami Minyak --}}
            <div class="mt-6 p-4 rounded-xl bg-parchment-container border border-pastry-gold/40 flex items-start sm:items-center gap-3 text-body-sm text-on-surface-variant">
                <span class="material-symbols-outlined text-pastry-gold text-[22px] shrink-0">info</span>
                <p class="leading-relaxed">
                    <strong class="text-primary">Catatan Penting:</strong> {{ config('sambal.catatan_minyak') }} Dibuat dari bahan segar alami tanpa bahan pengawet kimia.
                </p>
            </div>
        </div>
    </section>

    {{-- Grid produk --}}
    <section class="w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop py-space-xl">
        <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-desktop">
            @foreach ($produk as $p)
                @php
                    $isBestSeller = !empty($p['best_seller']);
                    $pesanWa = 'Halo Mamah Nada, saya mau pesan ' . $p['nama'] . '.';
                    $waLink = 'https://wa.me/' . config('sambal.kontak.wa_link') . '?text=' . rawurlencode($pesanWa);
                    $shopeeUrl = config('sambal.kontak.shopee_url');
                @endphp

                <article data-category="{{ $p['kategori'] }}"
                    class="product-card group flex flex-col rounded-2xl overflow-hidden transition-all duration-300 relative bg-parchment-surface border border-outline-variant/50 hover:shadow-xl hover:-translate-y-1">

                    {{-- Wadah Gambar Placeholder Produk --}}
                    <div class="relative aspect-square w-full overflow-hidden p-6 flex items-center justify-center bg-parchment-container">
                        <img src="{{ asset($p['gambar'] ?: 'images/products/placeholder-default.svg') }}"
                             alt="{{ $p['nama'] }}"
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500 drop-shadow-md">

                        {{-- Badge Produk (Best Seller / Khas) --}}
                        <div class="absolute top-3 left-3 px-3.5 py-1 rounded-full font-label-sm text-label-sm uppercase tracking-wider font-bold shadow-sm {{ $p['badge_class'] }}">
                            @if ($isBestSeller)
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[14px]">star</span>
                                    <span>{{ $p['badge'] }}</span>
                                </span>
                            @else
                                {{ $p['badge'] }}
                            @endif
                        </div>

                        {{-- Berat Bersih --}}
                        <div class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-parchment-base/95 text-primary font-label-sm text-label-sm flex items-center gap-1 shadow-sm font-semibold">
                            <span class="material-symbols-outlined text-[14px]">scale</span>
                            <span>{{ $p['berat'] }}</span>
                        </div>
                    </div>

                    {{-- Info Produk --}}
                    <div class="p-5 flex flex-col flex-1 justify-between gap-5">
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary font-bold">
                                    {{ $p['berat'] }}
                                </span>
                                @if (!empty($p['rasa']))
                                    <span class="font-label-sm text-label-sm text-on-surface-variant bg-parchment-base px-2 py-0.5 rounded border border-outline-variant/30">
                                        {{ $p['rasa'] }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="font-headline-md text-headline-md text-primary leading-snug">
                                {{ $p['nama'] }}
                            </h2>

                            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                                {{ $p['deskripsi'] }}
                            </p>

                            {{-- Daya Tahan & Saran Penyajian --}}
                            <div class="mt-2 pt-3 border-t border-outline-variant/40 flex flex-col gap-1.5 text-xs text-on-surface-variant bg-parchment-base/60 p-3 rounded-lg">
                                <div class="flex items-start gap-1.5">
                                    <span class="material-symbols-outlined text-[16px] text-pastry-gold shrink-0 mt-0.5">timer</span>
                                    <span><strong>Daya tahan:</strong> {{ $p['daya_tahan_segel'] }}. Setelah dibuka, simpan di kulkas.</span>
                                </div>
                                @if (!empty($p['saran_penyajian']))
                                    <div class="flex items-start gap-1.5">
                                        <span class="material-symbols-outlined text-[16px] text-halal-emerald shrink-0 mt-0.5">restaurant</span>
                                        <span><strong>Saran saji:</strong> {{ $p['saran_penyajian'] }}.</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Harga & Tombol Aksi Pemesanan --}}
                        <div class="pt-3 border-t border-outline-variant/30 flex flex-col gap-3">
                            <div class="flex items-baseline justify-between">
                                <span class="font-label-md text-label-md text-on-surface-variant">Harga Satuan:</span>
                                <span class="font-headline-sm text-headline-sm font-bold text-primary">
                                    {{ $p['harga_formatted'] }}
                                </span>
                            </div>

                            {{-- Tombol Aksi: Pesan via WhatsApp & Beli di Shopee --}}
                            <div class="flex flex-col sm:flex-row items-center gap-2 pt-1">
                                <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                    class="w-full flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-halal-emerald text-on-primary font-label-lg text-label-lg shadow-sm hover:bg-halal-emerald/90 active:scale-95 transition-all text-center">
                                    <span class="material-symbols-outlined text-[18px]">chat</span>
                                    <span>Pesan via WhatsApp</span>
                                </a>

                                <a href="{{ !empty($item['shopee_url']) ? $item['shopee_url'] : $shopeeUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#EE4D2D] text-white font-label-lg text-label-lg shadow-sm hover:bg-[#d73211] active:scale-95 transition-all text-center"
                                    title="Beli di Marketplace Shopee">
                                    <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                                    <span>Shopee</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Strip Daya Simpan, Stok Rumah, Umroh & Pengiriman Nusantara --}}
    <section class="w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop pb-space-xl">
        <div class="bg-parchment-container rounded-2xl p-6 md:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 border border-pastry-gold/30">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]">inventory_2</span>
                </div>
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Daya Tahan 1-2 Bulan &amp; Tanpa Pengawet Kimia</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1 leading-relaxed">
                        Tahan 1 bulan di suhu ruang dan 2 bulan di dalam kulkas (segel belum dibuka). Sangat cocok untuk stok di rumah, oleh-oleh khas Kalimantan, hingga bekal perjalanan umroh &amp; haji. Siap kirim aman ke seluruh Indonesia.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0 flex-wrap">
                <div class="px-4 py-2 rounded-lg bg-parchment-base text-halal-emerald font-label-md text-label-md flex items-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">task_alt</span>
                    <span>Halal Indonesia</span>
                </div>
                <div class="px-4 py-2 rounded-lg bg-parchment-base text-primary font-label-md text-label-md flex items-center gap-1.5 shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                    <span>P-IRT Resmi</span>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.product-card');
            const aktif = ['bg-primary', 'text-on-primary', 'shadow-sm'];
            const nonaktif = ['text-on-surface-variant', 'hover:text-primary', 'hover:bg-surface-container'];

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const filter = btn.dataset.filter;

                    buttons.forEach((b) => {
                        b.classList.remove(...aktif);
                        b.classList.add(...nonaktif);
                    });
                    btn.classList.add(...aktif);
                    btn.classList.remove(...nonaktif);

                    cards.forEach((card) => {
                        const tampil = filter === 'semua' || card.dataset.category === filter;
                        card.classList.toggle('hidden', !tampil);
                    });
                });
            });
        });
    </script>
@endpush
