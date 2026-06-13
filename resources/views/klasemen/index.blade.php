@extends('layouts.admin')

@section('header_title')
    <h2 class="font-headline-md text-headline-md text-primary uppercase">Kelola Klasemen</h2>
@endsection

@section('header_desc')
    <p class="font-body-md text-body-md text-outline">Update klasemen per grup, statistik tim, dan poin.</p>
@endsection

@section('content')
    <div class="space-y-6 md:space-y-8">
        <!-- Tombol Tambah & Form Filter + Search (stack di HP) -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <a href="{{ route('klasemen.create') }}"
                class="bg-tertiary text-on-tertiary px-5 py-2.5 md:px-6 md:py-3 font-label-bold uppercase tracking-widest flex items-center gap-2 active:scale-95 transition-transform rounded-lg w-fit text-sm md:text-base">
                <span class="material-symbols-outlined text-base md:text-xl">add</span>
                Tambah Tim
            </a>

            <form method="GET" action="{{ route('klasemen.index') }}" class="flex flex-wrap items-center gap-2">
                <!-- Filter Grup -->
                <select name="group"
                    class="flex-1 min-w-[120px] bg-surface-container border border-outline-variant rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-tertiary">
                    <option value="">Semua Grup</option>
                    <option value="A" {{ request('group') == 'A' ? 'selected' : '' }}>Grup A</option>
                    <option value="B" {{ request('group') == 'B' ? 'selected' : '' }}>Grup B</option>
                    <option value="C" {{ request('group') == 'C' ? 'selected' : '' }}>Grup C</option>
                    <option value="D" {{ request('group') == 'D' ? 'selected' : '' }}>Grup D</option>
                    <option value="E" {{ request('group') == 'E' ? 'selected' : '' }}>Grup E</option>
                    <option value="F" {{ request('group') == 'F' ? 'selected' : '' }}>Grup F</option>
                    <option value="G" {{ request('group') == 'G' ? 'selected' : '' }}>Grup G</option>
                    <option value="H" {{ request('group') == 'H' ? 'selected' : '' }}>Grup H</option>
                    <option value="I" {{ request('group') == 'I' ? 'selected' : '' }}>Grup I</option>
                    <option value="J" {{ request('group') == 'J' ? 'selected' : '' }}>Grup J</option>
                    <option value="K" {{ request('group') == 'K' ? 'selected' : '' }}>Grup K</option>
                    <option value="L" {{ request('group') == 'L' ? 'selected' : '' }}>Grup L</option>
                </select>

                <!-- Input Pencarian -->
                <div class="relative flex-1 min-w-[160px]">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari tim..."
                        class="w-full bg-surface-container border border-outline-variant rounded-lg px-3 py-2 pl-8 text-sm focus:ring-2 focus:ring-tertiary">
                    <span
                        class="absolute left-2 top-1/2 -translate-y-1/2 material-symbols-outlined text-sm text-outline">search</span>
                </div>

                <button type="submit"
                    class="bg-secondary-container text-on-secondary-container px-3 py-2 rounded-lg text-sm hover:bg-secondary/20 transition-all">Filter</button>

                @if(request('group') || request('search'))
                    <a href="{{ route('klasemen.index') }}"
                        class="border border-outline-variant text-on-surface-variant px-3 py-2 rounded-lg text-sm hover:bg-surface-container-high transition-all">Reset</a>
                @endif
            </form>
        </div>

        <!-- Indikator filter aktif -->
        @if(request('group') || request('search'))
            <div class="text-xs md:text-sm text-outline px-1">
                @if(request('group')) Grup: <strong class="text-tertiary">{{ request('group') }}</strong> @endif
                @if(request('search')) @if(request('group')) &nbsp;|&nbsp; @endif Pencarian: <strong
                class="text-tertiary">{{ request('search') }}</strong> @endif
            </div>
        @endif

        <!-- Daftar Klasemen Per Grup -->
        @forelse($klasemen->groupBy('group_name') as $group => $teams)
            <div class="bg-surface-container rounded-xl overflow-hidden border border-outline-variant">
                <div class="bg-secondary-container px-4 md:px-6 py-3 md:py-4">
                    <h2
                        class="font-headline-md text-lg md:text-headline-md text-on-secondary-container uppercase tracking-tight">
                        Grup {{ $group }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] md:min-w-[800px] text-left">
                        <thead
                            class="bg-surface-container-high text-on-surface-variant font-label-bold uppercase text-[10px] md:text-xs tracking-wider border-b border-outline-variant">
                            <tr>
                                <th class="px-3 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">#</th>
                                <th class="px-3 md:px-4 py-2 md:py-3">TIM</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">T</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">M</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">S</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">K</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">GM</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">GK</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-10 md:w-12">SG</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-12 md:w-16">POIN</th>
                                <th class="px-2 md:px-4 py-2 md:py-3 text-center w-20 md:w-24">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach($teams as $index => $item)
                                @php
                                    $rowClass = '';
                                    if ($index == 0 || $index == 1) {
                                        $rowClass = 'bg-blue-900/30';
                                    } elseif ($index == 2) {
                                        $rowClass = 'bg-orange-900/30';
                                    }
                                @endphp
                                <tr class="{{ $rowClass }} hover:bg-surface-container-high transition-colors">
                                    <td class="px-3 md:px-4 py-2 md:py-3 text-center font-label-bold text-sm">{{ $index + 1 }}</td>
                                    <td
                                        class="px-3 md:px-4 py-2 md:py-3 font-label-bold uppercase tracking-wide text-sm md:text-base">
                                        {{ $item->team }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm">{{ $item->played }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm">{{ $item->win }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm">{{ $item->draw }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm">{{ $item->loss }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm">{{ $item->goals_for }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center text-sm">{{ $item->goals_against }}</td>
                                    <td
                                        class="px-2 md:px-4 py-2 md:py-3 text-center text-sm {{ $item->goal_difference >= 0 ? 'text-tertiary' : 'text-error' }}">
                                        {{ $item->goal_difference }}</td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center">
                                        <span
                                            class="bg-tertiary text-on-tertiary font-label-bold px-1.5 py-0.5 md:px-2 md:py-1 rounded-full text-xs md:text-sm">{{ $item->points }}</span>
                                    </td>
                                    <td class="px-2 md:px-4 py-2 md:py-3 text-center">
                                        <div class="flex items-center justify-center gap-1 md:gap-2">
                                            <a href="{{ route('klasemen.edit', $item->id) }}"
                                                class="inline-flex items-center justify-center bg-surface-container-highest p-1.5 md:p-2 rounded-lg hover:bg-amber-500/40 transition-colors">
                                                <span
                                                    class="material-symbols-outlined text-sm md:text-base text-amber-400">edit</span>
                                            </a>
                                            <form action="{{ route('klasemen.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin hapus data klasemen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center bg-surface-container-highest p-1.5 md:p-2 rounded-lg hover:bg-red-500/40 transition-colors">
                                                    <span
                                                        class="material-symbols-outlined text-sm md:text-base text-red-400">delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-surface-container-low rounded-xl">
                <span class="material-symbols-outlined text-6xl text-outline mb-3">leaderboard</span>
                <p class="text-on-surface-variant">Belum ada data klasemen. Silakan tambah tim.</p>
                <a href="{{ route('klasemen.create') }}" class="inline-block mt-4 text-tertiary hover:underline">+ Tambah
                    Tim</a>
            </div>
        @endforelse

        <!-- Pagination (jika menggunakan paginate) -->
        @if(method_exists($klasemen, 'hasPages') && $klasemen->hasPages())
            <div class="mt-6 overflow-x-auto pb-2">
                {{ $klasemen->links() }}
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