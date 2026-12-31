@php
    $rawTemplate = is_array($template) ? reset($template) : $template;
    $imageUrl = null;
    $missingFile = false;

    if ($rawTemplate instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
        try {
            if ($rawTemplate->exists()) {
                if ($rawTemplate->isPreviewable()) {
                    $signedUrl = $rawTemplate->temporaryUrl();
                    $parsedPath = parse_url($signedUrl, PHP_URL_PATH) ?: '';
                    $parsedQuery = parse_url($signedUrl, PHP_URL_QUERY);
                    $baseUrl = rtrim(request()->getBaseUrl(), '/');

                    if ($baseUrl !== '' && ! str_starts_with($parsedPath, $baseUrl)) {
                        $parsedPath = $baseUrl . $parsedPath;
                    }

                    $imageUrl = $parsedPath . ($parsedQuery ? '?' . $parsedQuery : '');
                } else {
                    $mime = $rawTemplate->getMimeType() ?: 'image/png';
                    $imageUrl = 'data:' . $mime . ';base64,' . base64_encode($rawTemplate->get());
                }
            }
        } catch (\Throwable $e) {
            $imageUrl = null;
        }
    } elseif (is_string($rawTemplate) && trim($rawTemplate) !== '') {
        $cleanPath = ltrim(str_replace('\\', '/', trim($rawTemplate)), '/');

        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
            $baseUrl = rtrim(request()->getBaseUrl(), '/');
            $imageUrl = $baseUrl . '/storage/' . $cleanPath;
        } else {
            $missingFile = true;
        }
    }

    $safeFontSize = max(8, (int) (is_numeric($font_size ?? null) ? $font_size : 40));
    $safeFontColor = filled($font_color ?? null) ? (string) $font_color : '#000000';
    $safeFontFamily = filled($font_family ?? null) ? (string) $font_family : 'Arial';
    $safeFontBold = (bool) ($font_bold ?? false);
    $safeX = is_numeric($x_pos ?? null) ? (int) $x_pos : 500;
    $safeY = is_numeric($y_pos ?? null) ? (int) $y_pos : 400;
    $previewKey = md5(($imageUrl ?? 'none') . '|' . ($missingFile ? 'missing' : 'ok'));
@endphp

<div wire:key="cert-preview-wrap-{{ $previewKey }}">
    <style>
        .cert-prev-wrap {
            margin-top: 0.75rem;
            padding: 1rem;
            border-radius: 0.875rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
            color: #0f172a;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }

        .dark .cert-prev-wrap {
            border-color: #334155;
            background-color: #1e293b;
            color: #f1f5f9;
        }

        .cert-prev-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.625rem;
            margin-bottom: 0.75rem;
        }

        .cert-prev-hint {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin: 0;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
        }

        .dark .cert-prev-hint {
            color: #cbd5e1;
        }

        .cert-prev-hint svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
            color: #059669;
        }

        .dark .cert-prev-hint svg {
            color: #34d399;
        }

        .cert-prev-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.4rem 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #1e293b;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .cert-prev-btn:hover {
            background-color: #f1f5f9;
            border-color: #94a3b8;
        }

        .dark .cert-prev-btn {
            border-color: #475569;
            background-color: #0f172a;
            color: #e2e8f0;
        }

        .dark .cert-prev-btn:hover {
            background-color: #334155;
            border-color: #64748b;
        }

        .cert-prev-stage {
            position: relative;
            z-index: 0;
            isolation: isolate;
            display: block;
            width: 100%;
            overflow: hidden;
            border-radius: 0.625rem;
            border: 1px solid #cbd5e1;
            background-color: #e2e8f0;
            user-select: none;
            -webkit-user-select: none;
            touch-action: none;
            cursor: crosshair;
        }

        .dark .cert-prev-stage {
            border-color: #475569;
            background-color: #0f172a;
        }

        .cert-prev-error {
            padding: 1.5rem 1rem;
            text-align: center;
            font-size: 0.875rem;
            font-weight: 500;
            color: #b91c1c;
            background-color: #fef2f2;
        }

        .dark .cert-prev-error {
            color: #fecdd3;
            background-color: rgba(244, 63, 94, 0.14);
        }

        .cert-prev-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 0.875rem;
            padding-top: 0.75rem;
            border-top: 1px solid #e2e8f0;
            font-size: 0.75rem;
            color: #475569;
        }

        .dark .cert-prev-meta {
            border-top-color: #334155;
            color: #cbd5e1;
        }

        .cert-prev-coords {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
        }

        .cert-prev-coord-label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-weight: 500;
        }

        .cert-prev-input {
            width: 5.75rem;
            padding: 0.3rem 0.5rem;
            border-radius: 0.45rem;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #0f172a;
            font-size: 0.75rem;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .cert-prev-input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
        }

        .dark .cert-prev-input {
            border-color: #475569;
            background-color: #0f172a;
            color: #f8fafc;
        }

        .dark .cert-prev-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
        }

        .cert-prev-info-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.625rem;
        }

        .cert-prev-res {
            color: #64748b;
            font-variant-numeric: tabular-nums;
        }

        .dark .cert-prev-res {
            color: #94a3b8;
        }

        .cert-prev-res strong {
            color: #0f172a;
        }

        .dark .cert-prev-res strong {
            color: #f8fafc;
        }

        .cert-prev-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.15rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 600;
            background-color: #d1fae5;
            color: #065f46;
        }

        .dark .cert-prev-pill {
            background-color: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .cert-prev-missing {
            text-align: center;
            padding: 2rem 1rem;
            border-radius: 0.625rem;
            border: 2px dashed #f59e0b;
            background-color: #fffbeb;
            color: #92400e;
        }

        .dark .cert-prev-missing {
            border-color: rgba(251, 191, 36, 0.45);
            background-color: rgba(245, 158, 11, 0.12);
            color: #fde68a;
        }

        .cert-prev-empty {
            text-align: center;
            padding: 2.25rem 1rem;
            border-radius: 0.625rem;
            border: 2px dashed #cbd5e1;
            background-color: #ffffff;
            color: #64748b;
        }

        .dark .cert-prev-empty {
            border-color: #475569;
            background-color: #0f172a;
            color: #94a3b8;
        }
    </style>

    @if ($imageUrl)
        <div
            wire:ignore
            class="cert-prev-wrap"
            x-data="{
                x: @js($safeX),
                y: @js($safeY),
                fontSize: @js($safeFontSize),
                fontColor: @js($safeFontColor),
                fontFamily: @js($safeFontFamily),
                fontBold: @js($safeFontBold),
                isDragging: false,
                offsetX: 0,
                offsetY: 0,
                containerWidth: 1920,
                containerHeight: 1080,
                renderedWidth: 0,
                dimensionsReady: false,
                imageError: false,
                justUpdated: false,
                savedTimer: null,
                resizeObserver: null,
                _moveHandler: null,
                _upHandler: null,
                _blurHandler: null,

                init() {
                    this.x = Number.isFinite(Number(this.x)) ? Math.round(Number(this.x)) : 500;
                    this.y = Number.isFinite(Number(this.y)) ? Math.round(Number(this.y)) : 400;

                    this.bindWireWatchers();

                    this.$nextTick(() => {
                        this.bindImageObserver();
                    });
                },

                destroy() {
                    this.detachWindowListeners();
                    if (this.savedTimer) {
                        clearTimeout(this.savedTimer);
                        this.savedTimer = null;
                    }
                    if (this.resizeObserver) {
                        this.resizeObserver.disconnect();
                        this.resizeObserver = null;
                    }
                },

                bindWireWatchers() {
                    if (typeof $wire === 'undefined' || !$wire || typeof $wire.$watch !== 'function') return;

                    $wire.$watch('data.cert_font_size', (val) => {
                        const n = parseInt(val, 10);
                        if (Number.isFinite(n) && n >= 8) {
                            this.fontSize = Math.min(200, n);
                        }
                    });
                    $wire.$watch('data.cert_font_color', (val) => {
                        if (typeof val === 'string' && val.trim() !== '') {
                            this.fontColor = val.trim();
                        }
                    });
                    $wire.$watch('data.cert_font_family', (val) => {
                        if (typeof val === 'string' && val.trim() !== '') {
                            this.fontFamily = val.trim();
                        }
                    });
                    $wire.$watch('data.cert_font_bold', (val) => {
                        this.fontBold = Boolean(val);
                    });
                },

                bindImageObserver() {
                    const img = this.$refs.container;
                    if (!img) return;

                    if (img.complete && img.naturalWidth > 0) {
                        this.updateDimensions(img);
                    }

                    if (this.resizeObserver) {
                        this.resizeObserver.disconnect();
                    }

                    if (typeof ResizeObserver !== 'undefined') {
                        this.resizeObserver = new ResizeObserver(() => {
                            if (this.$refs.container) {
                                this.renderedWidth = this.$refs.container.getBoundingClientRect().width || 0;
                            }
                        });
                        this.resizeObserver.observe(img);
                    }
                },

                updateDimensions(img) {
                    if (!img || !img.naturalWidth || !img.naturalHeight) return;
                    this.imageError = false;
                    this.containerWidth = img.naturalWidth;
                    this.containerHeight = img.naturalHeight;
                    this.renderedWidth = img.getBoundingClientRect().width || 0;
                    this.dimensionsReady = true;

                    const clampedX = Math.round(Math.max(0, Math.min(Number(this.x) || 0, this.containerWidth)));
                    const clampedY = Math.round(Math.max(0, Math.min(Number(this.y) || 0, this.containerHeight)));

                    if (clampedX !== this.x || clampedY !== this.y) {
                        this.x = clampedX;
                        this.y = clampedY;
                        this.syncToLivewire(false);
                    }
                },

                get previewScale() {
                    if (!this.containerWidth || !this.renderedWidth) return 1;
                    return this.renderedWidth / this.containerWidth;
                },

                centerPosition() {
                    this.x = Math.round(this.containerWidth / 2);
                    this.y = Math.round(this.containerHeight / 2);
                    this.syncToLivewire(true);
                },

                clampAndSync() {
                    this.x = Math.round(Math.max(0, Math.min(Number(this.x) || 0, this.containerWidth)));
                    this.y = Math.round(Math.max(0, Math.min(Number(this.y) || 0, this.containerHeight)));
                    this.syncToLivewire(true);
                },

                syncToLivewire(showBadge = false) {
                    const roundedX = Math.round(Number(this.x) || 0);
                    const roundedY = Math.round(Number(this.y) || 0);
                    this.x = roundedX;
                    this.y = roundedY;

                    // Gunakan live=false (deferred) agar tidak memicu 2 commit server paralel yang membuat posisi meloncat
                    if (typeof $wire !== 'undefined' && $wire) {
                        $wire.set('data.cert_x_position', roundedX, false);
                        $wire.set('data.cert_y_position', roundedY, false);
                    }

                    if (showBadge) {
                        this.justUpdated = true;
                        if (this.savedTimer) clearTimeout(this.savedTimer);
                        this.savedTimer = setTimeout(() => {
                            this.justUpdated = false;
                        }, 1800);
                    }
                },

                getPoint(e) {
                    if (e.touches && e.touches.length > 0) {
                        return e.touches[0];
                    }
                    if (e.changedTouches && e.changedTouches.length > 0) {
                        return e.changedTouches[0];
                    }
                    return e;
                },

                attachWindowListeners() {
                    this.detachWindowListeners();
                    this._moveHandler = (ev) => this.onDrag(ev);
                    this._upHandler = () => this.stopDrag();
                    this._blurHandler = () => this.stopDrag();

                    window.addEventListener('mousemove', this._moveHandler);
                    window.addEventListener('mouseup', this._upHandler);
                    window.addEventListener('touchmove', this._moveHandler, { passive: false });
                    window.addEventListener('touchend', this._upHandler);
                    window.addEventListener('touchcancel', this._upHandler);
                    window.addEventListener('blur', this._blurHandler);
                },

                detachWindowListeners() {
                    if (this._moveHandler) {
                        window.removeEventListener('mousemove', this._moveHandler);
                        window.removeEventListener('touchmove', this._moveHandler);
                        this._moveHandler = null;
                    }
                    if (this._upHandler) {
                        window.removeEventListener('mouseup', this._upHandler);
                        window.removeEventListener('touchend', this._upHandler);
                        window.removeEventListener('touchcancel', this._upHandler);
                        this._upHandler = null;
                    }
                    if (this._blurHandler) {
                        window.removeEventListener('blur', this._blurHandler);
                        this._blurHandler = null;
                    }
                },

                startDrag(e) {
                    if (e.button !== undefined && e.button !== 0) return;
                    const img = this.$refs.container;
                    if (!img || !this.dimensionsReady) return;

                    const rect = img.getBoundingClientRect();
                    if (!rect.width || !rect.height) return;

                    if (e.cancelable) e.preventDefault();
                    e.stopPropagation();

                    const point = this.getPoint(e);
                    const scaleX = this.containerWidth / rect.width;
                    const scaleY = this.containerHeight / rect.height;

                    this.isDragging = true;
                    this.offsetX = (point.clientX - rect.left) * scaleX - this.x;
                    this.offsetY = (point.clientY - rect.top) * scaleY - this.y;

                    this.attachWindowListeners();
                },

                placeAndDrag(e) {
                    if (e.button !== undefined && e.button !== 0) return;
                    const handle = this.$refs.handle;
                    if (handle && (e.target === handle || handle.contains(e.target))) {
                        return;
                    }

                    const img = this.$refs.container;
                    if (!img || !this.dimensionsReady) return;

                    const rect = img.getBoundingClientRect();
                    if (!rect.width || !rect.height) return;

                    if (e.cancelable) e.preventDefault();

                    const point = this.getPoint(e);
                    const scaleX = this.containerWidth / rect.width;
                    const scaleY = this.containerHeight / rect.height;

                    this.x = Math.round(Math.max(0, Math.min((point.clientX - rect.left) * scaleX, this.containerWidth)));
                    this.y = Math.round(Math.max(0, Math.min((point.clientY - rect.top) * scaleY, this.containerHeight)));

                    this.isDragging = true;
                    this.offsetX = 0;
                    this.offsetY = 0;

                    this.attachWindowListeners();
                },

                onDrag(e) {
                    if (!this.isDragging) return;
                    const img = this.$refs.container;
                    if (!img) return;

                    if (e.cancelable) e.preventDefault();

                    const rect = img.getBoundingClientRect();
                    if (!rect.width || !rect.height) return;

                    const point = this.getPoint(e);
                    const scaleX = this.containerWidth / rect.width;
                    const scaleY = this.containerHeight / rect.height;

                    const newX = (point.clientX - rect.left) * scaleX - this.offsetX;
                    const newY = (point.clientY - rect.top) * scaleY - this.offsetY;

                    this.x = Math.round(Math.max(0, Math.min(newX, this.containerWidth)));
                    this.y = Math.round(Math.max(0, Math.min(newY, this.containerHeight)));
                },

                stopDrag() {
                    if (!this.isDragging) return;
                    this.isDragging = false;
                    this.detachWindowListeners();
                    this.syncToLivewire(true);
                }
            }"
        >
            <div class="cert-prev-toolbar">
                <p class="cert-prev-hint">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    Geser teks atau klik area sertifikat untuk mengatur posisi
                </p>

                <button type="button" x-on:click="centerPosition()" class="cert-prev-btn">
                    <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Posisikan ke Tengah
                </button>
            </div>

            <div class="cert-prev-stage" x-on:mousedown="placeAndDrag($event)" x-on:touchstart="placeAndDrag($event)">
                <img
                    x-ref="container"
                    src="{{ $imageUrl }}"
                    draggable="false"
                    style="display: block; width: 100%; height: auto; user-select: none; -webkit-user-select: none; pointer-events: none;"
                    alt="Template Sertifikat"
                    x-on:load="updateDimensions($event.target)"
                    x-on:error="imageError = true"
                >

                <div x-show="imageError" x-cloak class="cert-prev-error">
                    Gambar template gagal dimuat di browser. Pastikan file template tersedia dan dapat diakses.
                </div>

                <!-- Handle teks simulasi yang bisa di-drag -->
                <div
                    x-ref="handle"
                    x-show="!imageError"
                    x-on:mousedown="startDrag($event)"
                    x-on:touchstart="startDrag($event)"
                    :style="{
                        position: 'absolute',
                        left: ((x / containerWidth) * 100) + '%',
                        top: ((y / containerHeight) * 100) + '%',
                        transform: 'translate(-50%, -50%)',
                        zIndex: 2,
                        cursor: isDragging ? 'grabbing' : 'grab',
                        userSelect: 'none',
                        webkitUserSelect: 'none',
                        touchAction: 'none',
                        whiteSpace: 'nowrap',
                        border: '2px dashed #10b981',
                        backgroundColor: isDragging ? 'rgba(16, 185, 129, 0.24)' : 'rgba(16, 185, 129, 0.12)',
                        borderRadius: '6px',
                        padding: '4px 10px'
                    }"
                >
                    <div
                        style="pointer-events: none; text-align: center; line-height: 1.25; text-shadow: 0 1px 2px rgba(255,255,255,0.45);"
                        :style="{
                            fontFamily: `'${fontFamily}', sans-serif`,
                            fontSize: Math.max(8, fontSize * previewScale) + 'px',
                            color: fontColor,
                            fontWeight: fontBold ? 'bold' : 'normal'
                        }"
                    >
                        Dr. Ahmad Fauzi, M.Kom<br>
                        <span :style="{ fontSize: Math.max(7, fontSize * 0.8 * previewScale) + 'px' }">
                            NIDN. 0712345678
                        </span>
                    </div>
                </div>
            </div>

            <div class="cert-prev-meta">
                <div class="cert-prev-coords">
                    <label class="cert-prev-coord-label">
                        <span>Posisi X (px):</span>
                        <input
                            type="number"
                            x-model.number="x"
                            x-on:change="clampAndSync()"
                            min="0"
                            :max="containerWidth"
                            class="cert-prev-input"
                        >
                    </label>

                    <label class="cert-prev-coord-label">
                        <span>Posisi Y (px):</span>
                        <input
                            type="number"
                            x-model.number="y"
                            x-on:change="clampAndSync()"
                            min="0"
                            :max="containerHeight"
                            class="cert-prev-input"
                        >
                    </label>

                    <span x-show="justUpdated" x-cloak class="cert-prev-pill">
                        Posisi disinkronkan
                    </span>
                </div>

                <span class="cert-prev-res">
                    Resolusi Gambar: <strong x-text="containerWidth"></strong> &times; <strong x-text="containerHeight"></strong>px
                </span>
            </div>
        </div>
    @elseif ($missingFile)
        <div class="cert-prev-wrap">
            <div class="cert-prev-missing">
                <p style="font-size: 0.875rem; font-weight: 600; margin: 0 0 0.25rem;">
                    File template sertifikat sebelumnya tidak ditemukan di penyimpanan.
                </p>
                <p style="font-size: 0.75rem; opacity: 0.85; margin: 0;">
                    Silakan unggah ulang gambar template sertifikat untuk mengaktifkan Live Preview.
                </p>
            </div>
        </div>
    @else
        <div class="cert-prev-wrap">
            <div class="cert-prev-empty">
                <svg style="width: 2.5rem; height: 2.5rem; margin: 0 auto 0.5rem; opacity: 0.55;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                <p style="font-size: 0.875rem; font-weight: 500; margin: 0;">
                    Unggah template sertifikat terlebih dahulu untuk melihat preview.
                </p>
            </div>
        </div>
    @endif
</div>
