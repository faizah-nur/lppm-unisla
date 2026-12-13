<div>
    <section id="informasi" class="max-w-7xl mx-auto pt-24 pb-12 px-4 sm:px-6 lg:px-8 scroll-mt-20">
        <div class="text-center mb-10">
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-emerald-600 mb-3">Kabar &amp;
                Agenda</span>
            <h2 class="text-3xl md:text-4xl font-bold text-emerald-950 mb-4">Informasi Kegiatan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto mb-6">Kumpulan informasi kegiatan, acara, dan dokumentasi
                litbangpemas.</p>

            <!-- Tombol Lihat Semua -->
            <a href="{{ route('informasi.index', $filterCategory !== '' ? ['kategori' => $filterCategory] : []) }}"
                wire:navigate
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm transition-colors shadow-sm">
                Lihat Semua Informasi
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </a>
        </div>

        <!-- Bar Pencarian & Filter Kategori -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2">
                @if ($categories->count() > 0)
                    <button wire:click="$set('filterCategory', '')" type="button"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $filterCategory === '' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                        Semua Kategori
                    </button>
                    @foreach ($categories as $category)
                        <button wire:click="$set('filterCategory', {{ \Illuminate\Support\Js::from($category) }})"
                            type="button"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $filterCategory === $category ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                            {{ $category }}
                        </button>
                    @endforeach
                @endif
            </div>

            <!-- Input Pencarian -->
            <div class="w-full md:w-72 relative flex-shrink-0">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Cari informasi kegiatan..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl shadow-xs focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-sm transition-all">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($informations as $info)
                <x-information-card :info="$info" wire:key="home-info-{{ $info->id }}" />
            @empty
                <div
                    class="col-span-full text-center py-16 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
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
    </section>
</div>
