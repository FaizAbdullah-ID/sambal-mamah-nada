@extends('layouts.auth')

@section('title', 'Daftar Akun — Sambal Mamah Nada')
@section('meta_description', 'Buat akun baru untuk menikmati kemudahan belanja Sambal Mamah Nada.')

@section('content')
<div class="min-h-screen bg-parchment-base flex items-center justify-center px-4 py-16">
    <div class="w-full max-w-md">

        <a href="{{ route('home') }}" class="flex items-center justify-center gap-3 mb-8 group">
            <div class="w-12 h-12 rounded-full bg-primary flex items-center justify-center shadow-md ring-2 ring-pastry-gold/50">
                <span class="material-symbols-outlined text-parchment-base text-[24px]">set_meal</span>
            </div>
            <div class="text-center">
                <span class="block font-headline-sm text-headline-sm text-primary leading-tight">{{ config('sambal.brand') }}</span>
                <span class="block font-label-sm text-label-sm text-secondary uppercase tracking-widest">Buat akun baru</span>
            </div>
        </a>

        <div class="bg-white rounded-2xl shadow-[0_8px_32px_rgba(105,0,8,0.08)] border border-parchment-container p-8">
            <h1 class="font-headline-md text-headline-md text-primary text-center mb-6">Daftar Akun</h1>

            @if ($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block font-label-md text-label-md text-on-surface mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">person</span>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                            class="w-full pl-10 pr-4 py-3 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary font-body-md text-body-md text-on-surface transition-all"
                            placeholder="Nama kamu">
                    </div>
                </div>

                <div>
                    <label for="email" class="block font-label-md text-label-md text-on-surface mb-1.5">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full pl-10 pr-4 py-3 rounded-xl border @error('email') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary font-body-md text-body-md text-on-surface transition-all"
                            placeholder="contoh@gmail.com">
                    </div>
                </div>

                <div>
                    <label for="phone" class="block font-label-md text-label-md text-on-surface mb-1.5">
                        Nomor Telepon <span class="text-on-surface-variant font-normal">(opsional)</span>
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">phone</span>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border @error('phone') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary font-body-md text-body-md text-on-surface transition-all"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>

                <div>
                    <label for="password" class="block font-label-md text-label-md text-on-surface mb-1.5">Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock</span>
                        <input type="password" id="password" name="password" required
                            class="w-full pl-10 pr-12 py-3 rounded-xl border @error('password') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary font-body-md text-body-md text-on-surface transition-all"
                            placeholder="Minimal 8 karakter">
                        <button type="button" onclick="togglePassword('password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block font-label-md text-label-md text-on-surface mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock_reset</span>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full pl-10 pr-12 py-3 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary font-body-md text-body-md text-on-surface transition-all"
                            placeholder="Ulangi password">
                        <button type="button" onclick="togglePassword('password_confirmation', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors">
                            <span class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full py-3 rounded-xl bg-primary hover:bg-primary-container text-white font-label-lg text-label-lg shadow-[0_4px_16px_rgba(105,0,8,0.25)] hover:shadow-[0_6px_20px_rgba(105,0,8,0.35)] active:scale-95 transition-all">
                    Buat Akun
                </button>
            </form>

            <p class="mt-6 text-center font-body-md text-body-md text-on-surface-variant">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>

        <p class="mt-6 text-center text-xs text-on-surface-variant">
            <a href="{{ route('home') }}" class="hover:text-primary transition-colors">← Kembali ke Beranda</a>
        </p>
    </div>
</div>

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon = btn.querySelector('.material-symbols-outlined');
    if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        input.type = 'password';
        icon.textContent = 'visibility';
    }
}
</script>
@endsection
