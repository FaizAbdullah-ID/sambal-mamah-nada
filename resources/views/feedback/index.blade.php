@extends('layouts.app')

@section('title', 'Kritik & Saran — ' . config('sambal.brand'))
@section('description', 'Kirimkan kritik, saran, atau masukan Anda untuk Sambal Mamah Nada.')

@section('content')
<section class="w-full py-12 md:py-16 bg-parchment-base">
    <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-10">

        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-parchment-container text-primary text-xs font-semibold uppercase tracking-wider mb-3">
                <span class="material-symbols-outlined text-[16px]">rate_review</span>
                Suara Pelanggan
            </span>
            <h1 class="font-headline-lg text-3xl md:text-4xl text-primary font-bold">Kritik & Saran</h1>
            <p class="text-sm text-on-surface-variant mt-1">Masukan Anda sangat berarti agar kami dapat terus menyajikan sambal terbaik.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Form Kritik & Saran --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-parchment-container shadow-sm p-6 md:p-8">
                @if (session('success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('feedback.store') }}" class="space-y-4">
                    @csrf

                    @auth
                        <div class="p-3.5 rounded-xl bg-parchment-base border border-parchment-container text-sm">
                            <span class="text-on-surface-variant">Mengirim sebagai:</span>
                            <strong class="text-primary">{{ auth()->user()->name }}</strong>
                            <span class="text-xs text-on-surface-variant block">{{ auth()->user()->email }}</span>
                        </div>
                    @else
                        <div>
                            <label for="nama" class="block text-sm font-semibold text-on-surface mb-1.5">Nama Anda *</label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Nama lengkap"
                                class="w-full px-4 py-2.5 rounded-xl border @error('nama') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                            @error('nama')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-on-surface mb-1.5">Email *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="contoh@gmail.com"
                                class="w-full px-4 py-2.5 rounded-xl border @error('email') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endauth

                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-on-surface mb-1.5">Kategori *</label>
                        <select id="kategori" name="kategori" required
                            class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                            <option value="Saran" @selected(old('kategori') === 'Saran')>Saran</option>
                            <option value="Kritik" @selected(old('kategori') === 'Kritik')>Kritik</option>
                            <option value="Pujian" @selected(old('kategori') === 'Pujian')>Pujian / Testimoni</option>
                            <option value="Lainnya" @selected(old('kategori') === 'Lainnya')>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="pesan" class="block text-sm font-semibold text-on-surface mb-1.5">Pesan Anda *</label>
                        <textarea id="pesan" name="pesan" rows="5" required placeholder="Tuliskan kritik, saran, atau pengalaman Anda..."
                            class="w-full px-4 py-2.5 rounded-xl border @error('pesan') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">{{ old('pesan') }}</textarea>
                        @error('pesan')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-primary hover:bg-primary-container text-white text-sm font-semibold shadow-sm transition-all inline-flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">send</span>
                        <span>Kirim Masukan</span>
                    </button>
                </form>
            </div>

            {{-- Riwayat Masukan User --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-parchment-container shadow-sm p-6">
                    <h2 class="font-headline-sm text-lg text-primary font-bold mb-4">Riwayat Masukan Anda</h2>

                    @auth
                        @forelse ($riwayat as $item)
                            <div class="p-4 rounded-xl bg-parchment-base border border-parchment-container mb-3 last:mb-0">
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary/10 text-primary">{{ $item->kategori }}</span>
                                    <span class="text-xs {{ $item->is_read ? 'text-emerald-700' : 'text-amber-700' }} font-medium">
                                        {{ $item->is_read ? 'Sudah dibaca admin' : 'Menunggu dibaca' }}
                                    </span>
                                </div>
                                <p class="text-sm text-on-surface leading-relaxed">{{ $item->pesan }}</p>
                                <span class="block text-[11px] text-on-surface-variant mt-2">{{ $item->created_at->format('d M Y, H:i') }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-on-surface-variant">Anda belum pernah mengirim kritik atau saran.</p>
                        @endforelse
                    @else
                        <p class="text-sm text-on-surface-variant mb-4">Masuk ke akun Anda untuk melihat riwayat kritik & saran beserta statusnya.</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                            <span class="material-symbols-outlined text-[18px]">login</span>
                            <span>Masuk ke Akun</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
