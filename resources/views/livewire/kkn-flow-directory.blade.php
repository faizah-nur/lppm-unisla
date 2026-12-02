@section('title', 'Alur & Skema KKN - litbangpemas')

<div class="bg-gray-50 min-h-screen">
    <!-- 1. HERO SECTION -->
    <div
        class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 pt-32 pb-20 text-center text-white border-b border-emerald-800/50 overflow-hidden">
        <!-- Ornamen Dekoratif Latar Belakang -->
        <div class="absolute inset-0 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(circle at 20% 30%, rgba(250,204,21,.35), transparent 40%), radial-gradient(circle at 80% 70%, rgba(16,185,129,.35), transparent 45%);">
        </div>
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.04)_1px,transparent_1px)] bg-[size:48px_48px] pointer-events-none">
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Ikon Hero -->
            <div
                class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-white/15 backdrop-blur-sm shadow-inner">
                <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                    </path>
                </svg>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4">
                Alur & Skema <span
                    class="bg-gradient-to-r from-yellow-300 to-emerald-300 bg-clip-text text-transparent">KKN</span>
            </h1>

            <!-- Deskripsi -->
            <p class="text-emerald-100/80 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Panduan lengkap tahapan pendaftaran, pilihan skema pelaksanaan, jadwal, serta persyaratan Kuliah Kerja
                Nyata (KKN) Universitas Islam Lamongan.
            </p>
        </div>
    </div>

    <!-- 2. KONTEN UTAMA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header & Filter Tahun -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-emerald-950">Daftar Alur & Skema Program</h2>
                <p class="text-sm text-gray-500 mt-0.5">Pilih skema KKN untuk melihat detail persyaratan, jadwal, dan
                    panduan.</p>
            </div>

            @if ($availableYears->count() > 0)
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mr-1">Tahun:</span>
                    <button wire:click="setYear('')"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $selectedYear === '' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                        Semua
                    </button>
                    @foreach ($availableYears as $year)
                        <button wire:click="setYear('{{ $year }}')"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition-all border cursor-pointer {{ $selectedYear == $year ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-emerald-300 hover:text-emerald-700' }}">
                            {{ $year }}
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KIRI: Daftar Alur (Card Grid) -->
            <div class="lg:col-span-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($flows as $flow)
                        <div
                            class="bg-white rounded-2xl shadow-xs hover:shadow-xl hover:border-emerald-300 hover:-translate-y-0.5 transition-all duration-300 border border-gray-200/90 overflow-hidden flex flex-col group">

                            <!-- Gambar Alur -->
                            <a href="{{ route('kkn.alur.detail', $flow->id) }}" wire:navigate
                                class="aspect-[16/10] bg-gray-100 relative overflow-hidden block">
                                @if ($flow->images && count($flow->images) > 0)
                                    @php
                                        $firstImage = collect($flow->images)->first();
                                        $cover = is_array($firstImage) ? ($firstImage['path'] ?? null) : $firstImage;
                                    @endphp
                                    @if ($cover)
                                        <img src="{{ Storage::url($cover) }}" alt="{{ $flow->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @endif
                                @else
                                    <div class="flex flex-col items-center justify-center h-full text-gray-400">
                                        <svg class="w-10 h-10 mb-1.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        <span class="text-xs font-medium">Preview Gambar</span>
                                    </div>
                                @endif

                                <!-- Badge Tahun & Skema (Kiri Atas) -->
                                <div
                                    class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-emerald-900 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-emerald-100 shadow-xs uppercase tracking-wider">
                                    {{ $flow->year }}
                                </div>

                                <!-- Badge Status Pendaftaran (Kanan Atas) -->
                                @if ($flow->registration_status === 'Buka')
                                    <span
                                        class="absolute top-3 right-3 inline-flex items-center gap-1.5 bg-emerald-600/95 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-xs uppercase tracking-wider">
                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-300 animate-pulse"></span>
                                        Dibuka
                                    </span>
                                @elseif ($flow->registration_status === 'Tutup')
                                    <span
                                        class="absolute top-3 right-3 bg-slate-800/90 backdrop-blur-sm text-gray-100 text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-xs uppercase tracking-wider">
                                        Ditutup
                                    </span>
                                @else
                                    <span
                                        class="absolute top-3 right-3 bg-amber-500/95 backdrop-blur-sm text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-xs uppercase tracking-wider">
                                        Belum Dibuka
                                    </span>
                                @endif

                                <!-- Jumlah Gambar -->
                                @if ($flow->images && count($flow->images) > 1)
                                    <span
                                        class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1 bg-gray-900/75 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg backdrop-blur-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        {{ count($flow->images) }}
                                    </span>
                                @endif
                            </a>

                            <!-- Info Konten -->
                            <div class="p-5 flex-grow flex flex-col">
                                <div class="text-[11px] text-emerald-700 font-bold mb-1.5 uppercase tracking-wider">
                                    {{ $flow->scheme_name }}
                                </div>

                                <a href="{{ route('kkn.alur.detail', $flow->id) }}" wire:navigate>
                                    <h3
                                        class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 leading-snug group-hover:text-emerald-700 transition-colors">
                                        {{ $flow->title }}
                                    </h3>
                                </a>

                                <p class="text-sm text-gray-500 line-clamp-2 leading-relaxed mb-4">
                                    {{ Str::limit(strip_tags($flow->description), 100) }}
                                </p>

                                @if ($flow->duration || $flow->location)
                                    <div class="flex flex-wrap items-center gap-2 mb-4">
                                        @if ($flow->duration)
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                {{ $flow->duration }}
                                            </span>
                                        @endif
                                        @if ($flow->location)
                                            <span
                                                class="inline-flex items-center gap-1 text-[11px] font-medium text-gray-600 bg-gray-100 px-2.5 py-1 rounded-md">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                    </path>
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                </svg>
                                                {{ $flow->location }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div
                                    class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
                                    <span class="text-xs font-medium text-gray-400">
                                        {{ \Carbon\Carbon::parse($flow->updated_date ?? $flow->created_at)->translatedFormat('d M Y') }}
                                    </span>
                                    <a href="{{ route('kkn.alur.detail', $flow->id) }}" wire:navigate
                                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-700 hover:text-emerald-800 transition-all group-hover:gap-2.5">
                                        Lihat Detail
                                        <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div
                            class="md:col-span-2 text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                </path>
                            </svg>
                            <h3 class="text-base font-bold text-gray-900">Belum ada data alur & skema KKN</h3>
                            <p class="text-sm text-gray-500 mt-1">Data untuk periode tahun yang dipilih belum tersedia.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- KANAN: Widget Status Pendaftaran (Hanya Tahun Aktif) -->
            <div class="lg:col-span-4 lg:sticky lg:top-24">
                <div class="bg-white rounded-2xl border border-gray-200/90 shadow-xs p-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3.5">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="font-bold text-gray-900 text-base">Status Pendaftaran</h3>
                        </div>
                        @if ($activeYear)
                            <span
                                class="text-xs font-bold bg-emerald-50 text-emerald-800 px-2.5 py-1 rounded-lg border border-emerald-200">
                                Periode {{ $activeYear }}
                            </span>
                        @endif
                    </div>

                    @forelse ($statusFlows as $flow)
                        @if ($flow->registration_status === 'Buka')
                            <div
                                class="relative bg-gradient-to-br from-emerald-600 to-teal-700 rounded-2xl p-5 text-white shadow-md overflow-hidden border border-emerald-500/40">
                                <div
                                    class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full blur-xl pointer-events-none">
                                </div>
                                <div class="relative">
                                    <div class="flex items-center justify-between gap-2 mb-3">
                                        <span
                                            class="inline-flex items-center gap-1.5 bg-white/15 backdrop-blur-xs text-yellow-300 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider border border-white/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-300 animate-pulse"></span>
                                            Sedang Dibuka
                                        </span>
                                        <span class="text-xs font-semibold text-emerald-100">{{ $flow->year }}</span>
                                    </div>

                                    <h4 class="font-bold text-base leading-snug mb-1.5">
                                        {{ $flow->scheme_name }}
                                    </h4>
                                    <p class="text-xs text-emerald-100/90 leading-relaxed mb-4">
                                        Pendaftaran tahun {{ $flow->year }} sedang berlangsung. Segera lengkapi berkas
                                        persyaratan Anda.
                                    </p>

                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($flow->registration_url)
                                            <a href="{{ $flow->registration_url }}" target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center justify-center gap-1.5 flex-1 bg-white hover:bg-yellow-300 text-emerald-900 font-bold text-xs py-2.5 px-4 rounded-xl transition-colors shadow-xs">
                                                <span>Daftar Sekarang</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                                    </path>
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('kkn.alur.detail', $flow->id) }}" wire:navigate
                                            class="inline-flex items-center justify-center gap-1 bg-white/15 hover:bg-white/25 text-white font-semibold text-xs py-2.5 px-3.5 rounded-xl border border-white/20 transition-colors {{ $flow->registration_url ? '' : 'w-full' }}">
                                            Detail Alur
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @elseif ($flow->registration_status === 'Tutup')
                            <div
                                class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-5 text-white shadow-xs border border-slate-700/60">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-white/10 text-gray-200 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Ditutup
                                    </span>
                                    <span class="text-xs font-semibold text-gray-400">{{ $flow->year }}</span>
                                </div>
                                <h4 class="font-bold text-base leading-snug mb-1">
                                    {{ $flow->scheme_name }}
                                </h4>
                                <p class="text-xs text-gray-300/90 leading-relaxed">
                                    Pendaftaran tahun {{ $flow->year }} telah ditutup. Nantikan pengumuman periode
                                    berikutnya.
                                </p>
                            </div>
                        @else
                            <div
                                class="bg-gradient-to-br from-amber-50 to-orange-50/70 rounded-2xl p-5 text-amber-950 border border-amber-200/80">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider border border-amber-200">
                                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Belum Dibuka
                                    </span>
                                    <span class="text-xs font-semibold text-amber-700">{{ $flow->year }}</span>
                                </div>
                                <h4 class="font-bold text-base leading-snug mb-1">
                                    {{ $flow->scheme_name }}
                                </h4>
                                <p class="text-xs text-amber-800/90 leading-relaxed">
                                    Pendaftaran tahun {{ $flow->year }} belum dimulai. Pantau informasi terbaru secara
                                    berkala.
                                </p>
                            </div>
                        @endif
                    @empty
                        <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
                            <p class="text-xs text-gray-500">Belum ada status pendaftaran untuk periode aktif.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
