<div
    x-data="{
        activeEvent: null,
        openPreview(payload) {
            this.activeEvent = payload;
            document.body.classList.add('overflow-hidden');
        },
        closePreview() {
            this.activeEvent = null;
            document.body.classList.remove('overflow-hidden');
        }
    }"
    x-on:keydown.escape.window="if (activeEvent) closePreview()"
>
    @if ($events->count() > 0)
        <section id="event" class="py-16 bg-gray-50 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                @if (session()->has('event_success'))
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        class="mb-8 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 flex items-start justify-between gap-3 shadow-sm"
                        role="alert"
                    >
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-600 text-white shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-bold text-emerald-950">Pendaftaran Berhasil!</p>
                                <p class="text-sm text-emerald-800 mt-0.5">{{ session('event_success') }}</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            x-on:click="show = false"
                            class="text-emerald-600 hover:text-emerald-900 p-1 rounded-lg transition-colors shrink-0"
                            aria-label="Tutup notifikasi"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                <div class="text-center mb-10">
                    <span class="inline-block text-xs font-bold tracking-[0.2em] uppercase text-emerald-600 mb-3">Agenda
                        Mendatang</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-emerald-950 mb-4">Event &amp; Seminar</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Ikuti berbagai kegiatan menarik dari LPPM Unisla.</p>
                </div>

                <div data-pagination-section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 scroll-mt-24">
                    @foreach ($events as $event)
                        @php
                            $posterUrl = filled($event->poster_path)
                                ? Storage::disk('public')->url($event->poster_path)
                                : '';
                            $isRegistrationOpen = $event->registration_start && $event->registration_end
                                ? now()->between($event->registration_start, $event->registration_end)
                                : false;
                            $isClosed = $event->registration_end ? now()->gt($event->registration_end) : false;
                            $statusKey = $isRegistrationOpen ? 'open' : ($isClosed ? 'closed' : 'upcoming');
                            $statusLabel = $isRegistrationOpen
                                ? 'Pendaftaran Dibuka'
                                : ($isClosed ? 'Pendaftaran Ditutup' : 'Pendaftaran Belum Dibuka');

                            $previewPayload = [
                                'id' => $event->id,
                                'title' => $event->title,
                                'description' => $event->description ?? '',
                                'location' => $event->location ?: 'Belum ditentukan',
                                'poster_url' => $posterUrl,
                                'registration_start' => $event->registration_start
                                    ? $event->registration_start->translatedFormat('d F Y, H:i') . ' WIB'
                                    : '-',
                                'registration_end' => $event->registration_end
                                    ? $event->registration_end->translatedFormat('d F Y, H:i') . ' WIB'
                                    : '-',
                                'event_date' => $event->event_date
                                    ? $event->event_date->translatedFormat('d F Y, H:i') . ' WIB'
                                    : '-',
                                'status_key' => $statusKey,
                                'status_label' => $statusLabel,
                                'register_url' => route('event.register', $event->id),
                            ];
                        @endphp

                        <article
                            class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 flex flex-col border border-gray-100 hover:border-emerald-200 overflow-hidden group">
                            <!-- Poster (klik untuk preview brosur) -->
                            <button
                                type="button"
                                x-on:click="openPreview(@js($previewPayload))"
                                class="h-48 w-full overflow-hidden bg-gray-100 relative text-left cursor-pointer focus:outline-none focus:ring-2 focus:ring-inset focus:ring-emerald-500"
                                aria-label="Lihat brosur {{ $event->title }}"
                            >
                                <img src="{{ $posterUrl }}" alt="{{ $event->title }}" loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                <span
                                    class="absolute inset-0 bg-emerald-950/0 group-hover:bg-emerald-950/35 transition-colors duration-300 flex items-center justify-center">
                                    <span
                                        class="opacity-0 group-hover:opacity-100 transition-opacity duration-200 inline-flex items-center gap-1.5 rounded-full bg-white/95 text-emerald-900 text-xs font-semibold px-3.5 py-1.5 shadow-md">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Lihat Brosur
                                    </span>
                                </span>
                            </button>

                            <!-- Body -->
                            <div class="p-6 flex-grow flex flex-col">
                                <!-- Tanggal Pelaksanaan -->
                                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-2">
                                    {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}
                                </span>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2">{{ $event->title }}</h3>
                                <p class="text-gray-500 text-sm mb-4 line-clamp-3">{{ $event->description }}</p>

                                <!-- Info Pendaftaran -->
                                <div class="mt-auto pt-4 border-t border-gray-100">
                                    @if (filled($event->location))
                                        <div class="flex items-center gap-2 text-xs text-gray-500 mb-2">
                                            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span class="truncate">{{ $event->location }}</span>
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-4">
                                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>Pendaftaran:
                                            {{ \Carbon\Carbon::parse($event->registration_start)->format('d M') }} -
                                            {{ \Carbon\Carbon::parse($event->registration_end)->format('d M Y') }}</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button
                                            type="button"
                                            x-on:click="openPreview(@js($previewPayload))"
                                            class="inline-flex items-center justify-center gap-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-semibold py-2.5 px-3.5 rounded-xl transition-colors text-sm shrink-0"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Detail
                                        </button>

                                        @if ($isRegistrationOpen)
                                            <a href="{{ route('event.register', $event->id) }}"
                                                class="flex-1 text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm">
                                                Daftar Sekarang
                                            </a>
                                        @elseif ($isClosed)
                                            <button disabled
                                                class="flex-1 text-center bg-gray-200 text-gray-500 font-semibold py-2.5 px-4 rounded-xl cursor-not-allowed text-sm">
                                                Ditutup
                                            </button>
                                        @else
                                            <button disabled
                                                class="flex-1 text-center bg-gray-200 text-gray-500 font-semibold py-2.5 px-4 rounded-xl cursor-not-allowed text-sm">
                                                Belum Dibuka
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($events->hasPages())
                    <div class="mt-10">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </section>

        <!-- MODAL PREVIEW BROSUR & DETAIL EVENT -->
        <div
            x-show="activeEvent"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-950/70 backdrop-blur-sm"
            x-on:click.self="closePreview()"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="activeEvent"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative w-full max-w-3xl max-h-[90vh] bg-white rounded-2xl shadow-2xl border border-slate-200 flex flex-col overflow-hidden"
            >
                <!-- Header Modal -->
                <div class="flex items-start justify-between gap-4 px-5 sm:px-6 py-4 border-b border-slate-100 bg-white shrink-0">
                    <div class="min-w-0">
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold mb-1.5"
                            :class="{
                                'bg-emerald-100 text-emerald-800': activeEvent?.status_key === 'open',
                                'bg-rose-100 text-rose-800': activeEvent?.status_key === 'closed',
                                'bg-amber-100 text-amber-800': activeEvent?.status_key === 'upcoming',
                            }"
                            x-text="activeEvent?.status_label"
                        ></span>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug" x-text="activeEvent?.title"></h3>
                    </div>
                    <button
                        type="button"
                        x-on:click="closePreview()"
                        class="w-9 h-9 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors shrink-0"
                        aria-label="Tutup modal"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Body Modal (Scrollable) -->
                <div class="overflow-y-auto p-5 sm:p-6 space-y-5">
                    <!-- Gambar Brosur (ditampilkan utuh tanpa crop) -->
                    <template x-if="activeEvent?.poster_url">
                        <div class="relative rounded-xl overflow-hidden border border-slate-200 bg-slate-100 flex items-center justify-center">
                            <img
                                :src="activeEvent.poster_url"
                                :alt="'Brosur ' + (activeEvent?.title || '')"
                                class="w-full h-auto max-w-full object-contain block"
                            >
                            <a
                                :href="activeEvent.poster_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="absolute right-3 bottom-3 inline-flex items-center gap-1.5 rounded-lg bg-slate-900/75 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 backdrop-blur-sm transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                Buka Ukuran Penuh
                            </a>
                        </div>
                    </template>

                    <!-- Deskripsi -->
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 mb-1.5">Deskripsi Event</p>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line" x-text="activeEvent?.description || '-'"></p>
                    </div>

                    <!-- Lokasi -->
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 mb-1.5">Lokasi</p>
                        <div class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-800">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span x-text="activeEvent?.location"></span>
                        </div>
                    </div>

                    <!-- Waktu & Pelaksanaan -->
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 mb-1.5">Waktu &amp; Pelaksanaan</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                    Mulai Pendaftaran
                                </span>
                                <span class="block text-sm font-bold text-slate-900" x-text="activeEvent?.registration_start"></span>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                    Selesai Pendaftaran
                                </span>
                                <span class="block text-sm font-bold text-slate-900" x-text="activeEvent?.registration_end"></span>
                            </div>

                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3.5">
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-700 mb-1">
                                    Tanggal Pelaksanaan
                                </span>
                                <span class="block text-sm font-bold text-emerald-950" x-text="activeEvent?.event_date"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Modal -->
                <div class="flex flex-wrap items-center justify-end gap-2.5 px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50 shrink-0">
                    <button
                        type="button"
                        x-on:click="closePreview()"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-sm font-semibold px-4 py-2 transition-colors"
                    >
                        Tutup
                    </button>

                    <template x-if="activeEvent?.status_key === 'open'">
                        <a
                            :href="activeEvent.register_url"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2 transition-colors shadow-sm"
                        >
                            Daftar Sekarang
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </template>

                    <template x-if="activeEvent?.status_key !== 'open'">
                        <button
                            type="button"
                            disabled
                            class="inline-flex items-center justify-center rounded-xl bg-slate-200 text-slate-500 text-sm font-semibold px-5 py-2 cursor-not-allowed"
                            x-text="activeEvent?.status_label"
                        ></button>
                    </template>
                </div>
            </div>
        </div>
    @endif
</div>
