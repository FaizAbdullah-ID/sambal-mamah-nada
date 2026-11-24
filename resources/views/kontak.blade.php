@extends('layouts.app')

@section('title', 'Kontak & Pemesanan - ' . config('sambal.brand') . ' | ' . config('sambal.tagline'))
@section('description', 'Hubungi ' . config('sambal.brand') . ' via WhatsApp ' . config('sambal.kontak.wa_tampil') . ' atau pesan langsung melalui Shopee. Siap kirim ke seluruh Indonesia.')

@section('content')
    @php
        $waUrl = 'https://wa.me/' . config('sambal.kontak.wa_link') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg'));
        $shopeeUrl = config('sambal.kontak.shopee_url');
        $toko = config('sambal.toko');
        $sosmed = config('sambal.sosmed');
    @endphp

    {{-- Header Banner Halaman Kontak --}}
    <section class="w-full bg-parchment-surface relative overflow-hidden py-10 md:py-14 border-b border-primary/10">
        <div class="max-w-[1240px] mx-auto px-margin md:px-margin-desktop">
            <div class="max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 text-primary font-label-md text-label-md uppercase tracking-widest mb-3">
                    <span class="material-symbols-outlined text-[16px]">support_agent</span>
                    <span>Layanan Pelanggan &bull; {{ config('sambal.asal') }}</span>
                </div>
                <h1 class="font-display text-display text-primary tracking-tight">
                    Kontak &amp; Pemesanan Resmi
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant mt-3">
                    Pesan aneka varian sambal rumahan istimewa dengan mudah melalui WhatsApp atau Shopee. Kami siap melayani pesanan stok rumah, oleh-oleh, hingga bekal perjalanan ke seluruh Indonesia.
                </p>
            </div>
        </div>
    </section>

    {{-- Konten Utama Kontak --}}
    <section class="w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            {{-- Kartu WhatsApp --}}
            <div class="bg-parchment-surface rounded-2xl p-6 shadow-sm border border-outline-variant/40 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="w-12 h-12 rounded-full bg-halal-emerald/10 text-halal-emerald flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-[28px]">chat</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest font-bold">Fast Response</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary mt-1">WhatsApp Toko / Admin</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                        Konsultasi produk, tanya stok varian, hingga pemesanan langsung untuk kebutuhan satuan maupun partai besar.
                    </p>
                    <div class="mt-4 p-3 rounded-xl bg-parchment-base border border-outline-variant/30 flex items-center gap-2">
                        <span class="material-symbols-outlined text-halal-emerald text-[20px]">phone_iphone</span>
                        <span class="font-title-md text-title-md text-primary font-bold">{{ config('sambal.kontak.wa_tampil') }}</span>
                    </div>
                </div>

                <div class="pt-6">
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-full bg-halal-emerald text-on-primary font-label-lg text-label-lg shadow-md hover:bg-halal-emerald/90 active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        <span>Chat via WhatsApp</span>
                    </a>
                </div>
            </div>

            {{-- Kartu Shopee --}}
            <div class="bg-parchment-surface rounded-2xl p-6 shadow-sm border border-outline-variant/40 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="w-12 h-12 rounded-full bg-[#EE4D2D]/10 text-[#EE4D2D] flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-[28px]">shopping_bag</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest font-bold">Marketplace Resmi</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary mt-1">Shopee Official Store</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 leading-relaxed">
                        Pesan mudah dengan beragam pilihan ekspedisi, promo gratis ongkir, serta metode pembayaran aman di Shopee.
                    </p>
                    <div class="mt-4 p-3 rounded-xl bg-parchment-base border border-outline-variant/30 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#EE4D2D] text-[20px]">storefront</span>
                        <span class="font-title-md text-title-md text-[#EE4D2D] font-bold">Toko Shopee Mamah Nada</span>
                    </div>
                </div>

                <div class="pt-6">
                    <a href="{{ $shopeeUrl }}" target="_blank" rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-full bg-[#EE4D2D] text-white font-label-lg text-label-lg shadow-md hover:bg-[#d73211] active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-[20px]">open_in_new</span>
                        <span>Beli di Shopee</span>
                    </a>
                </div>
            </div>

            {{-- Kartu Toko Fisik --}}
            <div class="bg-parchment-surface rounded-2xl p-6 shadow-sm border border-outline-variant/40 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-4">
                        <span class="material-symbols-outlined text-[28px]">store</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest font-bold">Gerai Offline</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary mt-1">{{ $toko['nama'] }}</h2>
                    <p class="font-body-sm text-body-sm text-on-surface font-medium mt-2">
                        {{ $toko['alamat'] }}
                    </p>
                    <div class="mt-3 flex items-center gap-2 text-secondary font-label-sm text-label-sm">
                        <span class="material-symbols-outlined text-[16px] text-pastry-gold">schedule</span>
                        <span>{{ $toko['jam_operasional'] }}</span>
                    </div>
                </div>

                <div class="pt-6 flex flex-col gap-2">
                    <a href="{{ route('lokasi') }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary-container active:scale-95 transition-all">
                        <span class="material-symbols-outlined text-[18px]">pin_drop</span>
                        <span>Lihat Lokasi &amp; Peta</span>
                    </a>
                    <a href="{{ $toko['maps_url'] }}" target="_blank" rel="noopener noreferrer"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-parchment-base text-primary border border-outline-variant/60 font-label-sm text-label-sm hover:bg-parchment-container transition-all">
                        <span class="material-symbols-outlined text-[16px]">near_me</span>
                        <span>Buka di Google Maps</span>
                    </a>
                </div>
            </div>

        </div>

        {{-- Kartu Media Sosial Resmi --}}
        <div class="mt-10 p-6 md:p-8 bg-parchment-surface rounded-2xl border border-outline-variant/40 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-outline-variant/30">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Media Sosial Resmi</h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                        Ikuti kami untuk melihat resep masakan, tips penyajian, serta info promo terbaru setiap hari.
                    </p>
                </div>
                <span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest font-bold">
                    {{ config('sambal.brand') }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Instagram --}}
                <div class="p-4 rounded-xl bg-parchment-base border border-outline-variant/30 flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-primary font-bold text-label-md">
                        <span class="material-symbols-outlined text-[20px] text-pastry-gold">photo_camera</span>
                        <span>Instagram</span>
                    </div>
                    <div class="flex flex-col gap-1.5 pt-1">
                        @foreach ($sosmed['instagram'] as $ig)
                            <a href="{{ $ig['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-between text-body-sm font-semibold text-primary hover:text-pastry-gold transition-colors">
                                <span>{{ $ig['handle'] }}</span>
                                <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- TikTok --}}
                <div class="p-4 rounded-xl bg-parchment-base border border-outline-variant/30 flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-primary font-bold text-label-md">
                        <span class="material-symbols-outlined text-[20px] text-pastry-gold">play_circle</span>
                        <span>TikTok</span>
                    </div>
                    <div class="flex flex-col gap-1.5 pt-1">
                        @foreach ($sosmed['tiktok'] as $tt)
                            <a href="{{ $tt['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-between text-body-sm font-semibold text-primary hover:text-pastry-gold transition-colors">
                                <span>{{ $tt['handle'] }}</span>
                                <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                {{-- YouTube --}}
                <div class="p-4 rounded-xl bg-parchment-base border border-outline-variant/30 flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-primary font-bold text-label-md">
                        <span class="material-symbols-outlined text-[20px] text-pastry-gold">smart_display</span>
                        <span>YouTube</span>
                    </div>
                    <div class="flex flex-col gap-1.5 pt-1">
                        @foreach ($sosmed['youtube'] as $yt)
                            <a href="{{ $yt['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center justify-between text-body-sm font-semibold text-primary hover:text-pastry-gold transition-colors">
                                <span>{{ $yt['handle'] }}</span>
                                <span class="material-symbols-outlined text-[14px]">arrow_outward</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Catatan Penting Minyak Alami --}}
        <div class="mt-8 p-4 md:p-5 rounded-xl bg-parchment-container border border-pastry-gold/40 flex items-start gap-3.5">
            <span class="material-symbols-outlined text-pastry-gold text-[24px] shrink-0 mt-0.5">info</span>
            <div class="flex flex-col gap-0.5 text-body-sm">
                <span class="font-bold text-primary">Informasi Kualitas &amp; Penyimpanan:</span>
                <p class="text-on-surface-variant leading-relaxed">
                    {{ config('sambal.catatan_minyak') }} Sambal dibuat tanpa bahan pengawet kimia sintetis. Setelah kemasan dibuka, harap segera simpan di dalam kulkas agar kualitas rasa tetap prima.
                </p>
            </div>
        </div>
    </section>
@endsection
