@extends('layouts.admin')

@section('title', 'Kritik & Saran Pelanggan')

@section('content')
<div class="mb-8">
    <h1 class="font-headline-md text-2xl md:text-3xl text-primary font-bold">Kritik & Saran Pelanggan</h1>
    <p class="text-sm text-on-surface-variant mt-1">Daftar masukan yang dikirimkan oleh pelanggan melalui website.</p>
</div>

<div class="space-y-4">
    @forelse ($feedbacks as $item)
        <div class="bg-white rounded-2xl border {{ $item->is_read ? 'border-parchment-container' : 'border-pastry-gold ring-1 ring-pastry-gold/30' }} shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                <div class="space-y-2 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary/10 text-primary">{{ $item->kategori }}</span>
                        @if (!$item->is_read)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Baru</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Sudah Dibaca</span>
                        @endif
                        <span class="text-xs text-on-surface-variant">{{ $item->created_at->format('d M Y, H:i') }}</span>
                    </div>

                    <div>
                        <h3 class="font-semibold text-on-surface">{{ $item->nama }}</h3>
                        <p class="text-xs text-on-surface-variant">{{ $item->email }}</p>
                    </div>

                    <p class="text-sm text-on-surface leading-relaxed pt-1 whitespace-pre-line">{{ $item->pesan }}</p>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @if (!$item->is_read)
                        <form method="POST" action="{{ route('admin.feedback.read', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.feedback.destroy', $item) }}"
                        onsubmit="return confirm('Hapus masukan dari {{ $item->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-3.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-parchment-container p-10 text-center text-on-surface-variant text-sm">
            Belum ada kritik atau saran dari pelanggan.
        </div>
    @endforelse
</div>
@endsection
