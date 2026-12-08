@extends('layouts.app')

@section('title', 'Profil Saya — ' . config('sambal.brand'))
@section('description', 'Kelola informasi akun dan password Anda di Sambal Mamah Nada.')

@section('content')
<section class="w-full py-12 md:py-16 bg-parchment-base">
    <div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-10">

        <div class="mb-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-parchment-container text-primary text-xs font-semibold uppercase tracking-wider mb-3">
                <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
                Pengaturan Akun
            </span>
            <h1 class="font-headline-lg text-3xl md:text-4xl text-primary font-bold">Profil Saya</h1>
            <p class="text-sm text-on-surface-variant mt-1">Perbarui informasi akun, nomor WhatsApp/telepon, atau ubah password Anda.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Form Informasi Akun --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-parchment-container shadow-sm p-6 md:p-8">
                <h2 class="font-headline-sm text-xl text-primary font-bold mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px]">person</span>
                    Informasi Pribadi
                </h2>

                @if (session('success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-semibold text-on-surface mb-1.5">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                            class="w-full px-4 py-2.5 rounded-xl border @error('name') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-on-surface mb-1.5">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-4 py-2.5 rounded-xl border @error('email') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-on-surface mb-1.5">
                            Nomor Telepon / WhatsApp <span class="text-on-surface-variant font-normal">(opsional)</span>
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx"
                            class="w-full px-4 py-2.5 rounded-xl border @error('phone') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                        @error('phone')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary-container text-white text-sm font-semibold shadow-sm transition-all">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form Ubah Password --}}
            <div class="lg:col-span-5 bg-white rounded-2xl border border-parchment-container shadow-sm p-6 md:p-8 h-fit">
                <h2 class="font-headline-sm text-xl text-primary font-bold mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[22px]">lock</span>
                    Ubah Password
                </h2>

                @if (session('password_success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>{{ session('password_success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-on-surface mb-1.5">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" required
                            class="w-full px-4 py-2.5 rounded-xl border @error('current_password') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                        @error('current_password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-on-surface mb-1.5">Password Baru</label>
                        <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter"
                            class="w-full px-4 py-2.5 rounded-xl border @error('password') border-red-400 bg-red-50 @else border-parchment-container bg-parchment-base @enderror focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-on-surface mb-1.5">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            class="w-full px-4 py-2.5 rounded-xl border border-parchment-container bg-parchment-base focus:outline-none focus:ring-2 focus:ring-primary/30 text-sm">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full px-6 py-2.5 rounded-xl bg-secondary-container hover:bg-pastry-gold text-on-secondary-container text-sm font-semibold shadow-sm transition-all">
                            Perbarui Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
