<div
    x-data="{
        isOpen: false,
        images: [],
        activeIndex: 0,
        title: '',
        open(detail) {
            this.images = Array.isArray(detail.images) && detail.images.length > 0
                ? detail.images
                : (detail.url ? [detail.url] : []);
            const idx = detail.url ? this.images.indexOf(detail.url) : 0;
            this.activeIndex = idx >= 0 ? idx : 0;
            this.title = detail.title || 'Pratinjau Gambar';
            this.isOpen = this.images.length > 0;
        },
        close() {
            this.isOpen = false;
        },
        prev() {
            if (this.images.length > 1) {
                this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
            }
        },
        next() {
            if (this.images.length > 1) {
                this.activeIndex = (this.activeIndex + 1) % this.images.length;
            }
        }
    }"
    @open-image-modal.window="open($event.detail)"
    @keydown.escape.window="close()"
    @keydown.left.window="if (isOpen) prev()"
    @keydown.right.window="if (isOpen) next()"
    x-show="isOpen"
    style="display: none;"
    class="fixed inset-0 z-[999] overflow-y-auto"
    role="dialog"
    aria-modal="true"
>
    <div x-show="isOpen" x-transition.opacity @click="close()"
        class="fixed inset-0 bg-gray-900/85 backdrop-blur-sm"></div>

    <div class="flex min-h-full items-center justify-center p-4">
        <div x-show="isOpen" x-transition @click.stop
            class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col">
            <!-- Header Modal -->
            <div class="flex justify-between items-center px-5 py-3.5 border-b border-gray-100 bg-white">
                <div class="flex items-center gap-3 min-w-0">
                    <h3 class="font-bold text-gray-800 truncate" x-text="title"></h3>
                    <template x-if="images.length > 1">
                        <span
                            class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full border border-emerald-200 shrink-0"
                            x-text="(activeIndex + 1) + ' / ' + images.length"></span>
                    </template>
                </div>
                <button type="button" @click="close()"
                    class="text-gray-500 hover:text-red-500 p-1 rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Konten Gambar -->
            <div class="relative bg-gray-950 flex items-center justify-center p-4 min-h-[50vh] max-h-[82vh]">
                <img :src="images[activeIndex]" :alt="title"
                    class="max-h-[76vh] max-w-full object-contain rounded-lg">

                <!-- Tombol Prev / Next jika gambar > 1 -->
                <template x-if="images.length > 1">
                    <div>
                        <button type="button" @click="prev()"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-gray-800 shadow-lg flex items-center justify-center transition-all cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button type="button" @click="next()"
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
