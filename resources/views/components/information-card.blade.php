@props(['info'])

@php
    $coverImage = $info->first_image ?? $info->image;
    $youtubeId = null;
    if ($info->youtube_url) {
        preg_match(
            '%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i',
            $info->youtube_url,
            $match,
        );
        $youtubeId = $match[1] ?? null;
    }
    $categoryLabel = filled($info->category) ? $info->category : 'Kegiatan';
@endphp

<div
    class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:shadow-xl hover:border-emerald-300 transition-all duration-300 flex flex-col group">

    <!-- Bagian Atas: Gambar / YouTube -->
    <a href="{{ route('informasi.detail', $info->id) }}" wire:navigate
        class="block aspect-[16/10] bg-gray-100 overflow-hidden relative cursor-pointer">
        @if ($youtubeId)
            <img src="https://img.youtube.com/vi/{{ $youtubeId }}/hqdefault.jpg"
                alt="{{ $info->title }}"
                loading="lazy" decoding="async"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            <!-- Ikon Play -->
            <div
                class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition-colors">
                <div class="w-14 h-14 bg-white/90 rounded-full flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-emerald-600 ml-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z" />
                    </svg>
                </div>
            </div>
        @elseif ($coverImage)
            <img src="{{ Storage::url($coverImage) }}" alt="{{ $info->title }}"
                loading="lazy" decoding="async"
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
            </div>
        @endif

        <!-- Tag Badge Kategori -->
        <div
            class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm text-emerald-800 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-emerald-100 uppercase tracking-wider shadow-sm">
            {{ $categoryLabel }}
        </div>
    </a>

    <!-- Bagian Bawah: Teks -->
    <div class="p-6 flex-1 flex flex-col">
        <!-- Tanggal -->
        <div class="flex items-center gap-1.5 text-xs text-gray-500 mb-3">
            <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                </path>
            </svg>
            <span>{{ \Carbon\Carbon::parse($info->published_at)->translatedFormat('d F Y') }}</span>
        </div>

        <!-- Judul -->
        <a href="{{ route('informasi.detail', $info->id) }}" wire:navigate class="block">
            <h3
                class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 leading-snug group-hover:text-emerald-700 transition-colors">
                {{ $info->title }}
            </h3>
        </a>

        <!-- Cuplikan Konten -->
        <p class="text-gray-600 text-sm mb-6 line-clamp-3 leading-relaxed">
            {{ Str::limit(strip_tags($info->content), 120) }}
        </p>

        <!-- Footer -->
        <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0">
                <span class="text-xs font-semibold text-emerald-700 truncate">{{ $categoryLabel }}</span>
                @if (! empty($info->source_url))
                    <a href="{{ $info->source_url }}" target="_blank" rel="noopener noreferrer"
                        title="Buka Sumber Informasi Asli"
                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-2 py-0.5 rounded-md border border-blue-200 transition-colors shrink-0">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                            </path>
                        </svg>
                        Sumber
                    </a>
                @endif
            </div>

            <a href="{{ route('informasi.detail', $info->id) }}" wire:navigate
                class="inline-flex items-center gap-1.5 text-emerald-700 font-semibold text-sm hover:text-emerald-800 transition-colors group-hover:gap-2.5 shrink-0">
                Baca Selengkapnya
                <svg class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</div>
