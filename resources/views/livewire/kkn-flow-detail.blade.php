@section('title', $flow->title . ' - Alur & Skema KKN')

<div class="pt-28 pb-12 bg-gray-50 min-h-screen" x-data="{
    showPdfModal: false,
    pdfUrl: '',
    showImageModal: false,
    images: @js(array_map(fn ($path) => Storage::url($path), $imageList)),
    activeModalIndex: 0,
    openImageModal(url) {
        const idx = this.images.indexOf(url);
        this.activeModalIndex = idx >= 0 ? idx : 0;
        this.showImageModal = true;
    },
    prevImage() {
        if (this.images.length > 1) {
            this.activeModalIndex = (this.activeModalIndex - 1 + this.images.length) % this.images.length;
        }
    },
    nextImage() {
        if (this.images.length > 1) {
            this.activeModalIndex = (this.activeModalIndex + 1) % this.images.length;
        }
    }
}" @keydown.escape.window="showImageModal = false; showPdfModal = false">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('kkn.alur') }}" wire:navigate class="hover:text-emerald-600">Alur Pendaftaran
                        KKN</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400 mx-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700 font-medium truncate max-w-[200px]">{{ $flow->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Hero Header -->
        <div
            class="bg-gradient-to-br from-emerald-950 via-emerald-900 to-emerald-800 rounded-3xl p-8 mb-8 text-white relative overflow-hidden shadow-lg border border-emerald-800/50">
            <div class="absolute inset-0 opacity-20 pointer-events-none"
                style="background-image: radial-gradient(circle at 20% 30%, rgba(250,204,21,.35), transparent 40%), radial-gradient(circle at 80% 70%, rgba(16,185,129,.35), transparent 45%);">
            </div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span
                            class="bg-white/15 backdrop-blur-xs text-amber-300 text-xs font-bold px-3 py-1 rounded-lg border border-white/15 uppercase tracking-wider">
                            {{ $flow->scheme_name }} - {{ $flow->year }}
                        </span>
                        @if ($flow->registration_status === 'Buka')
                            <span
                                class="inline-flex items-center gap-1.5 bg-emerald-500/25 text-emerald-200 text-xs font-bold px-3 py-1 rounded-lg border border-emerald-400/30 uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-300 animate-pulse"></span>
                                Pendaftaran Dibuka
                            </span>
                        @elseif ($flow->registration_status === 'Tutup')
                            <span
                                class="bg-slate-800/70 text-gray-200 text-xs font-bold px-3 py-1 rounded-lg border border-white/15 uppercase tracking-wider">
                                Pendaftaran Ditutup
                            </span>
                        @else
                            <span
                                class="bg-amber-500/25 text-amber-200 text-xs font-bold px-3 py-1 rounded-lg border border-amber-300/30 uppercase tracking-wider">
                                Belum Dibuka
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl md:text-4xl font-extrabold mb-4 leading-tight">{{ $flow->title }}</h1>

                    <div class="flex flex-wrap gap-3 text-sm text-emerald-100">
                        @if ($flow->duration)
                            <span
                                class="inline-flex items-center gap-1.5 bg-white/10 px-3 py-1.5 rounded-xl border border-white/10">
                                <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Durasi: {{ $flow->duration }}
                            </span>
                        @endif
                        @if ($flow->location)
                            <span
                                class="inline-flex items-center gap-1.5 bg-white/10 px-3 py-1.5 rounded-xl border border-white/10">
                                <svg class="w-4 h-4 text-yellow-300" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Lokasi: {{ $flow->location }}
                            </span>
                        @endif
                    </div>
                </div>

                @if ($flow->registration_status === 'Buka' && $flow->registration_url)
                    <a href="{{ $flow->registration_url }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 bg-yellow-400 hover:bg-yellow-300 text-emerald-950 font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg transition-all shrink-0">
                        <span>Daftar Sekarang</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                            </path>
                        </svg>
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Kiri: Galeri Gambar Alur -->
            <div class="md:col-span-1">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-200 sticky top-24">
                    <h3 class="font-bold text-gray-800 mb-3 border-b pb-2">Gambar Alur</h3>

                    <!-- Gambar Utama -->
                    <div
                        class="aspect-[4/3] bg-gray-50 rounded-xl overflow-hidden mb-3 border border-gray-100 relative group flex items-center justify-center p-2">
                        @if ($activeImage)
                            <button type="button"
                                @click="openImageModal('{{ Storage::url($activeImage) }}')"
                                class="w-full h-full flex items-center justify-center cursor-zoom-in focus:outline-none"
                                title="Klik untuk memperbesar gambar">
                                <img src="{{ Storage::url($activeImage) }}" alt="{{ $flow->title }}"
                                    class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105">
                                <span
                                    class="absolute bottom-2.5 right-2.5 inline-flex items-center gap-1 bg-gray-900/75 text-white text-[11px] font-medium px-2.5 py-1 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none backdrop-blur-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7">
                                        </path>
                                    </svg>
                                    Perbesar
                                </span>
                            </button>
                        @else
                            <div class="flex flex-col items-center justify-center h-full text-gray-400">
                                <svg class="w-12 h-12 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="text-xs">Tidak ada gambar</span>
                            </div>
                        @endif

                        <!-- Spinner Loading -->
                        <div wire:loading wire:target="setActiveImage"
                            class="absolute inset-0 bg-white/70 backdrop-blur-sm z-10 flex flex-col items-center justify-center rounded-xl">
                            <svg class="animate-spin h-8 w-8 text-emerald-600 mb-1.5" xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span class="text-xs font-semibold text-emerald-700">Memuat gambar...</span>
                        </div>
                    </div>

                    <!-- Thumbnail Galeri (Jika lebih dari 1 gambar) -->
                    @if (count($imageList) > 1)
                        <div class="grid grid-cols-4 gap-2.5">
                            @foreach ($imageList as $imgPath)
                                @php
                                    $isActive = $activeImage === $imgPath;
                                @endphp
                                <button type="button" wire:click="setActiveImage('{{ $imgPath }}')"
                                    class="aspect-square bg-gray-100 rounded-xl overflow-hidden border-2 transition-all cursor-pointer
                                    {{ $isActive ? 'border-emerald-500 ring-2 ring-emerald-200' : 'border-transparent hover:border-emerald-300' }}">
                                    <img src="{{ Storage::url($imgPath) }}" alt="Thumbnail {{ $loop->iteration }}"
                                        class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kanan: Informasi Lengkap -->
            <div class="md:col-span-2 space-y-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Deskripsi & Jadwal
                    </h2>
                    <div class="prose prose-sm text-gray-600 mb-6">{!! $flow->description !!}</div>
                    @if ($flow->schedule)
                        <div class="prose prose-sm text-gray-600 bg-gray-50 p-4 rounded-lg border border-gray-100">
                            {!! $flow->schedule !!}</div>
                    @endif
                </div>

                @if ($flow->requirements)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Persyaratan Peserta
                        </h2>
                        <div class="prose prose-sm text-gray-600">{!! $flow->requirements !!}</div>
                    </div>
                @endif

                @if ($flow->validation_process || $flow->important_notes)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 space-y-4">
                        @if ($flow->validation_process)
                            <div>
                                <h3 class="font-bold text-gray-900 mb-2">Proses Validasi</h3>
                                <div class="prose prose-sm text-gray-600">{!! $flow->validation_process !!}</div>
                            </div>
                        @endif
                        @if ($flow->important_notes)
                            <div class="bg-amber-50 p-4 rounded-lg border border-amber-100">
                                <h3 class="font-bold text-amber-800 mb-2">Catatan Penting</h3>
                                <div class="prose prose-sm text-amber-700">{!! $flow->important_notes !!}</div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Unduh Dokumen Pendukung (Memicu Modal PDF) -->
                @if (($flow->documents && count($flow->documents) > 0) || $flow->external_url)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Unduh Dokumen Pendukung</h2>
                        <div class="flex flex-wrap gap-3">
                            @if ($flow->documents)
                                @foreach ($flow->documents as $doc)
                                    @php $docPath = is_array($doc) ? $doc['path'] : $doc; @endphp
                                    <button @click="showPdfModal = true; pdfUrl = '{{ Storage::url($docPath) }}'"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-700 border border-red-200 rounded-lg text-sm font-semibold hover:bg-red-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        Preview Dokumen {{ $loop->iteration }}
                                    </button>
                                @endforeach
                            @endif

                            @if ($flow->external_url)
                                <a href="{{ $flow->external_url }}" target="_blank"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 border border-blue-200 rounded-lg text-sm font-semibold hover:bg-blue-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                    Buka Link GDrive
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL PREVIEW GAMBAR (Lightbox)            -->
    <!-- ========================================== -->
    <div x-show="showImageModal" style="display: none;" class="fixed inset-0 z-[999] overflow-y-auto" role="dialog"
        aria-modal="true">
        <div x-show="showImageModal" x-transition.opacity @click="showImageModal = false"
            class="fixed inset-0 bg-gray-900/85 backdrop-blur-sm"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="showImageModal" x-transition
                @click.stop
                class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col">
                <!-- Header Modal -->
                <div class="flex justify-between items-center px-5 py-3.5 border-b border-gray-100 bg-white">
                    <div class="flex items-center gap-3 min-w-0">
                        <h3 class="font-bold text-gray-800 truncate">{{ $flow->title }}</h3>
                        <template x-if="images.length > 1">
                            <span class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full border border-emerald-200 shrink-0"
                                x-text="(activeModalIndex + 1) + ' / ' + images.length"></span>
                        </template>
                    </div>
                    <button type="button" @click="showImageModal = false"
                        class="text-gray-500 hover:text-red-500 p-1 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Konten Gambar -->
                <div class="relative bg-gray-950 flex items-center justify-center p-4 min-h-[50vh] max-h-[82vh]">
                    <img :src="images[activeModalIndex]" alt="{{ $flow->title }}"
                        class="max-h-[76vh] max-w-full object-contain rounded-lg">

                    <!-- Tombol Prev / Next jika gambar > 1 -->
                    <template x-if="images.length > 1">
                        <div>
                            <button type="button" @click="prevImage()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-gray-800 shadow-lg flex items-center justify-center transition-all cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button type="button" @click="nextImage()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-gray-800 shadow-lg flex items-center justify-center transition-all cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL PREVIEW PDF (Hanya untuk Dokumen)    -->
    <!-- ========================================== -->
    <div x-show="showPdfModal" style="display: none;" class="fixed inset-0 z-[999] overflow-y-auto" role="dialog"
        aria-modal="true">
        <div x-show="showPdfModal" x-transition @click="showPdfModal = false"
            class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="showPdfModal" x-transition
                class="relative w-full max-w-5xl bg-white rounded-2xl shadow-xl flex flex-col h-[85vh]">
                <div class="flex justify-between items-center p-4 border-b">
                    <h3 class="font-bold text-gray-800">Preview Dokumen PDF</h3>
                    <button @click="showPdfModal = false" class="text-gray-500 hover:text-red-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="flex-grow bg-gray-200">
                    <iframe :src="pdfUrl" class="w-full h-full" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
