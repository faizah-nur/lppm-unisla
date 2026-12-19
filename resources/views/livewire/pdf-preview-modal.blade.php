<div>
    <!-- Modal Container -->
    <div x-data="{
        show: @entangle('isOpen'),
        allowDownload: @entangle('allowDownload'),
        fileUrl: @entangle('fileUrl'),
        scale: 1.25,
        totalPages: 0,
        loadingPdf: false,
        useFallbackIframe: false,
        renderJobId: 0,
        pdfDoc: null,
    
        init() {
            this.$watch('show', (val) => {
                if (val && !this.allowDownload && this.fileUrl) {
                    this.$nextTick(() => this.loadReadOnlyPdf());
                } else if (!val) {
                    this.resetViewer();
                }
            });
    
            this.$watch('fileUrl', (val) => {
                if (this.show && !this.allowDownload && val) {
                    this.$nextTick(() => this.loadReadOnlyPdf());
                }
            });
        },
    
        resetViewer() {
            this.renderJobId++;
            this.pdfDoc = null;
            this.totalPages = 0;
            this.loadingPdf = false;
            this.useFallbackIframe = false;
            this.scale = 1.25;
            if (this.$refs.canvasContainer) {
                this.$refs.canvasContainer.innerHTML = '';
            }
        },
    
        ensurePdfJs() {
            if (window.pdfjsLib) {
                window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                return Promise.resolve(window.pdfjsLib);
            }
    
            if (!window.__pdfJsLoadPromise) {
                window.__pdfJsLoadPromise = new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';
                    script.async = true;
                    script.onload = () => {
                        if (window.pdfjsLib) {
                            window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
                            resolve(window.pdfjsLib);
                        } else {
                            reject(new Error('PDF.js unavailable'));
                        }
                    };
                    script.onerror = () => reject(new Error('Failed to load PDF.js'));
                    document.head.appendChild(script);
                });
            }
    
            return window.__pdfJsLoadPromise;
        },
    
        async loadReadOnlyPdf() {
            if (!this.fileUrl || this.allowDownload) return;
            const jobId = ++this.renderJobId;
            this.loadingPdf = true;
            this.useFallbackIframe = false;
            this.totalPages = 0;
    
            try {
                const pdfjsLib = await this.ensurePdfJs();
                if (jobId !== this.renderJobId) return;
    
                const response = await fetch(this.fileUrl, { credentials: 'same-origin' });
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const buffer = await response.arrayBuffer();
                if (jobId !== this.renderJobId) return;
    
                const loadingTask = pdfjsLib.getDocument({ data: buffer });
                const pdf = await loadingTask.promise;
                if (jobId !== this.renderJobId) return;
    
                this.pdfDoc = pdf;
                this.totalPages = pdf.numPages;
                await this.renderAllPages(jobId);
            } catch (e) {
                if (jobId === this.renderJobId) {
                    this.useFallbackIframe = true;
                }
            } finally {
                if (jobId === this.renderJobId) {
                    this.loadingPdf = false;
                }
            }
        },
    
        async renderAllPages(jobId = null) {
            const activeJob = jobId ?? ++this.renderJobId;
            const container = this.$refs.canvasContainer;
            if (!container || !this.pdfDoc) return;
    
            container.innerHTML = '';
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
    
            for (let pageNum = 1; pageNum <= this.pdfDoc.numPages; pageNum++) {
                if (activeJob !== this.renderJobId) return;
    
                const page = await this.pdfDoc.getPage(pageNum);
                if (activeJob !== this.renderJobId) return;
    
                const viewport = page.getViewport({ scale: this.scale });
                const wrapper = document.createElement('div');
                wrapper.className = 'relative bg-white shadow-md rounded-lg overflow-hidden mb-4 border border-gray-200';
                wrapper.style.width = viewport.width + 'px';
                wrapper.style.maxWidth = '100%';
    
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = Math.floor(viewport.width * dpr);
                canvas.height = Math.floor(viewport.height * dpr);
                canvas.style.width = '100%';
                canvas.style.height = 'auto';
                canvas.style.display = 'block';
                canvas.setAttribute('draggable', 'false');
    
                wrapper.appendChild(canvas);
                container.appendChild(wrapper);
    
                await page.render({
                    canvasContext: ctx,
                    transform: dpr !== 1 ? [dpr, 0, 0, dpr, 0, 0] : null,
                    viewport: viewport,
                }).promise;
            }
        },
    
        async zoomIn() {
            this.scale = Math.min(2.5, Number((this.scale + 0.25).toFixed(2)));
            await this.renderAllPages();
        },
    
        async zoomOut() {
            this.scale = Math.max(0.75, Number((this.scale - 0.25).toFixed(2)));
            await this.renderAllPages();
        },
    
        handleKeydown(e) {
            if (!this.show || this.allowDownload) return;
            const key = (e.key || '').toLowerCase();
            if ((e.ctrlKey || e.metaKey) && (key === 's' || key === 'p')) {
                e.preventDefault();
                e.stopPropagation();
            }
        }
    }" class="contents">

    <template x-teleport="body">
        <div x-show="show" x-cloak @keydown.escape.window="$wire.closeModal()"
            @keydown.window="handleKeydown($event)" @contextmenu="if (!allowDownload) $event.preventDefault()"
            style="display: none; z-index: 99999;" class="fixed inset-0 z-[9999] overflow-y-auto" role="dialog" aria-modal="true">

        <!-- Backdrop -->
        <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="$wire.closeModal()"
            class="fixed inset-0 bg-gray-950/80 backdrop-blur-sm transition-opacity cursor-pointer"></div>

        <!-- Panel Modal -->
        <div class="flex min-h-full items-center justify-center p-2 sm:p-4 md:p-6 text-center">
            <div x-show="show" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full sm:max-w-5xl lg:max-w-6xl xl:max-w-7xl border border-gray-200/80 flex flex-col h-[90vh] md:h-[92vh]">

                <!-- Header Modal -->
                <div
                    class="flex items-center justify-between px-4 sm:px-6 py-3.5 border-b border-gray-200 bg-white shrink-0 gap-3">
                    <!-- Judul & Ikon Dokumen -->
                    <div class="flex items-center gap-3 min-w-0 pr-2">
                        <div
                            class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100 shadow-2xs">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm sm:text-base font-bold text-gray-900 truncate"
                                title="{{ $title }}">{{ $title ?? 'Pratinjau Dokumen' }}</h3>
                            <p class="text-[11px] text-gray-500">
                                {{ $allowDownload ? 'Pratinjau Dokumen Resmi Litbang Pemas UNISLA' : 'Mode Pratinjau Hanya Baca (Unduhan Dinonaktifkan)' }}
                            </p>
                        </div>
                    </div>

                    <!-- Tombol Aksi Header -->
                    <div class="flex items-center gap-2 shrink-0">
                        @if ($allowDownload)
                            @if ($fileUrl)
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer"
                                    title="Buka di tab baru browser"
                                    class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs sm:text-sm font-semibold transition-colors">
                                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                        </path>
                                    </svg>
                                    <span>Tab Baru</span>
                                </a>
                            @endif

                            @if ($downloadUrl)
                                <a href="{{ $downloadUrl }}" download title="Unduh File Dokumen"
                                    class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-colors shadow-2xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                                        </path>
                                    </svg>
                                    <span>Unduh</span>
                                </a>
                            @endif
                        @else
                            <div class="hidden sm:flex items-center gap-1.5"
                                x-show="!useFallbackIframe && totalPages > 0">
                                <span
                                    class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold"
                                    x-text="totalPages + ' Halaman'"></span>
                                <button type="button" @click="zoomOut()" title="Perkecil"
                                    class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                                    -
                                </button>
                                <span class="text-xs font-semibold text-gray-600 w-11 text-center"
                                    x-text="Math.round(scale * 100) + '%'"></span>
                                <button type="button" @click="zoomIn()" title="Perbesar"
                                    class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold cursor-pointer">
                                    +
                                </button>
                            </div>

                            <span
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-semibold">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                Hanya Baca
                            </span>
                        @endif

                        <!-- Tombol Close Modal -->
                        <button @click="$wire.closeModal()" type="button" aria-label="Tutup pratinjau"
                            class="bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 rounded-xl p-2 transition-colors focus:outline-none cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Body Modal -->
                <div class="flex-1 bg-gray-100 relative w-full h-full overflow-hidden">
                    @if ($fileUrl)
                        @if ($allowDownload)
                            <iframe src="{{ $fileUrl }}" class="w-full h-full border-0" type="application/pdf"
                                title="{{ $title }}">
                                <object data="{{ $fileUrl }}" type="application/pdf" class="w-full h-full">
                                    <embed src="{{ $fileUrl }}" type="application/pdf" class="w-full h-full" />
                                    <div
                                        class="flex flex-col items-center justify-center h-full text-gray-700 p-6 text-center">
                                        <p class="mb-4 text-base font-semibold">Browser Anda tidak mendukung pratinjau
                                            PDF
                                            langsung.</p>
                                        <a href="{{ $fileUrl }}" target="_blank"
                                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-bold transition-colors shadow-sm">
                                            Buka Dokumen di Tab Baru
                                        </a>
                                    </div>
                                </object>
                            </iframe>
                        @else
                            <!-- Mode Hanya Baca (MoA Kerjasama): Render per halaman ke Canvas tanpa tombol unduh -->
                            <div class="w-full h-full overflow-y-auto p-4 sm:p-6 select-none" @contextmenu.prevent>
                                <div x-show="loadingPdf"
                                    class="flex flex-col items-center justify-center h-full text-gray-500">
                                    <svg class="animate-spin h-8 w-8 text-emerald-600 mb-3"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    <p class="text-sm font-medium">Memuat pratinjau dokumen...</p>
                                </div>

                                <div x-show="!loadingPdf && !useFallbackIframe" x-ref="canvasContainer"
                                    class="flex flex-col items-center"></div>

                                <template x-if="useFallbackIframe">
                                    <iframe src="{{ $fileUrl }}#toolbar=0&navpanes=0&scrollbar=1"
                                        class="w-full h-[78vh] border-0 rounded-lg bg-white"
                                        title="{{ $title }}"></iframe>
                                </template>
                            </div>
                        @endif
                    @else
                        <div class="flex flex-col items-center justify-center h-full text-gray-500 p-6 text-center">
                            <p class="text-sm">Memuat dokumen...</p>
                        </div>
                    @endif
                </div>

            </div>
        </div>
        </div>
    </template>
</div>
