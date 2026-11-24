@php
    $quickLinks = [
        ['label' => 'Beranda Utama', 'route' => 'home'],
        ['label' => 'Katalog Varian Rasa', 'route' => 'katalog'],
        ['label' => 'Lokasi Toko', 'route' => 'lokasi'],
        ['label' => 'Kontak & Pemesanan', 'route' => 'kontak'],
    ];
    $waFooter = 'https://wa.me/' . config('sambal.kontak.wa_link', '6285555516689') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg', 'Halo Mamah Nada, saya mau pesan Sambal.'));
    $shopeeUrl = config('sambal.kontak.shopee_url');
    $sosmed = config('sambal.sosmed');
@endphp

<footer class="w-full bg-primary text-white shadow-[0_-4px_24px_rgba(35,24,21,0.12)] relative overflow-hidden">
    <div class="h-[3px] w-full bg-gradient-to-r from-pastry-gold via-secondary-container to-pastry-gold opacity-80">
    </div>

    <div class="w-full max-w-[1240px] mx-auto px-margin md:px-margin-desktop pt-space-xl pb-space-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-desktop mb-space-xl">

            {{-- Brand --}}
            <div class="lg:col-span-4 flex flex-col gap-space-sm">
                <div class="flex items-center gap-space-sm">
                    <div
                        class="w-10 h-10 rounded-full bg-white flex items-center justify-center ring-2 ring-pastry-gold">
                        <span class="material-symbols-outlined text-primary text-[20px]">set_meal</span>
                    </div>
                    <div>
                        <span class="font-headline-md text-headline-md text-white tracking-tight leading-none block">{{ config('sambal.brand') }}</span>
                        <span class="font-label-sm text-label-sm text-secondary-fixed italic">&ldquo;{{ config('sambal.tagline') }}&rdquo; &bull; {{ config('sambal.asal') }}</span>
                    </div>
                </div>
                <p class="font-body-md text-body-md text-white/90 leading-relaxed">
                    {{ config('sambal.deskripsi_singkat') }}
                </p>
                <div class="p-3 rounded-lg bg-spiced-clove/40 border border-pastry-gold/30 text-body-sm text-white/90">
                    <span class="font-bold text-pastry-gold block mb-0.5">Catatan Alami:</span>
                    <p class="text-xs leading-relaxed text-white/80">{{ config('sambal.catatan_minyak') }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-space-sm pt-space-xs">
                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-spiced-clove/40 border border-pastry-gold/40">
                        <span class="material-symbols-outlined text-pastry-gold text-[16px]">verified</span>
                        <span class="font-label-sm text-label-sm text-white">P-IRT No. {{ config('sambal.pirt') }}</span>
                    </div>
                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-halal-emerald/50 border border-halal-emerald">
                        <span class="material-symbols-outlined text-white text-[16px]">task_alt</span>
                        <span class="font-label-sm text-label-sm text-white">Halal Indonesia Terverifikasi</span>
                    </div>
                </div>
            </div>

            {{-- Toko Offline --}}
            <div class="lg:col-span-3 flex flex-col gap-space-sm">
                <h4 class="font-title-lg text-title-lg text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-pastry-gold text-[20px]">store</span>{{ config('sambal.toko.nama') }}
                </h4>
                <p class="font-body-md text-body-md text-white/90 leading-relaxed">{{ config('sambal.toko.alamat') }}</p>
                <div class="pt-space-xs flex flex-col gap-1.5">
                    <span class="font-label-md text-label-md text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-pastry-gold text-[16px]">schedule</span>Jam Operasional:
                    </span>
                    <span class="font-body-sm text-body-sm text-white/90 pl-6">{{ config('sambal.toko.jam_operasional') }}</span>
                    <a href="{{ config('sambal.toko.maps_url') }}" target="_blank" rel="noopener noreferrer"
                        class="mt-1 inline-flex items-center gap-1 pl-6 font-label-sm text-label-sm text-pastry-gold hover:underline">
                        <span>Buka di Google Maps</span>
                        <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                    </a>
                </div>
            </div>

            {{-- Tautan cepat --}}
            <div class="lg:col-span-2 flex flex-col gap-space-sm">
                <h4 class="font-title-lg text-title-lg text-white">Tautan Cepat</h4>
                <ul class="flex flex-col gap-2 font-body-md text-body-md text-white/90">
                    @foreach ($quickLinks as $link)
                        <li class="flex items-center gap-2 hover:text-pastry-gold transition-colors">
                            <span class="material-symbols-outlined text-[14px] text-pastry-gold">chevron_right</span>
                            <a href="{{ Route::has($link['route']) ? route($link['route']) : '#' }}">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Pemesanan & Media Sosial --}}
            <div class="lg:col-span-3 flex flex-col gap-space-sm">
                <h4 class="font-title-lg text-title-lg text-white">Pemesanan Online</h4>
                <p class="font-body-sm text-body-sm text-white/90">Pesan langsung ke WhatsApp resmi atau belanja melalui marketplace Shopee.</p>
                
                <div class="flex flex-col gap-2 pt-1">
                    {{-- Tombol WhatsApp --}}
                    <a href="{{ $waFooter }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-xl bg-pastry-gold text-spiced-clove font-label-lg text-label-lg hover:bg-secondary-container transition-all shadow-md">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        <span>WhatsApp: {{ config('sambal.kontak.wa_tampil') }}</span>
                    </a>

                    {{-- Tombol Shopee --}}
                    <a href="{{ $shopeeUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-space-xs px-4 py-2.5 rounded-xl bg-[#EE4D2D] text-white font-label-lg text-label-lg hover:bg-[#d73211] transition-all shadow-md">
                        <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                        <span>Beli di Shopee</span>
                    </a>
                </div>

                {{-- Media Sosial --}}
                <div class="pt-space-xs flex flex-col gap-2">
                    <span class="font-label-sm text-label-sm text-white/90">Media Sosial Resmi:</span>
                    <div class="flex flex-col gap-1 text-xs text-white/85">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-pastry-gold font-bold">IG:</span>
                            @foreach ($sosmed['instagram'] as $ig)
                                <a href="{{ $ig['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-pastry-gold underline">{{ $ig['handle'] }}</a>@if(!$loop->last), @endif
                            @endforeach
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-pastry-gold font-bold">TikTok:</span>
                            @foreach ($sosmed['tiktok'] as $tt)
                                <a href="{{ $tt['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-pastry-gold underline">{{ $tt['handle'] }}</a>@if(!$loop->last), @endif
                            @endforeach
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="text-pastry-gold font-bold">YouTube:</span>
                            @foreach ($sosmed['youtube'] as $yt)
                                <a href="{{ $yt['url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-pastry-gold underline">{{ $yt['handle'] }}</a>@if(!$loop->last), @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-[1px] w-full bg-white/20"></div>

        <div
            class="pt-space-md flex flex-col md:flex-row items-center justify-between gap-space-sm font-body-sm text-body-sm text-white/80">
            <p>&copy; {{ date('Y') }} {{ config('sambal.brand') }} &bull; &ldquo;{{ config('sambal.tagline') }}&rdquo; &bull; {{ config('sambal.asal') }}. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex items-center gap-space-md font-label-sm text-label-sm">
                <span>Siap Kirim ke Seluruh Indonesia</span>
                <span>&bull;</span>
                <span>Tanpa Pengawet Kimia</span>
            </div>
        </div>
    </div>
</footer>