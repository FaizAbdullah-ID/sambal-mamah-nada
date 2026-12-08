@extends('layouts.admin')

@section('title', 'Chat Pelanggan')

@section('content')
<div class="mb-6">
    <h1 class="font-headline-md text-2xl md:text-3xl text-primary font-bold">Chat Pelanggan</h1>
    <p class="text-sm text-on-surface-variant mt-1">Balas pesan yang dikirim oleh pelanggan melalui widget chat di website.</p>
</div>

<div class="bg-white rounded-2xl border border-parchment-container shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[540px]">
    {{-- Daftar User --}}
    <div class="lg:col-span-4 border-b lg:border-b-0 lg:border-r border-parchment-container bg-parchment-base/40">
        <div class="p-4 border-b border-parchment-container font-semibold text-sm text-primary">
            Percakapan ({{ $users->count() }})
        </div>
        <div class="divide-y divide-parchment-container max-h-[500px] overflow-y-auto">
            @forelse ($users as $u)
                @php
                    $lastMsg = $u->chatMessages->first();
                    $isActive = $activeUser && $activeUser->id === $u->id;
                @endphp
                <a href="{{ route('admin.chat.index', ['user_id' => $u->id]) }}"
                    class="block p-4 transition-colors {{ $isActive ? 'bg-primary/10 border-l-4 border-l-primary' : 'hover:bg-parchment-base' }}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-semibold text-sm text-on-surface truncate">{{ $u->name }}</span>
                        @if ($u->unread_count > 0 && !$isActive)
                            <span class="px-2 py-0.5 rounded-full bg-primary text-white text-[11px] font-bold">{{ $u->unread_count }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-on-surface-variant truncate mt-0.5">{{ $u->email }}</p>
                    @if ($lastMsg)
                        <p class="text-xs text-on-surface-variant truncate mt-1.5">
                            {{ $lastMsg->sender === 'admin' ? 'Anda: ' : '' }}{{ $lastMsg->message }}
                        </p>
                    @endif
                </a>
            @empty
                <div class="p-6 text-center text-sm text-on-surface-variant">
                    Belum ada pesan masuk dari pelanggan.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Area Percakapan --}}
    <div class="lg:col-span-8 flex flex-col justify-between">
        @if ($activeUser)
            <div class="p-4 border-b border-parchment-container flex items-center justify-between bg-white">
                <div>
                    <div class="font-semibold text-on-surface">{{ $activeUser->name }}</div>
                    <div class="text-xs text-on-surface-variant">
                        {{ $activeUser->email }}
                        @if ($activeUser->phone)
                            &bull; {{ $activeUser->phone }}
                        @endif
                    </div>
                </div>
            </div>

            <div id="admin-chat-messages" class="flex-1 p-5 space-y-3 overflow-y-auto max-h-[380px] bg-parchment-base/30">
                @forelse ($messages as $msg)
                    <div class="flex {{ $msg->sender === 'admin' ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[78%] rounded-2xl px-4 py-2.5 text-sm shadow-sm {{ $msg->sender === 'admin'
                            ? 'bg-primary text-white rounded-br-sm'
                            : 'bg-white border border-parchment-container text-on-surface rounded-bl-sm' }}">
                            <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                            <span class="block text-[10px] mt-1 {{ $msg->sender === 'admin' ? 'text-white/75 text-right' : 'text-on-surface-variant' }}">
                                {{ $msg->created_at->format('d M, H:i') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-sm text-on-surface-variant py-8">Belum ada pesan.</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('admin.chat.reply', $activeUser) }}" class="p-4 border-t border-parchment-container bg-white flex gap-3">
                @csrf
                <input type="text" name="message" required placeholder="Tulis balasan untuk {{ $activeUser->name }}..."
                    class="flex-1 px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-white text-sm font-semibold inline-flex items-center gap-1.5 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                    <span>Kirim</span>
                </button>
            </form>
        @else
            <div class="flex-1 flex items-center justify-center p-10 text-center text-sm text-on-surface-variant">
                Pilih percakapan di sebelah kiri untuk membaca dan membalas pesan pelanggan.
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const box = document.getElementById('admin-chat-messages');
        if (box) box.scrollTop = box.scrollHeight;
    });
</script>
@endsection
