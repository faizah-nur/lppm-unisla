@section('title', 'Direktori Buku - litbangpemas')

<div class="bg-gray-50 min-h-screen"
    x-data="{
        showBookModal: false,
        selectedBook: null,
        openBook(raw) {
            try {
                this.selectedBook = JSON.parse(raw);
                this.showBookModal = true;
            } catch (e) {
                this.selectedBook = null;
            }
        },
        closeBook() {
            this.showBookModal = false;
        }
    }"
    @keydown.escape.window="closeBook()">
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
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            </div>

            <!-- Judul Utama -->
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4">
                Direktori <span
                    class="bg-gradient-to-r from-yellow-300 to-emerald-300 bg-clip-text text-transparent">Karya
                    Buku</span>
            </h1>

            <!-- Deskripsi -->
            <p class="text-emerald-100/80 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Koleksi buku referensi, monograf, dan buku ajar yang ditulis dan diterbitkan oleh sivitas akademika
                Universitas Islam Lamongan.
            </p>
        </div>
    </div>

    <!-- KONTEN UTAMA -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-12">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-emerald-600 transition-colors"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="Cari judul buku, penulis, atau ISBN..."
                    class="w-full pl-12 pr-4 py-3.5 bg-white border border-gray-300 rounded-2xl shadow-sm focus:border-emerald-500 focus:ring-emerald-500 text-sm transition-all">
            </div>
        </div>

        <!-- Grid Buku (Cover Interaktif + Modal Detail) -->
        <div data-pagination-section class="scroll-mt-24">
        @if ($books->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5 sm:gap-6">
                @foreach ($books as $book)
                    @php
                        $bookPayload = [
                            'title' => $book->title,
                            'author' => $book->author,
                            'category' => $book->category ?? 'Buku Umum',
                            'isbn' => $book->isbn,
                            'publisher' => $book->publisher,
                            'city' => $book->city,
                            'year' => $book->year,
                            'pages' => $book->pages,
                            'cover_url' => $book->cover_image ? Storage::url($book->cover_image) : null,
                            'gdrive_url' => ($book->gdrive_url && $book->show_gdrive_public) ? $book->gdrive_url : null,
                        ];
                    @endphp
                    <button type="button"
                        data-book="{{ json_encode($bookPayload, JSON_UNESCAPED_UNICODE) }}"
                        @click="openBook($el.dataset.book)"
                        title="Klik untuk melihat detail: {{ $book->title }}"
                        class="group relative w-full text-left bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-200 hover:border-emerald-400 overflow-hidden transition-all duration-300 hover:-translate-y-1 cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500">

                        <!-- Cover -->
                        <div class="aspect-[2/3] bg-gray-100 relative overflow-hidden">
                            @if ($book->cover_image)
                                <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}"
                                    loading="lazy" decoding="async"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div class="flex flex-col items-center justify-center h-full p-4 text-center bg-gradient-to-br from-emerald-50 to-gray-100 text-emerald-900">
                                    <svg class="w-10 h-10 text-emerald-500/70 mb-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                    <span class="text-xs font-bold leading-snug line-clamp-4">{{ $book->title }}</span>
                                </div>
                            @endif

                            <!-- Badge Tahun -->
                            <div
                                class="absolute top-2.5 right-2.5 bg-black/70 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-md z-10">
                                {{ $book->year }}
                            </div>

                            <!-- Overlay Hover: Penanda Dapat Diklik + Judul Lengkap -->
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/60 to-emerald-950/20 opacity-0 group-hover:opacity-100 group-focus-visible:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-3.5 z-20">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="inline-block bg-amber-400 text-emerald-950 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase tracking-wider">
                                        {{ $book->category ?? 'Buku Umum' }}
                                    </span>
                                </div>

                                <div class="space-y-2.5">
                                    <p class="text-white text-xs sm:text-sm font-bold leading-snug">
                                        {{ $book->title }}
                                    </p>
                                    <span
                                        class="inline-flex items-center gap-1.5 bg-white text-emerald-900 font-semibold text-xs px-3 py-1.5 rounded-full shadow-md">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Lihat Detail
                                    </span>
                                </div>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $books->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-20 bg-white rounded-2xl border border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900">Buku tidak ditemukan</h3>
                <p class="mt-1 text-sm text-gray-500">Coba gunakan kata kunci pencarian yang lain.</p>
            </div>
        @endif
        </div>

    </div>

    <!-- Modal Detail Buku -->
    <div x-show="showBookModal" x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-gray-950/70 backdrop-blur-xs"
        @click.self="closeBook()"
        role="dialog" aria-modal="true" aria-labelledby="book-modal-title">

        <div x-show="showBookModal"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100 translate-y-0"
            x-transition:leave-end="opacity-0 scale-95 translate-y-2"
            class="relative w-full max-w-3xl max-h-[90vh] overflow-y-auto bg-white rounded-3xl shadow-2xl border border-gray-200 p-6 sm:p-8">

            <!-- Tombol Tutup -->
            <button type="button" @click="closeBook()" aria-label="Tutup modal detail buku"
                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-900 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <template x-if="selectedBook">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 sm:gap-8 items-start">
                    <!-- Cover Buku di Modal -->
                    <div class="md:col-span-5">
                        <div class="aspect-[2/3] rounded-2xl overflow-hidden bg-gray-100 border border-gray-200 shadow-sm max-w-[260px] mx-auto md:max-w-none">
                            <template x-if="selectedBook.cover_url">
                                <img :src="selectedBook.cover_url" :alt="selectedBook.title"
                                    class="w-full h-full object-cover">
                            </template>
                            <template x-if="!selectedBook.cover_url">
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-emerald-50 to-gray-100 text-emerald-800">
                                    <svg class="w-12 h-12 text-emerald-500/70 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                        </path>
                                    </svg>
                                    <span class="text-xs font-medium text-gray-500">Sampul belum tersedia</span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Detail Lengkap Buku -->
                    <div class="md:col-span-7 pr-2 sm:pr-4">
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="inline-block bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider"
                                x-text="selectedBook.category || 'Buku Umum'"></span>
                            <span class="inline-block bg-gray-100 text-gray-700 border border-gray-200 text-xs font-semibold px-3 py-1 rounded-full"
                                x-text="'Tahun ' + (selectedBook.year || '-')"></span>
                        </div>

                        <h2 id="book-modal-title"
                            class="text-xl sm:text-2xl font-bold text-gray-950 leading-snug mb-3"
                            x-text="selectedBook.title"></h2>

                        <div class="mb-5 pb-5 border-b border-gray-100">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Penulis / Author</p>
                            <p class="text-sm text-gray-800 font-medium leading-relaxed" x-text="selectedBook.author || '-'"></p>
                        </div>

                        <dl class="grid grid-cols-2 gap-4 text-sm mb-6">
                            <div>
                                <dt class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">ISBN</dt>
                                <dd class="font-semibold text-gray-800" x-text="selectedBook.isbn || '-'"></dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Penerbit</dt>
                                <dd class="font-semibold text-gray-800" x-text="selectedBook.publisher || '-'"></dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Kota Terbit</dt>
                                <dd class="font-semibold text-gray-800" x-text="selectedBook.city || '-'"></dd>
                            </div>
                            <div>
                                <dt class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Jumlah Halaman</dt>
                                <dd class="font-semibold text-gray-800"
                                    x-text="selectedBook.pages ? selectedBook.pages + ' halaman' : '-'"></dd>
                            </div>
                        </dl>

                        <!-- Tautan GDrive (Hanya tampil jika diizinkan publik) -->
                        <template x-if="selectedBook.gdrive_url">
                            <div class="pt-4 border-t border-gray-100">
                                <a :href="selectedBook.gdrive_url" target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center w-full sm:w-auto gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-semibold transition-colors shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                    </svg>
                                    <span>Buka Google Drive</span>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>
