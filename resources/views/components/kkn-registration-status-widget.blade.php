@props(['activeYear' => null, 'statusFlows' => collect()])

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
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-white/10 rounded-full blur-xl pointer-events-none">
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
                    <p class="text-xs text-emerald-100/90 leading-relaxed {{ $flow->registration_url ? 'mb-4' : '' }}">
                        Pendaftaran tahun {{ $flow->year }} sedang berlangsung. Segera lengkapi berkas persyaratan
                        Anda.
                    </p>

                    @if ($flow->registration_url)
                        <a href="{{ $flow->registration_url }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-1.5 w-full bg-white hover:bg-yellow-300 text-emerald-900 font-bold text-xs py-2.5 px-4 rounded-xl transition-colors shadow-xs">
                            <span>Daftar Sekarang</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        @elseif ($flow->registration_status === 'Tutup')
            <div
                class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-5 text-white shadow-xs border border-slate-700/60">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <span
                        class="inline-flex items-center gap-1.5 bg-white/10 text-gray-200 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                        <svg class="w-3 h-3 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    Pendaftaran tahun {{ $flow->year }} telah ditutup. Nantikan pengumuman periode berikutnya.
                </p>
            </div>
        @else
            <div
                class="bg-gradient-to-br from-amber-50 to-orange-50/70 rounded-2xl p-5 text-amber-950 border border-amber-200/80">
                <div class="flex items-center justify-between gap-2 mb-2.5">
                    <span
                        class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider border border-amber-200">
                        <svg class="w-3 h-3 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    Pendaftaran tahun {{ $flow->year }} belum dimulai. Pantau informasi terbaru secara berkala.
                </p>
            </div>
        @endif
    @empty
        <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-200">
            <p class="text-xs text-gray-500">Belum ada status pendaftaran untuk periode aktif.</p>
        </div>
    @endforelse
</div>
