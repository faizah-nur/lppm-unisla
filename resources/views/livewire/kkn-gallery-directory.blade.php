@section('title', 'Galeri KKN - litbangpemas')

<div class="bg-gray-50 min-h-screen">

    <!-- 1. HERO SECTION -->
    <div
        class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 pt-24 pb-10 text-center text-white border-b border-emerald-800/50 overflow-hidden">
        <div class="absolute inset-0 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(circle at 20% 30%, rgba(250,204,21,.35), transparent 40%), radial-gradient(circle at 80% 70%, rgba(16,185,129,.35), transparent 45%);">
        </div>
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.04)_1px,transparent_1px)] bg-[size:40px_40px] pointer-events-none">
        </div>

        <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center mx-auto mb-3 border border-white/15 backdrop-blur-sm">
                <svg class="w-6 h-6 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
            <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight mb-2">
                Galeri <span
                    class="bg-gradient-to-r from-yellow-300 to-emerald-300 bg-clip-text text-transparent">KKN</span>
            </h1>
            <p class="text-emerald-100/80 text-sm md:text-base max-w-xl mx-auto">
                Album dokumentasi kegiatan KKN Universitas Islam Lamongan berdasarkan kategori.
            </p>
        </div>
    </div>

    <!-- 2. KONTEN UTAMA -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Bar Judul, Filter Kategori & Pencarian -->
        <div class="bg-white rounded-2xl border border-gray-200/80 p-4 mb-6 shadow-2xs space-y-3">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-emerald-950">Daftar Kategori Galeri KKN</h2>
                    <p class="text-xs text-gray-500">Pilih kategori untuk melihat seluruh dokumentasi kegiatan.</p>
                </div>

                <div class="w-full md:w-72 relative flex-shrink-0">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kategori galeri..."
                        class="w-full pl-9 pr-3.5 py-2 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm transition-all">
                </div>
            </div>

            @if ($allCategories->count() > 0)
                <div class="flex flex-wrap items-center gap-1.5 pt-2.5 border-t border-gray-100">
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mr-1">Kategori:</span>
                    <button wire:click="$set('filterCategory', '')" type="button"
                        class="px-3.5 py-1 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $filterCategory === '' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-gray-50 text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                        Semua
                    </button>
                    @foreach ($allCategories as $cat)
                        <button wire:click="$set('filterCategory', '{{ $cat->id }}')" type="button"
                            class="px-3.5 py-1 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ (string) $filterCategory === (string) $cat->id ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-gray-50 text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Grid Kategori Galeri -->
        <div data-pagination-section class="scroll-mt-24">
        @if ($categories->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach ($categories as $category)
                    @php
                        $coverPath = $category->cover_image ?: optional($category->activeGalleries->first())->image_path;
                    @endphp
                    <a href="{{ route('kkn.galeri.detail', $category->id) }}" wire:navigate
                        class="group bg-white rounded-2xl overflow-hidden border border-gray-200/90 shadow-2xs hover:shadow-xl hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-300 flex flex-col">

                        <!-- Area Cover / Logo Kategori (Tampil utuh tanpa terpotong) -->
                        <div
                            class="relative p-6 flex items-center justify-center h-44 bg-gradient-to-br from-emerald-50/50 via-white to-gray-50/50 border-b border-emerald-100/60 overflow-hidden">
                            <div
                                class="absolute inset-0 bg-[radial-gradient(circle_at_50%_40%,rgba(16,185,129,0.06),transparent_70%)]">
                            </div>

                            @if ($coverPath)
                                <div class="relative w-full h-full flex items-center justify-center px-4">
                                    <img src="{{ Storage::url($coverPath) }}" alt="{{ $category->name }}"
                                        loading="lazy" decoding="async"
                                        class="max-w-full max-h-full w-auto h-auto object-contain group-hover:scale-105 transition-transform duration-300 drop-shadow-xs">
                                </div>
                            @else
                                <div
                                    class="relative w-20 h-20 bg-emerald-100/60 rounded-2xl flex items-center justify-center text-emerald-600 group-hover:scale-105 transition-transform duration-300">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif

                            <!-- Jumlah Foto (Kanan Bawah) -->
                            <span
                                class="absolute bottom-2.5 right-2.5 z-10 inline-flex items-center gap-1 bg-emerald-950/85 text-white text-[10px] font-semibold px-2.5 py-0.5 rounded-full shadow-xs backdrop-blur-xs">
                                <svg class="w-3 h-3 text-yellow-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ $category->active_galleries_count }} Foto
                            </span>
                        </div>

                        <!-- Nama Kategori -->
                        <div class="p-4 flex-grow flex flex-col justify-between gap-2">
                            <h3
                                class="text-base font-bold text-gray-900 leading-snug line-clamp-2 group-hover:text-emerald-700 transition-colors">
                                {{ $category->name }}
                            </h3>

                            <div class="flex items-center justify-end pt-2 border-t border-gray-100 text-xs">
                                <span
                                    class="inline-flex items-center gap-1 font-semibold text-emerald-700 group-hover:gap-1.5 transition-all">
                                    Lihat Galeri
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($categories->hasPages())
                <div class="mt-10">
                    {{ $categories->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                <svg class="mx-auto h-10 w-10 text-gray-400 mb-3" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                <h3 class="text-base font-bold text-gray-900">Belum ada galeri KKN</h3>
                <p class="mt-1 text-xs text-gray-500">Kategori atau dokumentasi kegiatan belum tersedia.</p>
            </div>
        @endif
        </div>
    </div>
</div>
