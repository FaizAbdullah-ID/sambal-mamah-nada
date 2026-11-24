@php
    $waUrl = 'https://wa.me/' . config('sambal.kontak.wa_link', '6285555516689') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg', 'Halo Mamah Nada, saya mau pesan Sambal.'));
@endphp

<aside class="fixed bottom-6 right-6 z-40">
    <a href="{{ $waUrl }}"
       target="_blank" rel="noopener noreferrer"
       aria-label="Order langsung via WhatsApp"
       class="flex items-center gap-2.5 px-4 py-3 rounded-full bg-halal-emerald text-on-primary shadow-xl hover:scale-105 active:scale-95 transition-all">
        <span class="material-symbols-outlined text-[24px]">chat</span>
        <span class="font-label-lg text-label-lg hidden sm:inline">Pesan via WhatsApp</span>
    </a>
</aside>
