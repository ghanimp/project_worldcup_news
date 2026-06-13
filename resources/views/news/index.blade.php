@extends('layouts.admin')

@section('header_title')
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Kelola Berita</h2>
@endsection

@section('header_desc')
    <p class="font-body-md text-body-md text-outline">Tambah, edit, atau hapus berita World Cup 2026.</p>
@endsection

@section('content')
<div class="space-y-6 md:space-y-8">
    <!-- Tombol Tambah & Search (stack di HP) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <a href="{{ route('news.create') }}" class="bg-tertiary text-on-tertiary px-5 py-2.5 md:px-6 md:py-3 font-label-bold uppercase tracking-widest flex items-center gap-2 active:scale-95 transition-transform rounded-lg w-fit text-sm md:text-base">
            <span class="material-symbols-outlined text-base md:text-xl">add</span>
            Tambah Berita
        </a>

        <form method="GET" action="{{ route('news.index') }}" class="flex flex-wrap items-center gap-2">
            <div class="relative flex-1 min-w-[160px]">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari berita (judul, penulis)..." 
                    class="w-full bg-surface-container border border-outline-variant rounded-lg px-4 py-2 pl-9 text-sm focus:ring-2 focus:ring-tertiary focus:outline-none">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-sm text-outline">search</span>
            </div>
            <button type="submit" class="bg-secondary-container text-on-secondary-container px-4 py-2 rounded-lg text-sm hover:bg-secondary/20 transition-all">Cari</button>
            @if(request('search'))
                <a href="{{ route('news.index') }}" class="border border-outline-variant text-on-surface-variant px-4 py-2 rounded-lg text-sm hover:bg-surface-container-high transition-all">Reset</a>
            @endif
        </form>
    </div>

    @if(request('search'))
        <div class="text-sm text-outline px-1">Menampilkan hasil pencarian: <strong class="text-tertiary">{{ request('search') }}</strong></div>
    @endif

    <!-- News Grid -->
    <div class="grid grid-cols-1 gap-5 md:gap-6">
        @forelse($news as $item)
            <article class="bg-surface-container-low border border-outline-variant flex flex-col lg:flex-row group hover:border-secondary transition-all rounded-xl overflow-hidden">
                <!-- Gambar (full width di HP, 1/3 di desktop) -->
                <div class="lg:w-1/3 w-full aspect-video lg:aspect-auto relative overflow-hidden bg-surface-container-high">
                    <div class="absolute top-0 left-0 w-1 h-full bg-secondary z-10"></div>
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                            class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-6xl text-outline">image_not_supported</span>
                        </div>
                    @endif
                </div>
                <!-- Konten (2/3 di desktop) -->
                <div class="lg:w-2/3 w-full p-4 md:p-6 flex flex-col justify-between">
                    <div class="space-y-2 md:space-y-3">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="bg-secondary text-background px-2 py-0.5 md:px-3 md:py-1 font-label-bold text-[10px] md:text-xs uppercase tracking-tighter rounded-full">Berita</span>
                            <span class="text-on-surface-variant font-label-bold text-[10px] md:text-xs uppercase">{{ $item->author }}</span>
                        </div>
                        <h4 class="font-headline-md text-lg md:text-headline-md text-on-surface leading-tight hover:text-secondary transition-colors cursor-pointer line-clamp-2">
                            {{ $item->title }}
                        </h4>
                        <div class="grid grid-cols-2 gap-3 text-xs md:text-sm">
                            <div>
                                <p class="text-on-surface-variant font-label-bold text-[9px] md:text-[10px] uppercase opacity-50">Penulis</p>
                                <p class="text-on-surface truncate">{{ $item->author }}</p>
                            </div>
                            <div>
                                <p class="text-on-surface-variant font-label-bold text-[9px] md:text-[10px] uppercase opacity-50">Tanggal</p>
                                <p class="text-on-surface">{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <!-- Tombol aksi -->
                    <div class="flex gap-2 md:gap-3 pt-4 md:pt-5 mt-2 border-t border-outline-variant/30">
                        <a href="{{ route('news.edit', $item->id) }}" 
                            class="inline-flex items-center gap-1 md:gap-2 text-amber-400 hover:bg-amber-500/40 px-3 py-1.5 md:px-5 md:py-2 font-label-bold text-xs md:text-sm uppercase rounded-lg transition-all border border-amber-400/30 hover:border-amber-400/60">
                            <span class="material-symbols-outlined text-sm md:text-base">edit</span>
                            <span class="hidden sm:inline">Edit</span>
                        </a>
                        <form action="{{ route('news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                class="inline-flex items-center gap-1 md:gap-2 text-red-400 hover:bg-red-500/40 px-3 py-1.5 md:px-5 md:py-2 font-label-bold text-xs md:text-sm uppercase rounded-lg transition-all border border-red-400/30 hover:border-red-400/60">
                                <span class="material-symbols-outlined text-sm md:text-base">delete</span>
                                <span class="hidden sm:inline">Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="text-center py-16 bg-surface-container-low rounded-xl">
                <span class="material-symbols-outlined text-6xl text-outline mb-3">newspaper</span>
                <p class="text-on-surface-variant">Belum ada berita. Silakan tambah berita baru.</p>
                <a href="{{ route('news.create') }}" class="inline-block mt-4 text-tertiary hover:underline">+ Tambah Berita</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(method_exists($news, 'hasPages') && $news->hasPages())
        <div class="mt-6 overflow-x-auto pb-2">
            {{ $news->links() }}
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .pagination {
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .pagination .page-item .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 6px;
        background-color: #2a2a2a;
        color: #e2e2e2;
        border-radius: 8px;
        transition: all 0.2s;
        font-size: 13px;
    }
    @media (min-width: 768px) {
        .pagination .page-item .page-link {
            min-width: 40px;
            height: 40px;
            padding: 0 8px;
            font-size: 14px;
        }
    }
    .pagination .page-item.active .page-link {
        background-color: #63df6f;
        color: #00390e;
        font-weight: bold;
    }
    .pagination .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .pagination .page-item:not(.disabled):not(.active) .page-link:hover {
        background-color: #5a3393;
        color: white;
    }
</style>
@endpush