@extends('layouts.app')

@section('title', 'Lokasi Toko ' . config('sambal.brand') . ' - ' . config('sambal.asal'))
@section('description', 'Kunjungi gerai ' . config('sambal.toko.nama') . ' di ' . config('sambal.toko.alamat') . '. Buka ' . config('sambal.toko.jam_operasional') . '.')

@section('content')
    @php
        $toko = config('sambal.toko');
        $mapsUrl = $toko['maps_url'];
        $mapsEmbed = $toko['maps_embed'];
        $waRute = 'https://wa.me/' . config('sambal.kontak.wa_link') . '?text=' . rawurlencode('Halo Mamah Nada, saya ingin tanya rute menuju toko.');
    @endphp

    <div class="w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop py-8 md:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-desktop items-start">

            {{-- Kiri: info toko --}}
            <div class="lg:col-span-5 flex flex-col gap-4">

                <div
                    class="relative bg-primary text-parchment-base rounded-2xl py-3 px-6 shadow-md border-2 border-pastry-gold flex items-center justify-center">
                    <div class="absolute left-3 w-2 h-2 rounded-full bg-pastry-gold"></div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-pastry-gold text-[22px]">storefront</span>
                        <h1 class="font-headline-sm text-headline-sm text-parchment-base tracking-wide">
                            {{ $toko['nama'] }}
                        </h1>
                    </div>
                    <div class="absolute right-3 w-2 h-2 rounded-full bg-pastry-gold"></div>
                </div>

                <div class="bg-parchment-surface border-2 border-pastry-gold rounded-xl p-4 shadow-sm mt-1">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-8 h-8 rounded-full bg-primary text-parchment-base flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">pin_drop</span>
                        </div>
                        <span class="font-title-md text-title-md text-primary font-bold">
                            {{ $toko['nama'] }}
                        </span>
                    </div>

                    <div
                        class="mt-3 pt-3 border-t border-pastry-gold/40 flex flex-col gap-2 font-body-sm text-body-sm text-on-surface-variant">
                        <p class="text-on-surface font-medium leading-relaxed">{{ $toko['alamat'] }}</p>

                        <div class="flex items-center gap-1.5 text-secondary">
                            <span class="material-symbols-outlined text-[16px]">schedule</span>
                            <span>{{ $toko['jam_operasional'] }}</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-halal-emerald">
                            <span class="material-symbols-outlined text-[16px]">call</span>
                            <span>WhatsApp: {{ config('sambal.kontak.wa_tampil') }}</span>
                        </div>

                        <div class="flex items-center gap-2 mt-2 pt-1">
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-primary text-on-primary font-label-sm text-label-sm hover:bg-primary-container transition-all">
                                <span class="material-symbols-outlined text-[16px]">near_me</span>
                                <span>Buka di Google Maps</span>
                            </a>
                            <button type="button" id="salin-alamat"
                                class="inline-flex items-center gap-1 px-3 py-2 rounded-lg bg-parchment-base text-primary border border-pastry-gold/60 font-label-sm text-label-sm hover:bg-parchment-container transition-all">
                                Salin Alamat
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Catatan kualitas minyak alami --}}
                <div class="p-3.5 rounded-xl bg-parchment-container border border-pastry-gold/40 flex items-start gap-2.5 text-body-sm text-on-surface-variant">
                    <span class="material-symbols-outlined text-pastry-gold text-[20px] shrink-0 mt-0.5">verified</span>
                    <div>
                        <span class="font-bold text-primary block">Informasi Kualitas:</span>
                        <p class="text-xs leading-relaxed">{{ config('sambal.catatan_minyak') }} Sambal tahan 1 bulan di suhu ruang dan 2 bulan di kulkas (segel belum dibuka).</p>
                    </div>
                </div>
            </div>

            {{-- Kanan: peta embed Google Maps --}}
            <div class="lg:col-span-7 flex flex-col gap-3">
                <div class="p-3 bg-parchment-surface rounded-2xl border-4 border-pastry-gold/50 shadow-md relative">
                    <div
                        class="relative w-full h-[520px] rounded-xl overflow-hidden border border-outline-variant bg-[#e5e3df]">

                        @if ($mapsEmbed)
                            <iframe src="{{ $mapsEmbed }}" title="Peta Lokasi {{ $toko['nama'] }}"
                                class="w-full h-full border-0" loading="lazy" allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-on-surface-variant">
                                <span class="material-symbols-outlined text-[56px] text-pastry-gold">map</span>
                                <span class="font-title-md text-title-md text-primary font-bold">Peta Lokasi</span>
                                <span class="font-body-sm text-body-sm">{{ $toko['alamat'] }}</span>
                            </div>
                        @endif

                        <div
                            class="absolute top-4 left-4 z-10 bg-parchment-base/95 backdrop-blur-md rounded-xl p-3 shadow-md border border-pastry-gold/60 max-w-xs flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[20px]">store</span>
                                <span
                                    class="font-title-md text-title-md text-primary font-bold">{{ $toko['nama'] }}</span>
                            </div>
                            <span
                                class="font-body-sm text-body-sm text-on-surface-variant">{{ $toko['alamat_singkat'] }}</span>
                            <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                                class="mt-1 inline-flex items-center gap-1 text-primary font-label-sm text-label-sm font-bold hover:text-pastry-gold transition-colors">
                                <span>Buka di Google Maps Penuh</span>
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                            </a>
                        </div>

                        <div class="absolute bottom-4 right-4 z-10 flex items-center gap-2">
                            <a href="{{ $waRute }}" target="_blank" rel="noopener noreferrer"
                                class="flex items-center gap-2 px-4 py-2.5 rounded-full bg-halal-emerald text-parchment-base font-label-md text-label-md shadow-md hover:bg-halal-emerald/90 transition-all">
                                <span class="material-symbols-outlined text-[18px]">chat</span>
                                <span>Tanya Arah via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between px-2 text-body-sm font-body-sm text-on-surface-variant">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined text-pastry-gold text-[16px]">info</span>
                        Hubungi WhatsApp resmi: {{ config('sambal.kontak.wa_tampil') }}
                    </span>
                    <span class="font-label-sm text-label-sm text-secondary font-bold uppercase">{{ config('sambal.asal') }}</span>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('salin-alamat');
            if (!btn) return;

            btn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(@json(config('sambal.toko.alamat')));
                    btn.innerText = 'Tersalin!';
                } catch (e) {
                    btn.innerText = 'Gagal menyalin';
                }
                setTimeout(() => btn.innerText = 'Salin Alamat', 2000);
            });
        });
    </script>
@endpush
