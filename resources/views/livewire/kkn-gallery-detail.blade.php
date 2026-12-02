@section('title', $categoryName . ' - Galeri KKN')

@php
    $modalItems = $items->getCollection()->map(fn ($item) => [
        'id' => $item->id,
        'title' => $item->title,
        'year' => $item->year,
        'category' => $categoryName,
        'description' => $item->description,
        'url' => Storage::url($item->image_path),
    ])->values()->all();
@endphp

<div class="pt-24 pb-12 bg-gray-50 min-h-screen" x-data="{
    isOpen: false,
    items: [],
    activeIndex: 0,
    openPreview(index) {
        try {
            this.items = JSON.parse(this.$refs.detailGrid?.dataset.items || '[]');
        } catch (e) {
            this.items = [];
        }
        this.activeIndex = index;
        this.isOpen = this.items.length > 0;
    },
    close() {
        this.isOpen = false;
    },
    prev() {
        if (this.items.length > 1) {
            this.activeIndex = (this.activeIndex - 1 + this.items.length) % this.items.length;
        }
    },
    next() {
        if (this.items.length > 1) {
            this.activeIndex = (this.activeIndex + 1) % this.items.length;
        }
    },
    get current() {
        return this.items[this.activeIndex] || null;
    }
}" @keydown.escape.window="close()"
    @keydown.left.window="if (isOpen) prev()"
    @keydown.right.window="if (isOpen) next()">

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb & Kembali -->
        <div class="flex items-center justify-between mb-5">
            <nav class="flex text-xs sm:text-sm text-gray-500" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-2">
                    <li class="inline-flex items-center">
                        <a href="{{ route('kkn.galeri') }}" wire:navigate
                            class="hover:text-emerald-600 transition-colors inline-flex items-center gap-1.5 font-medium">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            Galeri KKN
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-800 font-semibold truncate max-w-[200px] sm:max-w-xs">{{ $categoryName }}</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <a href="{{ route('kkn.galeri') }}" wire:navigate
                class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
        </div>

        <!-- Compact Category Header -->
        <div
            class="bg-gradient-to-r from-emerald-950 via-emerald-900 to-emerald-800 rounded-2xl p-6 mb-6 text-white shadow-sm border border-emerald-800/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span
                    class="inline-block bg-white/15 text-yellow-300 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider mb-2 border border-white/15">
                    Kategori Galeri
                </span>
                <h1 class="text-xl md:text-2xl font-extrabold leading-tight">{{ $categoryName }}</h1>
                <p class="text-xs text-emerald-100/80 mt-1">Klik gambar untuk membuka pratinjau penuh dan membaca
                    deskripsi kegiatan.</p>
            </div>
            <div class="shrink-0 flex items-center gap-2">
                <span
                    class="bg-white/10 backdrop-blur-xs border border-white/15 text-white text-xs font-bold px-3.5 py-2 rounded-xl">
                    {{ $items->total() }} Dokumentasi
                </span>
            </div>
        </div>

        <!-- Filter Tahun & Search (1 Baris Compact) -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-6">
            <div class="flex flex-wrap items-center gap-1.5">
                @if ($years->count() > 0)
                    <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mr-1">Tahun:</span>
                    <button wire:click="$set('filterYear', '')"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $filterYear === '' ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                        Semua
                    </button>
                    @foreach ($years as $year)
                        <button wire:click="$set('filterYear', '{{ $year }}')"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ (string) $filterYear === (string) $year ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                            {{ $year }}
                        </button>
                    @endforeach
                @endif
            </div>

            <div class="w-full md:w-72 relative flex-shrink-0">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari kegiatan..."
                    class="w-full pl-9 pr-3.5 py-2 bg-white border border-gray-200 rounded-xl shadow-2xs focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-xs sm:text-sm transition-all">
            </div>
        </div>

        <!-- Grid Foto (Hanya Gambar, Judul, dan Tahun) -->
        @if ($items->count() > 0)
            <div x-ref="detailGrid" data-items="{{ json_encode($modalItems) }}"
                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($items as $item)
                    <button type="button" @click="openPreview({{ $loop->index }})"
                        class="group text-left bg-white rounded-2xl overflow-hidden border border-gray-200/90 shadow-2xs hover:shadow-xl hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-300 cursor-pointer flex flex-col focus:outline-none focus:ring-2 focus:ring-emerald-500/40">

                        <!-- Gambar -->
                        <div class="relative aspect-[16/11] w-full bg-gray-100 overflow-hidden">
                            <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-gray-950/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>

                            <span
                                class="absolute top-2.5 right-2.5 bg-white/95 backdrop-blur-xs text-emerald-900 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs border border-emerald-100">
                                {{ $item->year }}
                            </span>

                            <span
                                class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1 bg-gray-900/80 text-white text-[10px] font-medium px-2.5 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition-all duration-300 backdrop-blur-xs">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7">
                                    </path>
                                </svg>
                                Perbesar
                            </span>
                        </div>

                        <!-- Judul & Tahun -->
                        <div class="p-3.5 flex items-start justify-between gap-2 w-full">
                            <h3
                                class="text-sm font-bold text-gray-900 leading-snug line-clamp-2 group-hover:text-emerald-700 transition-colors">
                                {{ $item->title }}
                            </h3>
                            <span class="text-[11px] font-semibold text-gray-400 shrink-0 pt-0.5">
                                {{ $item->year }}
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $items->links() }}
            </div>
        @else
            <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                <p class="text-sm font-semibold text-gray-700">Tidak ada foto pada filter ini.</p>
            </div>
        @endif
    </div>

    <!-- ========================================== -->
    <!-- MODAL PREVIEW GALERI (Gambar + Deskripsi)  -->
    <!-- ========================================== -->
    <div x-show="isOpen" style="display: none;" class="fixed inset-0 z-[999] overflow-y-auto" role="dialog"
        aria-modal="true">
        <div x-show="isOpen" x-transition.opacity @click="close()"
            class="fixed inset-0 bg-gray-950/85 backdrop-blur-sm"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="isOpen" x-transition @click.stop
                class="relative w-full max-w-4xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col lg:flex-row">

                <!-- Tombol Close -->
                <button type="button" @click="close()"
                    class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-700 hover:text-red-600 shadow-md flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Kiri: Gambar Besar -->
                <div
                    class="relative lg:w-3/5 bg-gray-950 flex items-center justify-center p-4 min-h-[40vh] lg:min-h-[60vh]">
                    <template x-if="current">
                        <img :src="current.url" :alt="current.title"
                            class="max-h-[68vh] max-w-full object-contain rounded-xl">
                    </template>

                    <template x-if="items.length > 1">
                        <div>
                            <button type="button" @click="prev()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-800 shadow-lg flex items-center justify-center transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button type="button" @click="next()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-800 shadow-lg flex items-center justify-center transition-all cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Kanan: Judul, Tahun, Kategori & Deskripsi -->
                <div class="lg:w-2/5 p-6 flex flex-col justify-between bg-white">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3 pr-10">
                            <template x-if="current && current.year">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200"
                                    x-text="'Tahun ' + current.year"></span>
                            </template>
                            <template x-if="current && current.category">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200"
                                    x-text="current.category"></span>
                            </template>
                        </div>

                        <h3 class="text-lg md:text-xl font-extrabold text-gray-900 leading-snug mb-3"
                            x-text="current ? current.title : ''"></h3>

                        <div class="border-t border-gray-100 pt-3">
                            <span
                                class="block text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Deskripsi
                                Kegiatan</span>
                            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line"
                                x-text="current && current.description ? current.description : 'Tidak ada deskripsi tambahan untuk dokumentasi kegiatan ini.'">
                            </p>
                        </div>
                    </div>

                    <div class="mt-5 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <template x-if="items.length > 1">
                            <span x-text="'Foto ' + (activeIndex + 1) + ' dari ' + items.length"></span>
                        </template>
                        <button type="button" @click="close()"
                            class="ml-auto font-semibold text-emerald-700 hover:text-emerald-800 cursor-pointer">
                            Tutup Pratinjau
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
