@section('title', $hki->judul . ' - HKI litbangpemas')

<div class="bg-gray-50 min-h-screen pb-24">
    <!-- Hero Section -->
    <div
        class="relative bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 pt-28 pb-32 overflow-hidden border-b border-emerald-800/50">
        <!-- Ornamen dekoratif -->
        <div class="absolute inset-0 opacity-20 pointer-events-none"
            style="background-image: radial-gradient(circle at 20% 30%, rgba(250,204,21,.35), transparent 40%), radial-gradient(circle at 80% 70%, rgba(16,185,129,.35), transparent 45%);">
        </div>
        <div
            class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,.04)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,.04)_1px,transparent_1px)] bg-[size:48px_48px] pointer-events-none">
        </div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Tombol Kembali -->
            <a href="{{ route('publikasi.hki') }}" wire:navigate
                class="group inline-flex items-center gap-2 text-emerald-200/80 hover:text-yellow-300 transition-colors mb-6 text-sm font-medium">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar HKI
            </a>

            <!-- Meta Badges -->
            <div class="flex flex-wrap items-center gap-2.5 mb-5">
                <span
                    class="inline-flex items-center gap-1.5 bg-yellow-400/20 text-yellow-300 border border-yellow-400/40 font-semibold px-3 py-1 rounded-full text-xs tracking-wider uppercase backdrop-blur-sm">
                    {{ $hki->jenis_ki }}
                </span>
                @if ($hki->kategori)
                    <span
                        class="inline-flex items-center gap-1.5 bg-white/15 text-white border border-white/25 font-semibold px-3 py-1 rounded-full text-xs tracking-wider backdrop-blur-sm">
                        {{ $hki->kategori }}
                    </span>
                @endif
                <span
                    class="inline-flex items-center gap-1.5 bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 font-semibold px-3 py-1 rounded-full text-xs tracking-wider uppercase backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    {{ $hki->status }}
                </span>
                <span
                    class="inline-flex items-center gap-1.5 bg-white/10 text-white/90 border border-white/20 font-semibold px-3 py-1 rounded-full text-xs tracking-wider backdrop-blur-sm">
                    <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Tahun {{ $hki->tahun_permohonan }}
                </span>
            </div>

            <!-- Judul Karya -->
            <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-white leading-tight tracking-tight">
                {{ $hki->judul }}
            </h1>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-10">

        <!-- Card Meta Informasi & Aksi -->
        <div class="bg-white rounded-3xl shadow-xl shadow-emerald-950/5 border border-gray-100 p-6 sm:p-8 mb-8">
            <!-- Meta Grid -->
            <div
                class="grid grid-cols-2 md:grid-cols-4 gap-6 {{ ($hki->gdrive_url && $hki->show_gdrive_public) || $hki->pdki_url ? 'pb-6 border-b border-gray-100' : '' }}">
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nomor Pencatatan</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $hki->nomor_permohonan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Tanggal Terbit</p>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $hki->tanggal_sertifikat ? $hki->tanggal_sertifikat->translatedFormat('d F Y') : '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nomor Sertifikat</p>
                    <p class="text-sm font-semibold text-gray-800">{{ $hki->nomor_sertifikat ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Inventor</p>
                    <p class="text-sm font-semibold text-gray-800 line-clamp-2" title="{{ $hki->inventor }}">
                        {{ $hki->inventor }}</p>
                </div>
            </div>

            <!-- Action Buttons -->
            @if (($hki->gdrive_url && $hki->show_gdrive_public) || $hki->pdki_url)
                <div class="flex flex-wrap items-center gap-3 pt-6">
                    @if ($hki->gdrive_url && $hki->show_gdrive_public)
                        <a href="{{ $hki->gdrive_url }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg>
                            Buka Berkas (Google Drive)
                        </a>
                    @endif
                    @if ($hki->pdki_url)
                        <a href="{{ $hki->pdki_url }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-gray-300 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg>
                            Lihat di PDKI DJKI
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Body Content (Grid 2 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kiri: Uraian Ciptaan & Pihak Terkait -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 sm:p-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Uraian Ciptaan
                    </h2>
                    <div class="prose prose-sm sm:prose-base text-gray-600 leading-relaxed max-w-none">
                        {!! $hki->uraian_ciptaan ?: '<p class="text-gray-400 italic">Uraian ciptaan belum tersedia.</p>' !!}
                    </div>
                </div>

                @php
                    $pemegangList = array_values(
                        array_filter(array_map('trim', explode(';', $hki->pemegang_paten ?? ''))),
                    );
                    $inventorList = array_values(array_filter(array_map('trim', explode(';', $hki->inventor ?? ''))));
                @endphp

                <!-- List Pemegang Paten / Hak Cipta & Inventor / Pencipta -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-6 sm:p-8 space-y-6">
                    <div>
                        <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            Pemegang Paten / Hak Cipta
                        </h3>
                        @if (count($pemegangList) > 0)
                            <ul class="space-y-2">
                                @foreach ($pemegangList as $pemegang)
                                    <li
                                        class="flex items-start gap-2.5 text-sm text-gray-700 bg-gray-50 px-3.5 py-2.5 rounded-xl border border-gray-100">
                                        <span
                                            class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $loop->iteration }}
                                        </span>
                                        <span class="font-medium">{{ $pemegang }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-sm text-gray-400 italic">Belum ada data pemegang hak.</p>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Inventor / Pencipta
                        </h3>
                        @if (count($inventorList) > 0)
                            <ul class="space-y-2">
                                @foreach ($inventorList as $inventor)
                                    <li
                                        class="flex items-start gap-2.5 text-sm text-gray-700 bg-gray-50 px-3.5 py-2.5 rounded-xl border border-gray-100">
                                        <span
                                            class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $loop->iteration }}
                                        </span>
                                        <span class="font-medium">{{ $inventor }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-sm text-gray-400 italic">Belum ada data inventor.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Kanan: Sidebar Info -->
            <div class="space-y-6">
                <!-- Status Pencatatan -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Status Pencatatan</h3>
                    <div class="flex items-center gap-2 mb-6">
                        <span
                            class="bg-yellow-50 text-yellow-700 text-xs font-bold px-3 py-1.5 rounded-full border border-yellow-200 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            {{ $hki->status }}
                        </span>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-gray-100">
                        <div class="flex justify-between items-center gap-2">
                            <span class="text-sm text-gray-500">Jenis KI</span>
                            <span class="text-sm font-bold text-gray-900">{{ $hki->jenis_ki }}</span>
                        </div>
                        @if ($hki->kategori)
                            <div class="flex justify-between items-center gap-2">
                                <span class="text-sm text-gray-500">Kategori</span>
                                <span class="text-sm font-semibold text-gray-800">{{ $hki->kategori }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
