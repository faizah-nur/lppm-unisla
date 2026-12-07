@extends('layouts.app')

@section('title', 'Beranda - litbangpemas')

@section('content')
    @php
        $researcherCount = \App\Models\SintaResearcher::count();
        $researchGrantCount = \App\Models\Grant::where('kategori_kegiatan', 'Penelitian')->count();
        $communityGrantCount = \App\Models\Grant::where('kategori_kegiatan', 'Pengabdian')->count();
        $grantCount = $researchGrantCount + $communityGrantCount;

        $journalCount = \App\Models\Journal::where('is_active', true)->count();
        $bookCount = \App\Models\Book::count();
        $hkiCount = \App\Models\Hki::count();
        $publicationCount = $journalCount + $bookCount + $hkiCount;

        $partnerCount = \App\Models\Partner::count();
        $productCount = \App\Models\Product::where('is_active', true)->count();
        $kknFlowCount = \App\Models\KknFlow::where('is_active', true)->count();
        $kknGalleryCount = \App\Models\KknGallery::where('is_active', true)->count();
        $serviceCount = \App\Models\Service::count();

        $latestProducts = \App\Models\Product::where('is_active', true)
            ->latest('creation_date')
            ->take(3)
            ->get();

        $featuredPartners = \App\Models\Partner::withCount('documents')
            ->orderByDesc('documents_count')
            ->take(8)
            ->get();
    @endphp

    <!-- 1. HERO SLIDER (Dinamis via Livewire) -->
    <livewire:hero-slider />

    <!-- 2. STATISTIK CARD (Dinamis dari Database) -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-15 relative z-20">
        <div
            class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl shadow-emerald-900/5 border border-emerald-100/60 p-6 sm:p-8 grid grid-cols-2 md:grid-cols-4 gap-6 sm:gap-8">
            <!-- Card 1: Peneliti SINTA -->
            <a href="{{ route('peneliti.index') }}" class="group text-center block">
                <div
                    class="mx-auto mb-3 w-12 h-12 flex items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-emerald-950 group-hover:text-emerald-700 transition-colors">
                    {{ number_format($researcherCount) }}
                </h3>
                <p class="text-[11px] sm:text-xs font-semibold text-gray-500 tracking-wider uppercase mt-1">
                    Peneliti SINTA
                </p>
            </a>

            <!-- Card 2: Riset & Pengabdian -->
            <a href="{{ route('penelitian.internal') }}" wire:navigate class="group text-center block md:border-l md:border-emerald-100/70">
                <div
                    class="mx-auto mb-3 w-12 h-12 flex items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-emerald-950 group-hover:text-emerald-700 transition-colors">
                    {{ number_format($grantCount) }}
                </h3>
                <p class="text-[11px] sm:text-xs font-semibold text-gray-500 tracking-wider uppercase mt-1">
                    Riset &amp; Pengabdian
                </p>
            </a>

            <!-- Card 3: Publikasi & HKI -->
            <a href="{{ route('publikasi.jurnal') }}" wire:navigate class="group text-center block md:border-l md:border-emerald-100/70">
                <div
                    class="mx-auto mb-3 w-12 h-12 flex items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-emerald-950 group-hover:text-emerald-700 transition-colors">
                    {{ number_format($publicationCount) }}
                </h3>
                <p class="text-[11px] sm:text-xs font-semibold text-gray-500 tracking-wider uppercase mt-1">
                    Publikasi &amp; HKI
                </p>
            </a>

            <!-- Card 4: Mitra Kerjasama -->
            <a href="{{ route('kerjasama.directory') }}" wire:navigate class="group text-center block md:border-l md:border-emerald-100/70">
                <div
                    class="mx-auto mb-3 w-12 h-12 flex items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-emerald-950 group-hover:text-emerald-700 transition-colors">
                    {{ number_format($partnerCount) }}
                </h3>
                <p class="text-[11px] sm:text-xs font-semibold text-gray-500 tracking-wider uppercase mt-1">
                    Mitra Kerjasama
                </p>
            </a>
        </div>
    </div>

    {{-- SECTION EVENT --}}
    <livewire:event-list />

    <!-- 3. INFORMASI KEGIATAN -->
    <section id="informasi" class="max-w-7xl mx-auto pt-24 pb-12 px-4 sm:px-6 lg:px-8 scroll-mt-20">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-emerald-600 mb-3">Kabar &
                Agenda</span>
            <h2 class="text-3xl md:text-4xl font-bold text-emerald-950 mb-4">Informasi Kegiatan</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kumpulan informasi kegiatan, acara, dan dokumentasi litbangpemas.</p>
        </div>

        @php
            $informations = \App\Models\Information::orderBy('published_at', 'desc')->get();
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($informations as $info)
                <div
                    class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-emerald-200 transition-all duration-300 flex flex-col group">

                    <!-- Bagian Atas: Gambar / YouTube -->
                    <a href="{{ route('informasi.detail', $info->id) }}" wire:navigate
                        class="block aspect-[16/10] bg-gray-100 overflow-hidden relative cursor-pointer">
                        @if ($info->youtube_url)
                            <!-- Tampilkan Thumbnail YouTube -->
                            @php
                                preg_match(
                                    '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
                                    $info->youtube_url,
                                    $match,
                                );
                                $youtubeId = $match[1] ?? null;
                            @endphp

                            @if ($youtubeId)
                                <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                                    alt="{{ $info->title }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <!-- Ikon Play -->
                                <div
                                    class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-colors">
                                    <div
                                        class="w-14 h-14 bg-white/90 rounded-full flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-emerald-600 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M8 5v14l11-7z" />
                                        </svg>
                                    </div>
                                </div>
                            @endif
                        @elseif($info->image)
                            <!-- Tampilkan Gambar Upload -->
                            <img src="{{ Storage::url($info->image) }}" alt="{{ $info->title }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <!-- Placeholder -->
                            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">No
                                Image</div>
                        @endif
                    </a>

                    <!-- Bagian Bawah: Teks -->
                    <div class="p-6 flex-1 flex flex-col">
                        <!-- Tanggal -->
                        <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            {{ \Carbon\Carbon::parse($info->published_at)->format('Y-m-d') }}
                        </div>

                        <!-- Judul -->
                        <h3
                            class="text-xl font-bold text-gray-900 mb-3 leading-snug group-hover:text-emerald-700 transition-colors">
                            {{ $info->title }}
                        </h3>

                        <!-- Cuplikan Konten -->
                        <p class="text-gray-600 text-sm mb-6 line-clamp-3">
                            {{ Str::limit(strip_tags($info->content), 120) }}
                        </p>

                        <!-- Tombol Baca -->
                        <a href="{{ route('informasi.detail', $info->id) }}" wire:navigate
                            class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm hover:text-emerald-800 transition-colors">
                            Baca Selengkapnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full text-center py-20 text-gray-500 bg-white rounded-2xl border border-dashed border-gray-300">
                    Belum ada informasi kegiatan yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- 4. EKOSISTEM & DIREKTORI LAYANAN LPPM -->
    <section class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-emerald-600 mb-3">
                Portal Terpadu
            </span>
            <h2 class="text-3xl md:text-4xl font-bold text-emerald-950 mb-4">Direktori &amp; Layanan LPPM</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Akses cepat ke basis data penelitian, pengabdian kepada masyarakat, publikasi ilmiah, produk inovasi, KKN, serta dokumen layanan resmi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Hibah Penelitian -->
            <a href="{{ route('penelitian.internal') }}" wire:navigate
                class="bg-white p-7 rounded-3xl shadow-sm border border-emerald-100/80 hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="inline-flex items-center justify-center p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        {{ number_format($researchGrantCount) }} Judul
                    </span>
                </div>
                <h3 class="text-xl font-bold text-emerald-950 mb-2 group-hover:text-emerald-700 transition-colors">
                    Hibah Penelitian
                </h3>
                <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                    Rekapitulasi hibah penelitian internal, eksternal dalam negeri, dan kolaborasi internasional dosen UNISLA.
                </p>
                <span class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm group-hover:gap-2.5 transition-all">
                    Jelajahi Penelitian
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </span>
            </a>

            <!-- Pengabdian Masyarakat -->
            <a href="{{ route('pengabdian.internal') }}" wire:navigate
                class="bg-white p-7 rounded-3xl shadow-sm border border-emerald-100/80 hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="inline-flex items-center justify-center p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        {{ number_format($communityGrantCount) }} Judul
                    </span>
                </div>
                <h3 class="text-xl font-bold text-emerald-950 mb-2 group-hover:text-emerald-700 transition-colors">
                    Pengabdian Masyarakat
                </h3>
                <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                    Program pemberdayaan dan implementasi iptek kepada masyarakat mitra berbasis skema internal maupun eksternal.
                </p>
                <span class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm group-hover:gap-2.5 transition-all">
                    Jelajahi Pengabdian
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </span>
            </a>

            <!-- Jurnal, HKI & Buku -->
            <div
                class="bg-white p-7 rounded-3xl shadow-sm border border-emerald-100/80 hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="inline-flex items-center justify-center p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        {{ number_format($publicationCount) }} Karya
                    </span>
                </div>
                <h3 class="text-xl font-bold text-emerald-950 mb-2">
                    Publikasi &amp; Kekayaan Intelektual
                </h3>
                <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                    {{ number_format($journalCount) }} Jurnal Aktif &middot; {{ number_format($hkiCount) }} HKI &middot; {{ number_format($bookCount) }} Buku ber-ISBN terbitan sivitas akademika.
                </p>
                <div class="mt-auto flex flex-wrap gap-2">
                    <a href="{{ route('publikasi.jurnal') }}" wire:navigate
                        class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white transition-colors">
                        Jurnal
                    </a>
                    <a href="{{ route('publikasi.hki') }}" wire:navigate
                        class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white transition-colors">
                        HKI
                    </a>
                    <a href="{{ route('publikasi.buku') }}" wire:navigate
                        class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white transition-colors">
                        Buku
                    </a>
                </div>
            </div>

            <!-- Produk & Jasa Inovasi -->
            <a href="{{ route('produk.directory') }}" wire:navigate
                class="bg-white p-7 rounded-3xl shadow-sm border border-emerald-100/80 hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="inline-flex items-center justify-center p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        {{ number_format($productCount) }} Produk
                    </span>
                </div>
                <h3 class="text-xl font-bold text-emerald-950 mb-2 group-hover:text-emerald-700 transition-colors">
                    Produk &amp; Jasa Inovasi
                </h3>
                <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                    Karya hilirisasi riset, teknologi tepat guna, dan layanan keahlian dosen serta mahasiswa yang siap dimanfaatkan.
                </p>
                <span class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm group-hover:gap-2.5 transition-all">
                    Lihat Produk &amp; Jasa
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </span>
            </a>

            <!-- Program KKN -->
            <a href="{{ route('kkn.alur') }}" wire:navigate
                class="bg-white p-7 rounded-3xl shadow-sm border border-emerald-100/80 hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="inline-flex items-center justify-center p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        {{ number_format($kknFlowCount) }} Skema &middot; {{ number_format($kknGalleryCount) }} Galeri
                    </span>
                </div>
                <h3 class="text-xl font-bold text-emerald-950 mb-2 group-hover:text-emerald-700 transition-colors">
                    Kuliah Kerja Nyata (KKN)
                </h3>
                <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                    Informasi alur pendaftaran, skema kegiatan, berita terbaru, dan dokumentasi pengabdian mahasiswa di lapangan.
                </p>
                <span class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm group-hover:gap-2.5 transition-all">
                    Akses Portal KKN
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </span>
            </a>

            <!-- Layanan & Unduhan -->
            <a href="{{ route('layanan') }}" wire:navigate
                class="bg-white p-7 rounded-3xl shadow-sm border border-emerald-100/80 hover:shadow-lg hover:border-emerald-300 transition-all duration-300 group flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div
                        class="inline-flex items-center justify-center p-3 bg-emerald-50 rounded-2xl text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">
                        {{ number_format($serviceCount) }} Dokumen
                    </span>
                </div>
                <h3 class="text-xl font-bold text-emerald-950 mb-2 group-hover:text-emerald-700 transition-colors">
                    Layanan &amp; Unduhan
                </h3>
                <p class="text-gray-600 text-sm mb-5 leading-relaxed">
                    Pusat unduhan dokumen panduan, RENSTRA, formulir pengajuan, serta layanan administrasi riset &amp; pengabdian.
                </p>
                <span class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm group-hover:gap-2.5 transition-all">
                    Buka Pusat Unduhan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </span>
            </a>
        </div>
    </section>

    <!-- 5. PRODUK & INOVASI TERBARU (Dinamis jika ada data) -->
    @if ($latestProducts->isNotEmpty())
        <section class="max-w-7xl mx-auto pb-16 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-emerald-600 mb-2">
                        Inovasi &amp; Hilirisasi
                    </span>
                    <h2 class="text-3xl font-bold text-emerald-950">Produk &amp; Jasa Terbaru</h2>
                </div>
                <a href="{{ route('produk.directory') }}" wire:navigate
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">
                    Lihat Semua Produk
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($latestProducts as $product)
                    <div
                        class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-emerald-200 transition-all duration-300 flex flex-col group">
                        <a href="{{ route('produk.detail', $product->id) }}" wire:navigate
                            class="block aspect-[4/3] bg-gray-100 overflow-hidden relative">
                            @if ($product->cover_image)
                                <img src="{{ Storage::url($product->cover_image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-emerald-50 text-emerald-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </div>
                            @endif
                            @if ($product->category)
                                <span
                                    class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-emerald-100 uppercase tracking-wider shadow-sm">
                                    {{ $product->category }}
                                </span>
                            @endif
                        </a>

                        <div class="p-6 flex-1 flex flex-col">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-emerald-700 transition-colors">
                                {{ $product->name }}
                            </h3>
                            @if ($product->creator)
                                <p class="text-xs text-gray-500 mb-3 truncate">Oleh: {{ $product->creator }}</p>
                            @endif
                            <p class="text-gray-600 text-sm mb-5 line-clamp-2">
                                {{ Str::limit(strip_tags($product->description), 100) }}
                            </p>
                            <a href="{{ route('produk.detail', $product->id) }}" wire:navigate
                                class="mt-auto inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm hover:text-emerald-800 transition-colors">
                                Detail Produk
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- 6. MITRA KERJASAMA STRATEGIS -->
    <section class="max-w-7xl mx-auto pb-20 px-4 sm:px-6 lg:px-8">
        <div
            class="bg-white rounded-3xl border border-emerald-100/80 shadow-sm p-8 sm:p-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-emerald-600 mb-2">
                        Kolaborasi Eksternal
                    </span>
                    <h2 class="text-2xl md:text-3xl font-bold text-emerald-950">Mitra Kerjasama</h2>
                </div>
                <a href="{{ route('kerjasama.directory') }}" wire:navigate
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition-colors shrink-0">
                    Direktori Kerjasama
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            @if ($featuredPartners->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach ($featuredPartners as $partner)
                        <a href="{{ route('kerjasama.directory') }}" wire:navigate
                            class="p-4 rounded-2xl bg-gray-50/80 hover:bg-emerald-50/70 border border-gray-100 hover:border-emerald-200 transition-all flex flex-col items-center justify-center text-center group">
                            @if ($partner->logo_path)
                                <img src="{{ Storage::url($partner->logo_path) }}" alt="{{ $partner->name }}"
                                    class="h-12 w-auto object-contain mb-3 transition-transform duration-300 group-hover:scale-105">
                            @else
                                <div
                                    class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center mb-3 text-sm">
                                    {{ Str::upper(Str::substr($partner->name, 0, 2)) }}
                                </div>
                            @endif
                            <p class="text-xs font-semibold text-gray-800 line-clamp-2">{{ $partner->name }}</p>
                            <span class="text-[11px] text-gray-500 mt-1">{{ $partner->documents_count }} Dokumen</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div
                    class="text-center py-10 text-gray-500 bg-gray-50/80 rounded-2xl border border-dashed border-gray-200">
                    Data mitra kerjasama akan ditampilkan otomatis setelah ditambahkan di panel admin.
                </div>
            @endif
        </div>
    </section>
@endsection
