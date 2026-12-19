@section('title', 'Informasi Kegiatan - litbangpemas')

<div class="bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div
        class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 pt-32 pb-20 text-center text-white border-b border-emerald-800/50 overflow-hidden">
        <div class="absolute inset-0 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(circle at 20% 30%, rgba(250,204,21,.35), transparent 40%), radial-gradient(circle at 80% 70%, rgba(16,185,129,.35), transparent 45%);">
        </div>
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.04)_1px,transparent_1px)] bg-[size:48px_48px] pointer-events-none">
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-white/15 backdrop-blur-sm shadow-inner">
                <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4">
                Informasi <span
                    class="bg-gradient-to-r from-yellow-300 to-emerald-300 bg-clip-text text-transparent">Kegiatan</span>
            </h1>
            <p class="text-emerald-100/80 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Kumpulan informasi kegiatan, acara, dan dokumentasi litbangpemas.
            </p>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <!-- Bar Judul & Pencarian -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-emerald-950">Kabar &amp; Agenda Kegiatan</h2>
            </div>

            <div class="w-full md:w-80 relative flex-shrink-0">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="Cari judul atau isi kegiatan..."
                        class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-xs focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all">
                </div>
            </div>
        </div>

        <!-- Filter Kategori (Pills) -->
        @if ($categories->count() > 0)
            <div class="flex flex-wrap items-center gap-2 mb-8">
                <button wire:click="$set('filterCategory', '')" type="button"
                    class="px-5 py-2 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $filterCategory === '' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                    Semua Kategori
                </button>
                @foreach ($categories as $category)
                    <button wire:click="$set('filterCategory', {{ \Illuminate\Support\Js::from($category) }})"
                        type="button"
                        class="px-5 py-2 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $filterCategory === $category ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Grid Informasi -->
        <div data-pagination-section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 scroll-mt-24">
            @forelse($informations as $info)
                <x-information-card :info="$info" wire:key="info-page-{{ $info->id }}" />
            @empty
                <div
                    class="col-span-full text-center py-20 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    <p class="font-medium text-gray-700 mb-2">
                        {{ $search !== '' || $filterCategory !== '' ? 'Tidak ada informasi kegiatan yang sesuai filter.' : 'Belum ada informasi kegiatan yang dipublikasikan.' }}
                    </p>
                    @if ($search !== '' || $filterCategory !== '')
                        <button wire:click="resetFilters" type="button"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-xl border border-emerald-200 transition-colors cursor-pointer">
                            Reset Pencarian &amp; Filter
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($informations->hasPages())
            <div class="mt-12">
                {{ $informations->links() }}
            </div>
        @endif
    </div>
</div>
