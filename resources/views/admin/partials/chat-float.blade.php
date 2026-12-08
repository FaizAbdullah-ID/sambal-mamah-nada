@php
    $adminUnreadTotal = \App\Models\ChatMessage::where('sender', 'user')->where('is_read', false)->count();
@endphp

<aside class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3" id="admin-chat-widget-root">

    {{-- Popup Chat Pelanggan Admin --}}
    <div id="admin-chat-widget-box"
        class="hidden w-[335px] sm:w-[390px] rounded-2xl bg-white shadow-[0_16px_48px_rgba(35,24,21,0.22)] border border-parchment-container overflow-hidden flex flex-col">

        {{-- Header Popup --}}
        <div class="bg-primary text-white px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-2.5 min-w-0">
                <button type="button" id="admin-float-back-btn" onclick="adminFloatBackToList()"
                    class="hidden w-8 h-8 rounded-full hover:bg-white/15 flex items-center justify-center transition-colors shrink-0"
                    title="Kembali ke daftar percakapan">
                    <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                </button>
                <div class="min-w-0">
                    <div id="admin-float-title" class="font-headline-sm text-sm font-bold leading-tight truncate">Chat
                        Pelanggan</div>
                    <div id="admin-float-subtitle" class="text-[11px] text-white/80 truncate">Balas pesan pelanggan
                        langsung</div>
                </div>
            </div>
            <button type="button" onclick="toggleAdminChatWidget()" aria-label="Tutup chat"
                class="w-8 h-8 rounded-full hover:bg-white/15 flex items-center justify-center transition-colors shrink-0">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        {{-- VIEW 1: DAFTAR PERCAKAPAN --}}
        <div id="admin-float-list-panel" class="h-[380px] overflow-y-auto p-3 space-y-2.5 bg-parchment-base/60">
            <p class="p-6 text-center text-xs text-on-surface-variant">Memuat percakapan...</p>
        </div>

        {{-- VIEW 2: RUANG CHAT USER TERPILIH --}}
        <div id="admin-float-thread-panel" class="hidden flex-col h-[380px]">
            <div id="admin-float-messages"
                class="flex-1 p-3.5 space-y-2.5 overflow-y-auto bg-parchment-base/40 text-xs">
            </div>

            <form onsubmit="submitAdminFloatReply(event)"
                class="p-2.5 border-t border-parchment-container bg-white flex gap-2">
                <input type="text" id="admin-float-input" placeholder="Tulis balasan untuk pelanggan..."
                    class="flex-1 px-3 py-2 rounded-xl border border-parchment-container bg-parchment-base text-xs focus:outline-none focus:ring-2 focus:ring-primary/30">
                <button type="submit" id="admin-float-send-btn"
                    class="px-3 py-2 rounded-xl bg-primary text-white hover:bg-primary-container transition-colors flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </form>
        </div>

        {{-- Footer ke halaman penuh --}}
        <div
            class="px-3.5 py-2 bg-parchment-container/60 border-t border-parchment-container flex items-center justify-between text-[11px]">
            <span class="text-on-surface-variant">Mode ringkas admin</span>
            <a href="{{ route('admin.chat.index') }}" class="font-semibold text-primary hover:underline">
                Buka Halaman Penuh &rarr;
            </a>
        </div>
    </div>

    {{-- Floating Trigger Button --}}
    <button type="button" onclick="toggleAdminChatWidget()" aria-label="Buka Chat Pelanggan"
        class="relative flex items-center gap-2 px-4 py-3 rounded-full bg-primary text-white shadow-xl hover:bg-primary-container hover:scale-105 active:scale-95 transition-all text-xs font-semibold ring-2 ring-pastry-gold/70">
        <span class="material-symbols-outlined text-[20px]">forum</span>
        <span class="hidden sm:inline">Chat Pelanggan</span>
        <span id="admin-float-unread-badge"
            class="{{ $adminUnreadTotal > 0 ? '' : 'hidden' }} px-1.5 py-0.5 rounded-full bg-pastry-gold text-spiced-clove text-[10px] font-bold leading-none">
            {{ $adminUnreadTotal }}
        </span>
    </button>
</aside>

<script>
    let adminFloatActiveUserId = null;
    let adminFloatPollTimer = null;

    function toggleAdminChatWidget() {
        const box = document.getElementById('admin-chat-widget-box');
        box.classList.toggle('hidden');

        if (box.classList.contains('hidden')) {
            stopAdminFloatPolling();
        } else {
            if (adminFloatActiveUserId) {
                loadAdminFloatMessages(adminFloatActiveUserId);
            } else {
                loadAdminFloatThreads();
            }
            startAdminFloatPolling();
        }
    }

    async function loadAdminFloatThreads() {
        const list = document.getElementById('admin-float-list-panel');
        try {
            const res = await fetch('{{ route('admin.chat.threads') }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            updateAdminFloatBadge(data.total_unread || 0);
            renderAdminFloatThreads(data.threads || []);
        } catch (err) {
            // Abaikan error jaringan sementara
        }
    }

    function updateAdminFloatBadge(count) {
        const badge = document.getElementById('admin-float-unread-badge');
        if (!badge) return;
        badge.textContent = count;
        if (count > 0) {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }

    function renderAdminFloatThreads(threads) {
        const list = document.getElementById('admin-float-list-panel');
        list.innerHTML = '';

        if (threads.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'p-6 text-center text-xs text-on-surface-variant';
            empty.textContent = 'Belum ada pesan masuk dari pelanggan.';
            list.appendChild(empty);
            return;
        }

        threads.forEach(t => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-full text-left p-3.5 rounded-xl bg-white border border-stone-200 shadow-sm hover:border-primary hover:bg-primary/5 transition-all flex items-center justify-between gap-3 cursor-pointer group';
            btn.onclick = () => openAdminFloatThread(t.id);

            const info = document.createElement('div');
            info.className = 'min-w-0 flex-1 flex flex-col gap-0.5';

            const top = document.createElement('div');
            top.className = 'flex items-center justify-between gap-2';

            const nameEl = document.createElement('span');
            nameEl.className = 'font-semibold text-xs text-on-surface group-hover:text-primary truncate';
            nameEl.textContent = t.name;

            top.appendChild(nameEl);

            if (t.unread_count > 0) {
                const unread = document.createElement('span');
                unread.className = 'px-1.5 py-0.5 rounded-full bg-primary text-white text-[10px] font-bold shrink-0';
                unread.textContent = t.unread_count;
                top.appendChild(unread);
            }

            const emailEl = document.createElement('div');
            emailEl.className = 'text-[11px] text-on-surface-variant truncate';
            emailEl.textContent = t.email;

            const msgEl = document.createElement('div');
            msgEl.className = 'text-xs text-on-surface/80 truncate mt-1 pt-1 border-t border-stone-100';
            msgEl.textContent = t.last_message;

            info.appendChild(top);
            info.appendChild(emailEl);
            info.appendChild(msgEl);

            const arrow = document.createElement('span');
            arrow.className = 'material-symbols-outlined text-[18px] text-stone-400 group-hover:text-primary shrink-0 transition-colors';
            arrow.textContent = 'chevron_right';

            btn.appendChild(info);
            btn.appendChild(arrow);
            list.appendChild(btn);
        });
    }

    function openAdminFloatThread(userId) {
        adminFloatActiveUserId = userId;
        document.getElementById('admin-float-list-panel').classList.add('hidden');
        const threadPanel = document.getElementById('admin-float-thread-panel');
        threadPanel.classList.remove('hidden');
        threadPanel.classList.add('flex');
        document.getElementById('admin-float-back-btn').classList.remove('hidden');
        loadAdminFloatMessages(userId);
    }

    function adminFloatBackToList() {
        adminFloatActiveUserId = null;
        document.getElementById('admin-float-thread-panel').classList.add('hidden');
        document.getElementById('admin-float-thread-panel').classList.remove('flex');
        document.getElementById('admin-float-list-panel').classList.remove('hidden');
        document.getElementById('admin-float-back-btn').classList.add('hidden');
        document.getElementById('admin-float-title').textContent = 'Chat Pelanggan';
        document.getElementById('admin-float-subtitle').textContent = 'Balas pesan pelanggan langsung';
        loadAdminFloatThreads();
    }

    async function loadAdminFloatMessages(userId) {
        try {
            const url = '{{ url('/admin/chat') }}/' + userId + '/messages';
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            if (data.user) {
                document.getElementById('admin-float-title').textContent = data.user.name;
                document.getElementById('admin-float-subtitle').textContent = data.user.email + (data.user.phone ? ' • ' + data.user.phone : '');
            }

            renderAdminFloatMessages(data.messages || []);
            loadAdminFloatThreadsBadgeOnly();
        } catch (err) {
            // Abaikan error jaringan sementara
        }
    }

    async function loadAdminFloatThreadsBadgeOnly() {
        try {
            const res = await fetch('{{ route('admin.chat.threads') }}', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            updateAdminFloatBadge(data.total_unread || 0);
        } catch (err) { }
    }

    function renderAdminFloatMessages(messages) {
        const container = document.getElementById('admin-float-messages');
        container.innerHTML = '';

        if (messages.length === 0) {
            const empty = document.createElement('p');
            empty.className = 'text-center text-on-surface-variant py-6';
            empty.textContent = 'Belum ada pesan.';
            container.appendChild(empty);
            return;
        }

        messages.forEach(m => {
            const wrap = document.createElement('div');
            const isAdmin = m.sender === 'admin';
            wrap.className = 'flex ' + (isAdmin ? 'justify-end' : 'justify-start');

            const bubble = document.createElement('div');
            bubble.className = isAdmin
                ? 'max-w-[82%] rounded-2xl rounded-br-sm bg-primary text-white px-3.5 py-2 shadow-sm'
                : 'max-w-[82%] rounded-2xl rounded-bl-sm bg-white border border-parchment-container text-on-surface px-3.5 py-2 shadow-sm';

            const textEl = document.createElement('p');
            textEl.className = 'leading-relaxed whitespace-pre-line';
            textEl.textContent = m.message;

            const timeEl = document.createElement('span');
            timeEl.className = 'block text-[10px] mt-1 ' + (isAdmin ? 'text-white/75 text-right' : 'text-on-surface-variant');
            timeEl.textContent = m.time;

            bubble.appendChild(textEl);
            bubble.appendChild(timeEl);
            wrap.appendChild(bubble);
            container.appendChild(wrap);
        });

        container.scrollTop = container.scrollHeight;
    }

    async function submitAdminFloatReply(e) {
        e.preventDefault();
        if (!adminFloatActiveUserId) return;

        const input = document.getElementById('admin-float-input');
        const btn = document.getElementById('admin-float-send-btn');
        const text = input.value.trim();
        if (!text) return;

        btn.disabled = true;
        try {
            const url = '{{ url('/admin/chat') }}/' + adminFloatActiveUserId;
            const res = await fetch(url, {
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
                await loadAdminFloatMessages(adminFloatActiveUserId);
            }
        } finally {
            btn.disabled = false;
            input.focus();
        }
    }

    function startAdminFloatPolling() {
        stopAdminFloatPolling();
        adminFloatPollTimer = setInterval(() => {
            if (adminFloatActiveUserId) {
                loadAdminFloatMessages(adminFloatActiveUserId);
            } else {
                loadAdminFloatThreads();
            }
        }, 6000);
    }

    function stopAdminFloatPolling() {
        if (adminFloatPollTimer) {
            clearInterval(adminFloatPollTimer);
            adminFloatPollTimer = null;
        }
    }
</script>