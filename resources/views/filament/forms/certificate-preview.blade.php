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
    $safeFontColor = filled($font_color ?? null) ? $font_color : '#000000';
    $safeFontFamily = filled($font_family ?? null) ? $font_family : 'Arial';
    $safeFontBold = (bool) ($font_bold ?? false);
    $safeX = is_numeric($x_pos ?? null) ? (int) $x_pos : 500;
    $safeY = is_numeric($y_pos ?? null) ? (int) $y_pos : 400;
@endphp

<div x-data="{
    x: @js($safeX),
    y: @js($safeY),
    isDragging: false,
    offsetX: 0,
    offsetY: 0,
    containerWidth: 1920,
    containerHeight: 1080,
    renderedWidth: 0,
    imageError: false,
    resizeObserver: null,
    _moveHandler: null,
    _upHandler: null,

    init() {
        this.x = Number.isFinite(Number(this.x)) ? Number(this.x) : 500;
        this.y = Number.isFinite(Number(this.y)) ? Number(this.y) : 400;

        this.$nextTick(() => {
            this.bindImageObserver();
        });
    },

    destroy() {
        this.detachWindowListeners();
        if (this.resizeObserver) {
            this.resizeObserver.disconnect();
            this.resizeObserver = null;
        }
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
        if (!img) return;
        this.imageError = false;
        this.containerWidth = img.naturalWidth || 1920;
        this.containerHeight = img.naturalHeight || 1080;
        this.renderedWidth = img.getBoundingClientRect().width || 0;
        this.x = Math.round(Math.max(0, Math.min(Number(this.x) || 0, this.containerWidth)));
        this.y = Math.round(Math.max(0, Math.min(Number(this.y) || 0, this.containerHeight)));
        this.applyHandlePosition();
    },

    get previewScale() {
        if (!this.containerWidth || !this.renderedWidth) return 1;
        return this.renderedWidth / this.containerWidth;
    },

    applyHandlePosition() {
        const handle = this.$refs.handle;
        if (!handle || !this.containerWidth || !this.containerHeight) return;
        handle.style.left = `${(this.x / this.containerWidth) * 100}%`;
        handle.style.top = `${(this.y / this.containerHeight) * 100}%`;
    },

    centerPosition() {
        this.x = Math.round(this.containerWidth / 2);
        this.y = Math.round(this.containerHeight / 2);
        this.applyHandlePosition();
        this.syncToLivewire();
    },

    clampAndSync() {
        this.x = Math.round(Math.max(0, Math.min(Number(this.x) || 0, this.containerWidth)));
        this.y = Math.round(Math.max(0, Math.min(Number(this.y) || 0, this.containerHeight)));
        this.applyHandlePosition();
        this.syncToLivewire();
    },

    syncToLivewire() {
        const roundedX = Math.round(Number(this.x) || 0);
        const roundedY = Math.round(Number(this.y) || 0);
        this.x = roundedX;
        this.y = roundedY;

        if (typeof $wire !== 'undefined' && $wire) {
            $wire.set('data.cert_x_position', roundedX);
            $wire.set('data.cert_y_position', roundedY);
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

        window.addEventListener('mousemove', this._moveHandler);
        window.addEventListener('mouseup', this._upHandler);
        window.addEventListener('touchmove', this._moveHandler, { passive: false });
        window.addEventListener('touchend', this._upHandler);
        window.addEventListener('touchcancel', this._upHandler);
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
    },

    startDrag(e) {
        const img = this.$refs.container;
        if (!img) return;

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
        const handle = this.$refs.handle;
        if (handle && (e.target === handle || handle.contains(e.target))) {
            return;
        }

        const img = this.$refs.container;
        if (!img) return;

        const rect = img.getBoundingClientRect();
        if (!rect.width || !rect.height) return;

        if (e.cancelable) e.preventDefault();

        const point = this.getPoint(e);
        const scaleX = this.containerWidth / rect.width;
        const scaleY = this.containerHeight / rect.height;

        this.x = Math.round(Math.max(0, Math.min((point.clientX - rect.left) * scaleX, this.containerWidth)));
        this.y = Math.round(Math.max(0, Math.min((point.clientY - rect.top) * scaleY, this.containerHeight)));
        this.applyHandlePosition();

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
        this.applyHandlePosition();
    },

    stopDrag() {
        if (!this.isDragging) return;
        this.isDragging = false;
        this.detachWindowListeners();
        this.syncToLivewire();
    }
}" x-init="init()"
    style="margin-top: 1rem; padding: 1rem; border-radius: 0.75rem; border: 1px solid #e5e7eb; background: #f9fafb;"
    class="dark:bg-gray-800 dark:border-gray-700">

    @if ($imageUrl)
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.75rem;">
            <p class="text-xs text-gray-500 dark:text-gray-400 font-bold uppercase tracking-wider flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                Geser teks atau klik area sertifikat untuk mengatur posisi
            </p>

            <button type="button" x-on:click="centerPosition()"
                style="padding: 0.375rem 0.75rem; font-size: 0.75rem; font-weight: 600; border-radius: 0.5rem; border: 1px solid #d1d5db; background: #ffffff; color: #374151; cursor: pointer;"
                class="hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                Posisikan ke Tengah
            </button>
        </div>

        <div x-on:mousedown="placeAndDrag($event)" x-on:touchstart="placeAndDrag($event)"
            style="position: relative; display: block; width: 100%; overflow: hidden; border-radius: 0.5rem; border: 1px solid #d1d5db; background: #f3f4f6; user-select: none; -webkit-user-select: none; touch-action: none; cursor: crosshair;">
            <img wire:key="cert-preview-img-{{ md5($imageUrl) }}" x-ref="container" src="{{ $imageUrl }}"
                x-init="$nextTick(() => bindImageObserver())" draggable="false"
                style="display: block; width: 100%; height: auto; user-select: none; -webkit-user-select: none; pointer-events: none;"
                alt="Template Sertifikat" x-on:load="updateDimensions($event.target)" x-on:error="imageError = true">

            <div x-show="imageError" x-cloak
                style="padding: 1.5rem; text-align: center; font-size: 0.875rem; color: #dc2626; background: #fef2f2;">
                Gambar template gagal dimuat di browser. Pastikan file template tersedia dan dapat diakses.
            </div>

            <!-- Teks yang bisa di-drag -->
            <div x-ref="handle" x-show="!imageError" x-on:mousedown="startDrag($event)"
                x-on:touchstart="startDrag($event)"
                :style="{
                    position: 'absolute',
                    left: ((x / containerWidth) * 100) + '%',
                    top: ((y / containerHeight) * 100) + '%',
                    transform: 'translate(-50%, -50%)',
                    zIndex: 20,
                    cursor: isDragging ? 'grabbing' : 'grab',
                    userSelect: 'none',
                    webkitUserSelect: 'none',
                    touchAction: 'none',
                    whiteSpace: 'nowrap',
                    border: '2px dashed #10b981',
                    backgroundColor: isDragging ? 'rgba(16, 185, 129, 0.22)' : 'rgba(16, 185, 129, 0.12)',
                    borderRadius: '6px',
                    padding: '4px 10px'
                }">

                <!-- Teks Preview -->
                <div style="pointer-events: none; text-align: center; line-height: 1.25; text-shadow: 0 1px 2px rgba(255,255,255,0.4);"
                    :style="{
                        fontFamily: `'{{ e($safeFontFamily) }}', sans-serif`,
                        fontSize: Math.max(8, {{ $safeFontSize }} * previewScale) + 'px',
                        color: '{{ e($safeFontColor) }}',
                        fontWeight: '{{ $safeFontBold ? 'bold' : 'normal' }}'
                    }">
                    Dr. Ahmad Fauzi, M.Kom<br>
                    <span :style="{ fontSize: Math.max(7, {{ $safeFontSize }} * 0.8 * previewScale) + 'px' }">
                        NIDN. 0712345678
                    </span>
                </div>
            </div>
        </div>

        <div
            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-top: 0.75rem; font-size: 0.75rem; color: #6b7280;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                <label style="display: inline-flex; align-items: center; gap: 0.375rem;">
                    <span>Posisi X (px):</span>
                    <input type="number" x-model.number="x" x-on:change="clampAndSync()" min="0"
                        :max="containerWidth"
                        style="width: 5.5rem; padding: 0.25rem 0.5rem; border-radius: 0.375rem; border: 1px solid #d1d5db; background: #ffffff; color: #111827; font-size: 0.75rem; font-weight: 600;">
                </label>

                <label style="display: inline-flex; align-items: center; gap: 0.375rem;">
                    <span>Posisi Y (px):</span>
                    <input type="number" x-model.number="y" x-on:change="clampAndSync()" min="0"
                        :max="containerHeight"
                        style="width: 5.5rem; padding: 0.25rem 0.5rem; border-radius: 0.375rem; border: 1px solid #d1d5db; background: #ffffff; color: #111827; font-size: 0.75rem; font-weight: 600;">
                </label>
            </div>

            <span>
                Resolusi Gambar: <strong x-text="containerWidth"></strong> &times; <strong
                    x-text="containerHeight"></strong>px
            </span>
        </div>
    @elseif ($missingFile)
        <div
            style="text-align: center; padding: 2rem 1rem; border-radius: 0.5rem; border: 2px dashed #fcd34d; background: #fffbeb; color: #b45309;">
            <p class="text-sm font-semibold mb-1">File template sertifikat sebelumnya tidak ditemukan di penyimpanan.</p>
            <p class="text-xs opacity-80">Silakan unggah ulang gambar template sertifikat untuk mengaktifkan Live Preview.</p>
        </div>
    @else
        <div
            style="text-align: center; padding: 2rem 1rem; border-radius: 0.5rem; border: 2px dashed #d1d5db; background: #ffffff; color: #9ca3af;">
            <svg class="w-10 h-10 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                </path>
            </svg>
            <p class="text-sm font-medium">Unggah template sertifikat terlebih dahulu untuk melihat preview.</p>
        </div>
    @endif
</div>
