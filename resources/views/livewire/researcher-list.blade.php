<div class="bg-slate-50/70 min-h-screen">
    <!-- 1. HERO SECTION -->
    <section
        class="relative overflow-hidden bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 pt-28 pb-20 text-center text-white">
        <!-- Decorative Background -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div
                class="absolute -top-24 left-1/2 -translate-x-1/2 h-72 w-[42rem] rounded-full bg-emerald-400/15 blur-3xl">
            </div>
            <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-teal-300/10 blur-3xl"></div>
            <div class="absolute top-12 -right-16 h-64 w-64 rounded-full bg-amber-300/10 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-3xl mx-auto px-4">
            <div
                class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 backdrop-blur-sm px-3.5 py-1 text-[11px] font-semibold tracking-wide text-emerald-100 mb-5">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                <span>Direktori Peneliti Terindeks SINTA</span>
            </div>

            <div
                class="w-14 h-14 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 border border-white/15 shadow-lg shadow-emerald-950/20">
                <svg class="w-7 h-7 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                    </path>
                </svg>
            </div>

            <h1 class="text-3xl md:text-4xl font-extrabold mb-3 tracking-tight text-white">
                Daftar Peneliti
            </h1>
            <p class="text-emerald-100/85 text-sm md:text-base max-w-xl mx-auto leading-relaxed">
                Profil dosen dan peneliti Universitas Islam Lamongan yang terindeks pada portal SINTA beserta capaian
                skor dan H-Index.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20 pb-20">

        <!-- 2. KARTU STATISTIK -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">
            <!-- Total Peneliti -->
            <div
                class="group bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm shadow-slate-900/5 hover:shadow-md hover:border-emerald-200 transition-all duration-200 flex items-center gap-3.5 sm:gap-4">
                <div
                    class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 ring-1 ring-emerald-100 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums leading-tight">
                        {{ number_format($totalResearchers) }}</h3>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5 truncate">Total
                        Peneliti</p>
                </div>
            </div>

            <!-- Scopus -->
            <div
                class="group bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm shadow-slate-900/5 hover:shadow-md hover:border-orange-200 transition-all duration-200 flex items-center gap-3.5 sm:gap-4">
                <div
                    class="w-11 h-11 rounded-xl bg-orange-50 text-orange-500 flex items-center justify-center shrink-0 ring-1 ring-orange-100 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums leading-tight">
                        {{ number_format($totalScopus) }}</h3>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5 truncate">Punya
                        Scopus</p>
                </div>
            </div>

            <!-- GScholar -->
            <div
                class="group bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm shadow-slate-900/5 hover:shadow-md hover:border-sky-200 transition-all duration-200 flex items-center gap-3.5 sm:gap-4">
                <div
                    class="w-11 h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 ring-1 ring-sky-100 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums leading-tight">
                        {{ number_format($totalGS) }}</h3>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5 truncate">Punya
                        GScholar</p>
                </div>
            </div>

            <!-- Rata-rata Skor -->
            <div
                class="group bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm shadow-slate-900/5 hover:shadow-md hover:border-amber-200 transition-all duration-200 flex items-center gap-3.5 sm:gap-4">
                <div
                    class="w-11 h-11 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 ring-1 ring-amber-100 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z">
                        </path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums leading-tight">
                        {{ number_format($avgSintaScore) }}</h3>
                    <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mt-0.5 truncate">
                        Rata-rata Score</p>
                </div>
            </div>
        </div>

        <!-- 3. TOOLBAR PENCARIAN & FILTER -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm shadow-slate-900/5 p-4 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <h2 class="text-lg font-bold text-slate-900">Profil Peneliti</h2>
                    <span
                        class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200/70 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 tabular-nums">
                        {{ number_format($researchers->total()) }} hasil
                    </span>
                    @if (filled($search) || filled($studyProgram) || $sortBy !== 'score_3yr')
                        <button type="button" wire:click="resetFilters"
                            class="text-xs font-semibold text-slate-500 hover:text-emerald-700 underline underline-offset-2 transition-colors ml-1">
                            Reset
                        </button>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto">
                    <!-- Search -->
                    <div class="relative flex-1 sm:w-64 lg:w-72">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input wire:model.live.debounce.300ms="search" type="text"
                            class="block w-full pl-9 pr-8 py-2.5 border border-slate-200 rounded-xl bg-slate-50/70 text-slate-800 placeholder-slate-400 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all"
                            placeholder="Cari nama, prodi, atau ID...">
                        @if (filled($search))
                            <button type="button" wire:click="$set('search', '')"
                                class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600"
                                aria-label="Hapus pencarian">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        @endif
                    </div>

                    <!-- Filter Prodi -->
                    @if ($studyPrograms->isNotEmpty())
                        <select wire:model.live="studyProgram"
                            class="sm:w-52 px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50/70 text-slate-700 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                            <option value="">Semua Program Studi</option>
                            @foreach ($studyPrograms as $prodi)
                                <option value="{{ $prodi }}">{{ $prodi }}</option>
                            @endforeach
                        </select>
                    @endif

                    <!-- Sort -->
                    <select wire:model.live="sortBy"
                        class="sm:w-44 px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50/70 text-slate-700 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 transition-all">
                        <option value="score_3yr">Skor 3Yr Tertinggi</option>
                        <option value="score_overall">Skor Overall Tertinggi</option>
                        <option value="scopus">Scopus H-Index</option>
                        <option value="gs">GS H-Index</option>
                        <option value="name_asc">Nama A - Z</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- 4. GRID KARTU PENELITI -->
        <div data-pagination-section class="scroll-mt-24">
            @if ($researchers->count() > 0)
                @php
                    $defaultAvatarSvg = 'data:image/svg+xml;utf8,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><rect width="80" height="80" fill="#d1fae5"/><circle cx="40" cy="30" r="14" fill="#059669"/><path d="M16 70c4-14 14-20 24-20s20 6 24 20" fill="#059669"/></svg>');
                @endphp
                <div wire:loading.class="opacity-60 pointer-events-none"
                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 xl:gap-5 transition-opacity duration-200">
                    @foreach ($researchers as $index => $researcher)
                        @php
                            $score = $researcher->sinta_score_3yr ?? 0;
                            $percent = $maxSintaScore > 0 ? ($score / $maxSintaScore) * 100 : 0;
                            $barWidth = $score > 0 ? max(3, min(100, round($percent, 1))) : 0;
                            $profileUrl =
                                $researcher->profile_url ?:
                                "https://sinta.kemdiktisaintek.go.id/authors/profile/{$researcher->sinta_id}";
                            $showTopBadge =
                                $researchers->currentPage() === 1 &&
                                blank($search) &&
                                blank($studyProgram) &&
                                $sortBy === 'score_3yr' &&
                                $index < 3;
                        @endphp

                        <article
                            class="group relative bg-white rounded-2xl border border-emerald-200 hover:border-emerald-400 shadow-sm shadow-slate-900/5 hover:shadow-lg hover:shadow-emerald-950/8 hover:-translate-y-0.5 transition-all duration-200 overflow-hidden flex flex-col">

                            <!-- Header Card (Foto & Identitas) -->
                            <div class="p-4 xl:p-5 pb-3 xl:pb-4 flex items-start gap-3">
                                <div class="relative flex-shrink-0">
                                    @if (blank($researcher->image_url))
                                        <img src="{{ $defaultAvatarSvg }}"
                                            alt="{{ $researcher->name }}"
                                            class="w-12 h-12 xl:w-14 xl:h-14 rounded-full object-cover object-top ring-2 ring-emerald-100 shadow-sm">
                                    @elseif (str_starts_with($researcher->image_url, 'http'))
                                        <img src="{{ $researcher->image_url }}" alt="{{ $researcher->name }}"
                                            loading="lazy" decoding="async"
                                            class="w-12 h-12 xl:w-14 xl:h-14 rounded-full object-cover object-top ring-2 ring-emerald-100 shadow-sm">
                                    @else
                                        <img src="{{ Storage::disk('public')->url($researcher->image_url) }}"
                                            alt="{{ $researcher->name }}" loading="lazy" decoding="async"
                                            class="w-12 h-12 xl:w-14 xl:h-14 rounded-full object-cover object-top ring-2 ring-emerald-100 shadow-sm">
                                    @endif

                                    @if ($showTopBadge)
                                        <span
                                            class="absolute -bottom-1 -right-1 inline-flex items-center justify-center w-5 h-5 xl:w-6 xl:h-6 rounded-full text-[9px] xl:text-[10px] font-extrabold ring-2 ring-white shadow-sm {{ $index === 0 ? 'bg-amber-400 text-amber-950' : ($index === 1 ? 'bg-slate-200 text-slate-800' : 'bg-orange-200 text-orange-900') }}">
                                            #{{ $index + 1 }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h3 class="text-[13px] xl:text-sm font-bold text-slate-900 leading-snug line-clamp-2 group-hover:text-emerald-800 transition-colors"
                                        title="{{ $researcher->name }}">
                                        {{ $researcher->name }}
                                    </h3>
                                    @if (filled($researcher->study_program))
                                        <p class="text-[11px] xl:text-xs text-slate-500 mt-0.5 line-clamp-1"
                                            title="{{ $researcher->study_program }}">
                                            {{ $researcher->study_program }}
                                        </p>
                                    @endif
                                    <span
                                        class="inline-flex items-center mt-1.5 px-2 py-0.5 rounded-md bg-slate-100 text-[10px] font-semibold text-slate-500 tabular-nums">
                                        ID: {{ $researcher->sinta_id }}
                                    </span>
                                </div>
                            </div>

                            <!-- Body Card -->
                            <div class="px-4 xl:px-5 pb-4 xl:pb-5 flex-1 flex flex-col gap-3">
                                <!-- SINTA Score Block -->
                                <div class="rounded-xl bg-emerald-50/70 border border-emerald-100 p-3">
                                    <div class="flex items-end justify-between gap-2 mb-2">
                                        <div>
                                            <span
                                                class="block text-[10px] font-bold text-emerald-800/80 uppercase tracking-wider">SINTA
                                                Score 3Yr</span>
                                            <span
                                                class="block text-[10px] font-medium text-slate-500 mt-0.5 tabular-nums">
                                                Overall: {{ number_format($researcher->sinta_score_overall ?? 0) }}
                                            </span>
                                        </div>
                                        <span
                                            class="text-lg xl:text-xl font-extrabold text-emerald-700 leading-none tabular-nums">
                                            {{ number_format($score) }}
                                        </span>
                                    </div>
                                    <div class="w-full bg-emerald-200/70 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-emerald-600 h-1.5 rounded-full transition-all duration-500 ease-out"
                                            style="width: {{ $barWidth }}%">
                                        </div>
                                    </div>
                                </div>

                                <!-- Scopus & GS H-Index Mini Cards -->
                                <div class="grid grid-cols-2 gap-2">
                                    <div
                                        class="rounded-xl bg-slate-50 border border-slate-100 px-2.5 py-2 text-center">
                                        <div class="flex items-center justify-center gap-1 mb-0.5">
                                            <span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span>
                                            <span
                                                class="text-[10px] font-semibold text-slate-500 uppercase tracking-wide">Scopus</span>
                                        </div>
                                        <span
                                            class="text-base font-extrabold text-slate-900 tabular-nums leading-tight">
                                            {{ $researcher->scopus_hindex ?? 0 }}
                                        </span>
                                        <span class="block text-[9px] text-slate-400 font-medium">H-Index</span>
                                    </div>

                                    <div
                                        class="rounded-xl bg-slate-50 border border-slate-100 px-2.5 py-2 text-center">
                                        <div class="flex items-center justify-center gap-1 mb-0.5">
                                            <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                                            <span
                                                class="text-[10px] font-semibold text-slate-500 uppercase tracking-wide">G.
                                                Scholar</span>
                                        </div>
                                        <span
                                            class="text-base font-extrabold text-slate-900 tabular-nums leading-tight">
                                            {{ $researcher->gs_hindex ?? 0 }}
                                        </span>
                                        <span class="block text-[9px] text-slate-400 font-medium">H-Index</span>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <a href="{{ $profileUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="mt-auto inline-flex items-center justify-center gap-1.5 w-full rounded-xl bg-emerald-50 hover:bg-emerald-700 text-emerald-800 hover:text-white border border-emerald-200 hover:border-emerald-700 text-xs font-semibold py-2.5 transition-all duration-200">
                                    <span>Lihat Profil SINTA</span>
                                    <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-10">
                    {{ $researchers->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div
                    class="text-center py-16 px-4 bg-white rounded-2xl border border-dashed border-slate-300 shadow-sm">
                    <div
                        class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-200">
                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 mb-1">Tidak ada peneliti ditemukan</h3>
                    <p class="text-sm text-slate-500 mb-5">Coba gunakan kata kunci lain atau ubah filter program studi.
                    </p>
                    <button type="button" wire:click="resetFilters"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold px-4 py-2.5 transition-colors">
                        Reset Pencarian & Filter
                    </button>
                </div>
            @endif
        </div>

    </div>
</div>
