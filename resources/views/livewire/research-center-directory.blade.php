<div class="bg-gray-50 min-h-screen">
    <!-- Hero Section -->
    <div class="bg-emerald-800 py-16 text-center text-white border-b border-emerald-700/50 pt-28">
        <div class="max-w-3xl mx-auto px-4">
            <div
                class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/10">
                <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                    </path>
                </svg>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold mb-3">Pusat Riset</h1>
            <p class="text-emerald-100/80 text-base md:text-lg max-w-2xl mx-auto">
                Lima pusat riset unggulan Universitas Islam Lamongan untuk memfasilitasi pemetaan kepakaran, koordinasi
                penelitian, dan penguatan luaran riset.
            </p>
        </div>
    </div>

    <!-- Grid Pusat Riset -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($centers as $center)
                <a href="{{ route('pusat-riset.detail', $center->slug) }}" wire:navigate
                    class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-emerald-300 transition-all duration-300 flex flex-col group p-6">

                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                            @svg($center->icon ?? 'heroicon-o-beaker', 'w-6 h-6')
                        </div>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                            {{ $center->members_count }} Anggota
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-emerald-700 transition-colors">
                        {{ $center->acronym }} - {{ $center->name }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-6 line-clamp-3 flex-1">
                        {{ $center->description ?? 'Deskripsi belum tersedia.' }}
                    </p>

                    <div
                        class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm group-hover:gap-2.5 transition-all">
                        Lihat Struktur Organisasi
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </div>
                </a>
            @empty
                <div
                    class="col-span-full text-center py-20 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    Data pusat riset belum tersedia.
                </div>
            @endforelse
        </div>
    </div>
</div>
