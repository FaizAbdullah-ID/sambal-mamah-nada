@php
    $waUrl = 'https://wa.me/' . config('sambal.kontak.wa_link', '6285555516689') . '?text=' . rawurlencode(config('sambal.kontak.wa_default_msg', 'Halo Mamah Nada, saya mau pesan Sambal.'));
@endphp

<aside class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3" id="chat-widget-root">

    {{-- Popup Chat Box --}}
    <div id="chat-widget-box"
        class="hidden w-[330px] sm:w-[370px] rounded-2xl bg-white shadow-[0_16px_48px_rgba(35,24,21,0.22)] border border-parchment-container overflow-hidden flex flex-col">

        {{-- Header Popup --}}
        <div class="bg-primary text-white px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-mamahnada.jpg') }}" alt="Logo {{ config('sambal.brand') }}"
                    class="w-9 h-9 rounded-full object-cover bg-white ring-2 ring-pastry-gold/70">
                <div>
                    <div class="font-headline-sm text-sm font-bold leading-tight">{{ config('sambal.brand') }}</div>
                    <div class="text-[11px] text-white/80">Chatbot FAQ &amp; Chat Admin</div>
                </div>
            </div>
            <button type="button" onclick="toggleChatWidget()" aria-label="Tutup chat"
                class="w-8 h-8 rounded-full hover:bg-white/15 flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        {{-- Tabs: Tanya Bot vs Chat Admin --}}
        <div class="grid grid-cols-2 bg-parchment-base border-b border-parchment-container text-xs font-semibold">
            <button type="button" id="tab-btn-bot" onclick="switchChatTab('bot')"
                class="py-2.5 flex items-center justify-center gap-1.5 border-b-2 border-primary text-primary bg-white transition-colors">
                <span class="material-symbols-outlined text-[16px]">smart_toy</span>
                <span>Tanya Bot (FAQ)</span>
            </button>
            <button type="button" id="tab-btn-admin" onclick="switchChatTab('admin')"
                class="py-2.5 flex items-center justify-center gap-1.5 border-b-2 border-transparent text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[16px]">support_agent</span>
                <span>Chat Admin</span>
            </button>
        </div>

        {{-- PANEL 1: CHATBOT FAQ --}}
        <div id="tab-panel-bot" class="flex flex-col h-[360px]">
            <div id="bot-messages" class="flex-1 p-3.5 space-y-3 overflow-y-auto bg-parchment-base/40 text-xs">
                <div class="flex justify-start">
                    <div class="max-w-[85%] rounded-2xl rounded-bl-sm bg-white border border-parchment-container px-3.5 py-2.5 text-on-surface shadow-sm">
                        Halo! Saya asisten otomatis <strong>{{ config('sambal.brand') }}</strong>. Silakan pilih pertanyaan umum di bawah atau ketik pertanyaan Anda:
                    </div>
                </div>

                {{-- Tombol FAQ Cepat --}}
                <div class="flex flex-wrap gap-1.5 pt-1">
                    <button type="button" onclick="askBotFaq('tahan')"
                        class="px-2.5 py-1.5 rounded-full bg-white border border-primary/25 text-primary hover:bg-primary hover:text-white transition-colors text-[11px] font-medium">
                        Daya tahan sambal?
                    </button>
                    <button type="button" onclick="askBotFaq('minyak')"
                        class="px-2.5 py-1.5 rounded-full bg-white border border-primary/25 text-primary hover:bg-primary hover:text-white transition-colors text-[11px] font-medium">
                        Kenapa berminyak?
                    </button>
                    <button type="button" onclick="askBotFaq('varian')"
                        class="px-2.5 py-1.5 rounded-full bg-white border border-primary/25 text-primary hover:bg-primary hover:text-white transition-colors text-[11px] font-medium">
                        Varian sambal?
                    </button>
                    <button type="button" onclick="askBotFaq('pesan')"
                        class="px-2.5 py-1.5 rounded-full bg-white border border-primary/25 text-primary hover:bg-primary hover:text-white transition-colors text-[11px] font-medium">
                        Cara pesan &amp; kirim?
                    </button>
                    <button type="button" onclick="askBotFaq('lokasi')"
                        class="px-2.5 py-1.5 rounded-full bg-white border border-primary/25 text-primary hover:bg-primary hover:text-white transition-colors text-[11px] font-medium">
                        Lokasi toko?
                    </button>
                </div>
            </div>

            <form onsubmit="submitBotMessage(event)" class="p-2.5 border-t border-parchment-container bg-white flex gap-2">
                <input type="text" id="bot-input" placeholder="Ketik pertanyaan..."
                    class="flex-1 px-3 py-2 rounded-xl border border-parchment-container bg-parchment-base text-xs focus:outline-none focus:ring-2 focus:ring-primary/30">
                <button type="submit"
                    class="px-3 py-2 rounded-xl bg-primary text-white hover:bg-primary-container transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </form>
        </div>

        {{-- PANEL 2: CHAT ADMIN --}}
        <div id="tab-panel-admin" class="hidden flex-col h-[360px]">
            @auth
                <div id="admin-live-messages" class="flex-1 p-3.5 space-y-2.5 overflow-y-auto bg-parchment-base/40 text-xs">
                    <p class="text-center text-on-surface-variant py-6">Memuat percakapan...</p>
                </div>

                <form onsubmit="submitAdminChat(event)" class="p-2.5 border-t border-parchment-container bg-white flex gap-2">
                    <input type="text" id="admin-chat-input" placeholder="Tulis pesan untuk admin..."
                        class="flex-1 px-3 py-2 rounded-xl border border-parchment-container bg-parchment-base text-xs focus:outline-none focus:ring-2 focus:ring-primary/30">
                    <button type="submit" id="admin-chat-send-btn"
                        class="px-3 py-2 rounded-xl bg-primary text-white hover:bg-primary-container transition-colors flex items-center justify-center">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                    </button>
                </form>
            @else
                <div class="flex-1 p-6 flex flex-col items-center justify-center text-center bg-parchment-base/40">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-3">
                        <span class="material-symbols-outlined text-[24px]">lock_person</span>
                    </div>
                    <h4 class="font-semibold text-sm text-primary mb-1">Masuk untuk Chat Admin</h4>
                    <p class="text-xs text-on-surface-variant leading-relaxed mb-4">
                        Silakan masuk atau buat akun terlebih dahulu agar admin dapat membalas pesan Anda langsung di sini.
                    </p>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}"
                            class="px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-container transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                            class="px-4 py-2 rounded-xl border border-primary text-primary text-xs font-semibold hover:bg-primary/5 transition-colors">
                            Daftar Akun
                        </a>
                    </div>
                </div>
            @endauth
        </div>

        {{-- Footer cepat WhatsApp --}}
        <div class="px-3.5 py-2 bg-parchment-container/60 border-t border-parchment-container flex items-center justify-between text-[11px]">
            <span class="text-on-surface-variant">Butuh order cepat?</span>
            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1 font-semibold text-halal-emerald hover:underline">
                <span class="material-symbols-outlined text-[14px]">chat</span>
                <span>WhatsApp Toko</span>
            </a>
        </div>
    </div>

    {{-- Floating Trigger Buttons --}}
    <div class="flex items-center gap-2.5">
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
            aria-label="Order langsung via WhatsApp"
            class="flex items-center gap-2 px-4 py-3 rounded-full bg-halal-emerald text-white shadow-xl hover:scale-105 active:scale-95 transition-all text-xs font-semibold">
            <span class="material-symbols-outlined text-[20px]">chat</span>
            <span class="hidden sm:inline">WhatsApp</span>
        </a>
        <button type="button" onclick="toggleChatWidget()"
            aria-label="Buka Chatbot & Chat Admin"
            class="flex items-center gap-2 px-4 py-3 rounded-full bg-primary text-white shadow-xl hover:bg-primary-container hover:scale-105 active:scale-95 transition-all text-xs font-semibold ring-2 ring-pastry-gold/60">
            <span class="material-symbols-outlined text-[20px]">support_agent</span>
            <span class="hidden sm:inline">Tanya &amp; Chat</span>
        </button>
    </div>
</aside>

<script>
    const botFaqData = {
        tahan: {
            q: 'Berapa lama daya tahan sambal?',
            a: 'Dalam keadaan tersegel, sambal tahan 1 bulan di suhu ruang dan 2 bulan di kulkas. Setelah dibuka, wajib simpan di kulkas karena kami tidak memakai bahan pengawet kimia.'
        },
        minyak: {
            q: 'Kenapa sambalnya tampak berminyak?',
            a: '{{ config('sambal.catatan_minyak') }}'
        },
        varian: {
            q: 'Varian sambal apa saja yang tersedia?',
            a: 'Kami menyediakan varian Sambal Kerang Kapah, Sambal Mandai, dan Sambal Cumi Asin (kemasan 150 gr/botol). Cek lengkapnya di halaman Katalog Varian!'
        },
        pesan: {
            q: 'Bagaimana cara pesan dan pengirimannya?',
            a: 'Anda bisa pesan langsung via WhatsApp ({{ config('sambal.kontak.wa_tampil') }}) atau melalui toko Shopee kami. Produk siap dikirim ke seluruh Indonesia!'
        },
        lokasi: {
            q: 'Di mana lokasi toko offline Mamah Nada?',
            a: '{{ config('sambal.toko.nama') }} beralamat di {{ config('sambal.toko.alamat') }}. Buka {{ config('sambal.toko.jam_operasional') }}.'
        }
    };

    let chatPollTimer = null;

    function toggleChatWidget() {
        const box = document.getElementById('chat-widget-box');
        box.classList.toggle('hidden');

        if (box.classList.contains('hidden')) {
            stopChatPolling();
        } else {
            const adminPanel = document.getElementById('tab-panel-admin');
            if (!adminPanel.classList.contains('hidden')) {
                loadAdminChatMessages();
                startChatPolling();
            }
        }
    }

    function switchChatTab(tab) {
        const btnBot = document.getElementById('tab-btn-bot');
        const btnAdmin = document.getElementById('tab-btn-admin');
        const panelBot = document.getElementById('tab-panel-bot');
        const panelAdmin = document.getElementById('tab-panel-admin');

        if (tab === 'bot') {
            btnBot.className = 'py-2.5 flex items-center justify-center gap-1.5 border-b-2 border-primary text-primary bg-white transition-colors';
            btnAdmin.className = 'py-2.5 flex items-center justify-center gap-1.5 border-b-2 border-transparent text-on-surface-variant hover:text-primary transition-colors';
            panelBot.classList.remove('hidden');
            panelBot.classList.add('flex');
            panelAdmin.classList.add('hidden');
            panelAdmin.classList.remove('flex');
            stopChatPolling();
        } else {
            btnAdmin.className = 'py-2.5 flex items-center justify-center gap-1.5 border-b-2 border-primary text-primary bg-white transition-colors';
            btnBot.className = 'py-2.5 flex items-center justify-center gap-1.5 border-b-2 border-transparent text-on-surface-variant hover:text-primary transition-colors';
            panelAdmin.classList.remove('hidden');
            panelAdmin.classList.add('flex');
            panelBot.classList.add('hidden');
            panelBot.classList.remove('flex');
            loadAdminChatMessages();
            startChatPolling();
        }
    }

    function appendBotBubble(text, isUser) {
        const container = document.getElementById('bot-messages');
        const wrap = document.createElement('div');
        wrap.className = 'flex ' + (isUser ? 'justify-end' : 'justify-start');

        const bubble = document.createElement('div');
        bubble.className = isUser
            ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-primary text-white px-3.5 py-2 shadow-sm'
            : 'max-w-[85%] rounded-2xl rounded-bl-sm bg-white border border-parchment-container px-3.5 py-2.5 text-on-surface shadow-sm';
        bubble.textContent = text;

        wrap.appendChild(bubble);
        container.appendChild(wrap);
        container.scrollTop = container.scrollHeight;
    }

    function askBotFaq(key) {
        const item = botFaqData[key];
        if (!item) return;
        appendBotBubble(item.q, true);
        setTimeout(() => appendBotBubble(item.a, false), 200);
    }

    function submitBotMessage(e) {
        e.preventDefault();
        const input = document.getElementById('bot-input');
        const text = input.value.trim();
        if (!text) return;

        appendBotBubble(text, true);
        input.value = '';

        const lower = text.toLowerCase();
        let reply = 'Maaf, saya belum menemukan jawaban spesifik untuk pertanyaan tersebut. Silakan pilih tombol FAQ di atas atau klik tab "Chat Admin" untuk bertanya langsung kepada admin kami.';

        if (lower.includes('tahan') || lower.includes('awet') || lower.includes('kulkas') || lower.includes('pengawet') || lower.includes('expired')) {
            reply = botFaqData.tahan.a;
        } else if (lower.includes('minyak') || lower.includes('berminyak')) {
            reply = botFaqData.minyak.a;
        } else if (lower.includes('varian') || lower.includes('rasa') || lower.includes('produk') || lower.includes('cumi') || lower.includes('mandai') || lower.includes('kerang')) {
            reply = botFaqData.varian.a;
        } else if (lower.includes('pesan') || lower.includes('beli') || lower.includes('order') || lower.includes('kirim') || lower.includes('ongkir') || lower.includes('shopee')) {
            reply = botFaqData.pesan.a;
        } else if (lower.includes('lokasi') || lower.includes('alamat') || lower.includes('toko') || lower.includes('buka') || lower.includes('jam')) {
            reply = botFaqData.lokasi.a;
        } else if (lower.includes('halo') || lower.includes('hai') || lower.includes('assalam')) {
            reply = 'Halo! Ada yang bisa saya bantu seputar Sambal Mamah Nada? Anda bisa tanya soal daya tahan, varian, cara pesan, atau lokasi toko.';
        }

        setTimeout(() => appendBotBubble(reply, false), 250);
    }

    @auth
    async function loadAdminChatMessages() {
        const container = document.getElementById('admin-live-messages');
        if (!container) return;

        try {
            const res = await fetch('{{ route('chat.messages') }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            renderAdminChatMessages(data.messages || []);
        } catch (err) {
            // Abaikan error jaringan sementara
        }
    }

    function renderAdminChatMessages(messages) {
        const container = document.getElementById('admin-live-messages');
        if (!container) return;

        container.innerHTML = '';

        if (messages.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'text-center text-on-surface-variant py-6';
            empty.textContent = 'Belum ada percakapan. Kirim pesan pertama Anda ke admin!';
            container.appendChild(empty);
            return;
        }

        messages.forEach(m => {
            const wrap = document.createElement('div');
            const isUser = m.sender === 'user';
            wrap.className = 'flex ' + (isUser ? 'justify-end' : 'justify-start');

            const bubble = document.createElement('div');
            bubble.className = isUser
                ? 'max-w-[82%] rounded-2xl rounded-br-sm bg-primary text-white px-3.5 py-2 shadow-sm'
                : 'max-w-[82%] rounded-2xl rounded-bl-sm bg-white border border-parchment-container text-on-surface px-3.5 py-2 shadow-sm';

            const textEl = document.createElement('p');
            textEl.className = 'leading-relaxed whitespace-pre-line';
            textEl.textContent = m.message;

            const timeEl = document.createElement('span');
            timeEl.className = 'block text-[10px] mt-1 ' + (isUser ? 'text-white/75 text-right' : 'text-on-surface-variant');
            timeEl.textContent = (isUser ? '' : 'Admin • ') + m.time;

            bubble.appendChild(textEl);
            bubble.appendChild(timeEl);
            wrap.appendChild(bubble);
            container.appendChild(wrap);
        });

        container.scrollTop = container.scrollHeight;
    }

    async function submitAdminChat(e) {
        e.preventDefault();
        const input = document.getElementById('admin-chat-input');
        const btn = document.getElementById('admin-chat-send-btn');
        const text = input.value.trim();
        if (!text) return;

        btn.disabled = true;
        try {
            const res = await fetch('{{ route('chat.send') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ message: text })
            });

            if (res.ok) {
                input.value = '';
                await loadAdminChatMessages();
            }
        } finally {
            btn.disabled = false;
            input.focus();
        }
    }

    function startChatPolling() {
        stopChatPolling();
        chatPollTimer = setInterval(loadAdminChatMessages, 6000);
    }

    function stopChatPolling() {
        if (chatPollTimer) {
            clearInterval(chatPollTimer);
            chatPollTimer = null;
        }
    }
    @else
    function loadAdminChatMessages() {}
    function startChatPolling() {}
    function stopChatPolling() {}
    @endauth
</script>
