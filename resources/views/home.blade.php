@extends('layouts.app')

@section('title', config('sambal.brand') . ' - &ldquo;' . config('sambal.tagline') . '&rdquo; | Oleh-Oleh &amp; Stok Sambal Khas ' . config('sambal.asal'))
@section('description', config('sambal.deskripsi_singkat'))

@section('content')
    @php
        $waUrl = 'https://wa.me/' . config('sambal.kontak.wa_link') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg'));
        $shopeeUrl = config('sambal.kontak.shopee_url');
    @endphp

    {{-- Pita Pengumuman Atas --}}
    <section class="w-full bg-primary text-white py-2.5 px-margin md:px-margin-desktop shadow-inner">
        <div class="max-w-[1240px] mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span
                    class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-pastry-gold text-spiced-clove font-bold text-[11px]">★</span>
                <span class="font-label-md text-label-md tracking-wide text-white uppercase">
                    {{ config('sambal.brand') }} &bull; &ldquo;{{ config('sambal.tagline') }}&rdquo; &bull;
                    {{ config('sambal.asal') }}
                </span>
            </div>
            <div class="hidden sm:flex items-center gap-4 font-label-sm text-label-sm text-white">
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-pastry-gold">verified</span>
                    P-IRT &amp; Halal Terverifikasi
                </span>
                <span class="text-white/50">•</span>
                <span class="flex items-center gap-1">
                    <span class="material-symbols-outlined text-[14px] text-pastry-gold">local_shipping</span>
                    Siap Kirim ke Seluruh Indonesia
                </span>
            </div>
        </div>
    </section>

    {{-- Hero Section --}}
    <section class="relative w-full bg-parchment-base overflow-hidden py-12 md:py-20 px-margin md:px-margin-desktop">
        <div class="max-w-[1240px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                <div class="lg:col-span-7 flex flex-col gap-6 z-10">
                    <div
                        class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-parchment-surface text-secondary shadow-sm">
                        <span class="material-symbols-outlined text-pastry-gold text-[18px]">verified</span>
                        <span class="font-label-sm text-label-sm tracking-wider uppercase font-bold">
                            &ldquo;{{ config('sambal.tagline') }}&rdquo; &bull; {{ config('sambal.asal') }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-2">
                        <h1 class="font-display text-display text-primary leading-tight">
                            Sambal Kemasan Segar Tanpa Pengawet Kimia
                        </h1>
                        <p class="font-headline-sm text-headline-sm text-secondary italic font-normal">
                            Nikmat untuk Stok di Rumah, Oleh-Oleh, &amp; Bekal Perjalanan
                        </p>
                    </div>

                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-xl leading-relaxed">
                        {{ config('sambal.deskripsi_singkat') }}
                    </p>

                    @php
                        $keunggulan = [
                            ['icon' => 'eco', 'warna' => 'text-halal-emerald', 'judul' => 'Bahan Segar', 'sub' => 'Tanpa Pengawet Kimia'],
                            ['icon' => 'timer', 'warna' => 'text-pastry-gold', 'judul' => 'Tahan 1-2 Bulan', 'sub' => '1 Bln Ruang / 2 Bln Kulkas'],
                            ['icon' => 'flight_takeoff', 'warna' => 'text-secondary', 'judul' => 'Bekal & Oleh-Oleh', 'sub' => 'Umroh, Haji & Perjalanan'],
                        ];
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 max-w-lg">
                        @foreach ($keunggulan as $k)
                            <div
                                class="flex items-center sm:flex-col sm:items-start gap-2 p-3 rounded-lg bg-parchment-surface shadow-sm">
                                <span class="material-symbols-outlined {{ $k['warna'] }} text-[24px]">{{ $k['icon'] }}</span>
                                <div>
                                    <div class="font-title-md text-title-md text-primary font-bold leading-tight">
                                        {{ $k['judul'] }}
                                    </div>
                                    <div class="font-body-sm text-body-sm text-on-surface-variant">{{ $k['sub'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Tombol Aksi Hero: Katalog, WhatsApp, Shopee --}}
                    <div class="flex flex-wrap items-center gap-3 pt-3">
                        <a href="{{ route('katalog') }}"
                            class="px-6 py-3.5 rounded-full bg-primary text-on-primary font-label-lg text-label-lg shadow-md hover:bg-primary-container transition-all flex items-center gap-2">
                            <span>Lihat Katalog</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </a>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                            class="px-5 py-3.5 rounded-full bg-halal-emerald text-on-primary font-label-lg text-label-lg hover:bg-halal-emerald/90 transition-all shadow-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">chat</span>
                            <span>Pesan via WhatsApp</span>
                        </a>
                        <a href="{{ $shopeeUrl }}" target="_blank" rel="noopener noreferrer"
                            class="px-5 py-3.5 rounded-full bg-[#EE4D2D] text-white font-label-lg text-label-lg hover:bg-[#d73211] transition-all shadow-sm flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                            <span>Beli di Shopee</span>
                        </a>
                    </div>
                </div>

                {{-- Kartu Produk Unggulan --}}
                <div class="lg:col-span-5 relative flex justify-center">
                    @if ($produk)
                        @php
                            $pesanWaProduk = 'Halo Mamah Nada, saya mau pesan ' . $produk['nama'] . '.';
                            $linkWaProduk = 'https://wa.me/' . config('sambal.kontak.wa_link') . '?text=' . rawurlencode($pesanWaProduk);
                        @endphp
                        <div
                            class="relative w-full max-w-[420px] p-4 bg-parchment-surface rounded-2xl shadow-xl border border-outline-variant/40">
                            @if (!empty($produk['best_seller']))
                                <div
                                    class="absolute -top-3 -right-3 z-20 bg-primary text-on-primary px-4 py-1.5 rounded-full shadow-md flex items-center gap-1.5 font-bold">
                                    <span class="material-symbols-outlined text-pastry-gold text-[16px]">stars</span>
                                    <span class="font-label-sm text-label-sm uppercase tracking-wider">Best Seller</span>
                                </div>
                            @endif

                            <div
                                class="relative w-full aspect-square rounded-xl overflow-hidden bg-parchment-base shadow-inner flex items-center justify-center p-4">
                                <img src="{{ asset($produk['gambar'] ?: 'images/products/placeholder-default.svg') }}"
                                    alt="{{ $produk['nama'] }}"
                                    class="w-full h-full object-contain hover:scale-105 transition-transform duration-500">
                            </div>

                            <div class="pt-4 pb-2 px-2 flex flex-col gap-3">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span
                                            class="font-label-sm text-label-sm text-secondary uppercase tracking-widest font-bold">
                                            {{ $produk['berat'] }}
                                        </span>
                                        <h3 class="font-title-lg text-title-lg text-primary font-bold">
                                            {{ $produk['nama'] }}
                                        </h3>
                                    </div>
                                    <div class="text-right">
                                        <span class="font-label-sm text-label-sm text-on-surface-variant block">Harga:</span>
                                        <p class="font-headline-sm text-headline-sm text-primary font-bold">
                                            {{ $produk['harga_formatted'] }}
                                        </p>
                                    </div>
                                </div>

                                <p class="text-body-sm text-on-surface-variant leading-relaxed">
                                    {{ $produk['deskripsi'] }}
                                </p>

                                <div class="flex items-center gap-2 pt-2 border-t border-outline-variant/30">
                                    <a href="{{ $linkWaProduk }}" target="_blank" rel="noopener noreferrer"
                                        class="flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-halal-emerald text-on-primary font-label-md text-label-md shadow-sm hover:bg-halal-emerald/90 transition-all text-center">
                                        <span class="material-symbols-outlined text-[18px]">chat</span>
                                        <span>Pesan WhatsApp</span>
                                    </a>
                                    <a href="{{ !empty($produk['shopee_url']) ? $produk['shopee_url'] : $shopeeUrl }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full bg-[#EE4D2D] text-white font-label-md text-label-md shadow-sm hover:bg-[#d73211] transition-all text-center">
                                        <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                                        <span>Shopee</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>

    {{-- Jaminan & Kualitas Sambal Mamah Nada --}}
    <section id="koleksi-istimewa" class="w-full bg-surface-container-low py-16 px-margin md:px-margin-desktop">
        <div class="max-w-[1240px] mx-auto flex flex-col gap-12">
            @php
                $jaminan = [
                    ['icon' => 'local_shipping', 'bg' => 'bg-primary/10', 'warna' => 'text-primary', 'judul' => 'Siap Kirim ke Seluruh Indonesia', 'teks' => 'Kemasan botol tersegel rapat dan dipaketkan dengan rapi, aman sampai tujuan.'],
                    ['icon' => 'verified_user', 'bg' => 'bg-pastry-gold/20', 'warna' => 'text-secondary', 'judul' => 'Daya Tahan 1-2 Bulan Alami', 'teks' => 'Tahan 1 bulan di suhu ruang dan 2 bulan di kulkas. Minyak berfungsi sebagai pengawet alami tanpa kimia.'],
                    ['icon' => 'task_alt', 'bg' => 'bg-halal-emerald/15', 'warna' => 'text-halal-emerald', 'judul' => 'P-IRT & Halal Terverifikasi', 'teks' => 'Diproduksi secara higienis dari dapur resmi Balikpapan dengan izin edar P-IRT.'],
                ];
            @endphp
            <div
                class="w-full p-6 bg-parchment-base rounded-2xl shadow-sm flex flex-col md:flex-row items-center justify-around gap-6 text-center md:text-left">
                @foreach ($jaminan as $j)
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full {{ $j['bg'] }} flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined {{ $j['warna'] }} text-[26px]">{{ $j['icon'] }}</span>
                        </div>
                        <div>
                            <h4 class="font-title-md text-title-md text-primary font-bold">{{ $j['judul'] }}</h4>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $j['teks'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection