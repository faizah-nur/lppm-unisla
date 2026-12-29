@php
    $posterUrl = filled($event->poster_path)
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($event->poster_path)
        : null;

    $isOpen = $event->registration_start && $event->registration_end
        ? now()->between($event->registration_start, $event->registration_end)
        : false;
    $isClosed = $event->registration_end ? now()->gt($event->registration_end) : false;

    $statusLabel = $isOpen
        ? 'Pendaftaran Dibuka'
        : ($isClosed ? 'Pendaftaran Ditutup' : 'Belum Dibuka');
    $statusClass = $isOpen
        ? 'is-open'
        : ($isClosed ? 'is-closed' : 'is-upcoming');
@endphp

<div>
    <style>
        .ev-prev-root {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            color: #0f172a;
            font-size: 0.875rem;
            line-height: 1.55;
        }

        .dark .ev-prev-root {
            color: #f1f5f9;
        }

        .ev-prev-poster-box {
            position: relative;
            width: 100%;
            border-radius: 0.875rem;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background-color: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dark .ev-prev-poster-box {
            border-color: #334155;
            background-color: #0f172a;
        }

        .ev-prev-poster-box img {
            width: 100%;
            height: auto;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }

        .ev-prev-open-img {
            position: absolute;
            right: 0.75rem;
            bottom: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.375rem 0.7rem;
            border-radius: 0.5rem;
            background: rgba(15, 23, 42, 0.72);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            backdrop-filter: blur(4px);
            transition: background-color 0.15s ease;
        }

        .ev-prev-open-img:hover {
            background: rgba(6, 95, 70, 0.92);
        }

        .ev-prev-badge-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .ev-prev-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.25rem 0.7rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .ev-prev-badge.is-open {
            background-color: #d1fae5;
            color: #065f46;
        }

        .dark .ev-prev-badge.is-open {
            background-color: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }

        .ev-prev-badge.is-closed {
            background-color: #ffe4e6;
            color: #9f1239;
        }

        .dark .ev-prev-badge.is-closed {
            background-color: rgba(244, 63, 94, 0.2);
            color: #fda4af;
        }

        .ev-prev-badge.is-upcoming {
            background-color: #fef3c7;
            color: #92400e;
        }

        .dark .ev-prev-badge.is-upcoming {
            background-color: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
        }

        .ev-prev-title {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 800;
            line-height: 1.35;
            color: #0f172a;
        }

        .dark .ev-prev-title {
            color: #f8fafc;
        }

        .ev-prev-desc-card {
            padding: 1rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .dark .ev-prev-desc-card {
            border-color: #334155;
            background-color: #1e293b;
        }

        .ev-prev-section-label {
            display: block;
            margin: 0 0 0.4rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #047857;
        }

        .dark .ev-prev-section-label {
            color: #34d399;
        }

        .ev-prev-desc-text {
            margin: 0;
            white-space: pre-line;
            color: #334155;
            font-size: 0.875rem;
            line-height: 1.6;
        }

        .dark .ev-prev-desc-text {
            color: #cbd5e1;
        }

        .ev-prev-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.75rem;
        }

        @media (max-width: 640px) {
            .ev-prev-grid {
                grid-template-columns: 1fr;
            }
        }

        .ev-prev-info-card {
            padding: 0.85rem 0.95rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
        }

        .dark .ev-prev-info-card {
            border-color: #334155;
            background-color: #0f172a;
        }

        .ev-prev-info-card.is-highlight {
            border-color: #a7f3d0;
            background-color: #ecfdf5;
        }

        .dark .ev-prev-info-card.is-highlight {
            border-color: rgba(52, 211, 153, 0.32);
            background-color: rgba(16, 185, 129, 0.12);
        }

        .ev-prev-info-label {
            display: block;
            font-size: 0.6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .dark .ev-prev-info-label {
            color: #94a3b8;
        }

        .ev-prev-info-value {
            display: block;
            font-size: 0.875rem;
            font-weight: 700;
            color: #0f172a;
        }

        .dark .ev-prev-info-value {
            color: #f8fafc;
        }

        .ev-prev-location {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.8rem 0.95rem;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            color: #1e293b;
            font-weight: 600;
        }

        .dark .ev-prev-location {
            border-color: #334155;
            background-color: #0f172a;
            color: #e2e8f0;
        }

        .ev-prev-location svg {
            width: 1.125rem;
            height: 1.125rem;
            color: #059669;
            flex-shrink: 0;
        }

        .dark .ev-prev-location svg {
            color: #34d399;
        }

        .ev-prev-register-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.85rem;
            border-radius: 0.5rem;
            background-color: #059669;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease;
        }

        .ev-prev-register-link:hover {
            background-color: #047857;
        }
    </style>

    <div class="ev-prev-root">
        @if ($posterUrl)
            <div class="ev-prev-poster-box">
                <img src="{{ $posterUrl }}" alt="Brosur {{ $event->title }}">
                <a href="{{ $posterUrl }}" target="_blank" rel="noopener noreferrer" class="ev-prev-open-img">
                    <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    Buka Gambar Penuh
                </a>
            </div>
        @endif

        <div class="ev-prev-badge-row">
            <span class="ev-prev-badge {{ $statusClass }}">
                {{ $statusLabel }}
            </span>

            <a href="{{ route('event.register', $event->id) }}" target="_blank" rel="noopener noreferrer" class="ev-prev-register-link">
                Buka Halaman Pendaftaran
                <svg style="width: 0.875rem; height: 0.875rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>

        <h2 class="ev-prev-title">{{ $event->title }}</h2>

        <div class="ev-prev-desc-card">
            <span class="ev-prev-section-label">Deskripsi Event</span>
            <p class="ev-prev-desc-text">{{ $event->description ?: '-' }}</p>
        </div>

        <div>
            <span class="ev-prev-section-label">Lokasi</span>
            <div class="ev-prev-location">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>{{ $event->location ?: 'Belum ditentukan' }}</span>
            </div>
        </div>

        <div>
            <span class="ev-prev-section-label">Waktu &amp; Pelaksanaan</span>
            <div class="ev-prev-grid">
                <div class="ev-prev-info-card">
                    <span class="ev-prev-info-label">Mulai Pendaftaran</span>
                    <span class="ev-prev-info-value">
                        {{ $event->registration_start ? $event->registration_start->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                    </span>
                </div>

                <div class="ev-prev-info-card">
                    <span class="ev-prev-info-label">Selesai Pendaftaran</span>
                    <span class="ev-prev-info-value">
                        {{ $event->registration_end ? $event->registration_end->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                    </span>
                </div>

                <div class="ev-prev-info-card is-highlight">
                    <span class="ev-prev-info-label">Tanggal Pelaksanaan Event</span>
                    <span class="ev-prev-info-value">
                        {{ $event->event_date ? $event->event_date->translatedFormat('d F Y, H:i') . ' WIB' : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
