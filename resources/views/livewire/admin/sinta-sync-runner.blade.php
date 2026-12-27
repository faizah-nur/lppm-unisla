@php
    $pageProcessed = $pageTotal > 0 ? max(0, $pageTotal - count($pendingAuthors)) : 0;
    $pagePercent = $pageTotal > 0 ? (int) round(($pageProcessed / $pageTotal) * 100) : 0;
    $hasError = filled($errorMessage);
    $badgeLabel = match (true) {
        $isRunning => 'Berjalan',
        $isCompleted => 'Selesai',
        $hasError => 'Error',
        $totalSaved > 0 || $totalFailed > 0 => 'Dihentikan',
        default => 'Siap',
    };
@endphp

<div
    class="sinta-sync-root"
    x-data="{
        running: @entangle('isRunning'),
        saved: @entangle('totalSaved'),
        completed: @entangle('isCompleted'),
        active: true,
        looping: false,
        clientError: null,
        init() {
            this.$watch('running', (val) => {
                if (val && this.active) {
                    this.clientError = null;
                    this.loopStep();
                }
            });
        },
        destroy() {
            const shouldRefresh = this.saved > 0 && !this.completed;
            this.active = false;
            if (shouldRefresh && window.Livewire) {
                window.Livewire.dispatch('sinta-sync-finished');
            }
        },
        async loopStep() {
            if (this.looping) return;
            this.looping = true;
            try {
                while (this.active && this.running && this.$el.isConnected) {
                    await $wire.processNextStep();
                }
            } catch (err) {
                if (this.active && this.$el.isConnected) {
                    this.clientError = 'Koneksi terputus atau terjadi gangguan pada server. Data yang sudah tersimpan tetap aman. Klik Hentikan Proses lalu coba lagi.';
                }
            } finally {
                this.looping = false;
            }
        }
    }"
>
    <div class="sinta-sync-field">
        <label for="sinta-affiliation-id" class="sinta-sync-label">
            ID Afiliasi SINTA
        </label>
        <input
            id="sinta-affiliation-id"
            type="text"
            wire:model="affiliationId"
            placeholder="Contoh: 2093"
            @disabled($isRunning)
            class="sinta-sync-input"
        >
    </div>

    <div class="sinta-sync-status {{ $isCompleted ? 'is-completed' : '' }} {{ $hasError ? 'has-error' : '' }}" x-bind:class="clientError ? 'has-error' : ''">
        <div class="sinta-sync-status-header">
            <span class="sinta-sync-status-title">
                <span class="sinta-sync-dot {{ $isRunning ? 'is-running' : ($isCompleted ? 'is-completed' : ($hasError ? 'has-error' : '')) }}" x-bind:class="clientError ? 'has-error' : ''"></span>
                Status Sinkronisasi
            </span>
            <span class="sinta-sync-badge {{ $isRunning ? 'is-running' : ($isCompleted ? 'is-completed' : ($hasError ? 'has-error' : '')) }}">
                {{ $badgeLabel }}
            </span>
        </div>

        <div class="sinta-sync-stats">
            <div class="sinta-sync-stat">
                <span class="sinta-sync-stat-label">Halaman</span>
                <span class="sinta-sync-stat-value">{{ $activePage > 0 ? $activePage : '-' }}</span>
            </div>
            <div class="sinta-sync-stat">
                <span class="sinta-sync-stat-label">Tersimpan</span>
                <span class="sinta-sync-stat-value is-success">{{ $totalSaved }}</span>
            </div>
            <div class="sinta-sync-stat">
                <span class="sinta-sync-stat-label">Gagal</span>
                <span class="sinta-sync-stat-value {{ $totalFailed > 0 ? 'is-danger' : '' }}">{{ $totalFailed }}</span>
            </div>
        </div>

        @if ($isRunning || $isCompleted)
            <div class="sinta-sync-progress-track">
                @if ($isCompleted)
                    <div class="sinta-sync-progress-bar" style="width: 100%;"></div>
                @elseif ($pageTotal > 0)
                    <div class="sinta-sync-progress-bar" style="width: {{ $pagePercent }}%;"></div>
                @else
                    <div class="sinta-sync-progress-bar is-indeterminate"></div>
                @endif
            </div>
        @endif

        <p class="sinta-sync-message">{{ $statusText }}</p>

        @if ($hasError)
            <div class="sinta-sync-error">{{ $errorMessage }}</div>
        @endif

        <div class="sinta-sync-error" x-show="clientError" x-cloak x-text="clientError"></div>
    </div>

    <div class="sinta-sync-actions">
        @if ($isRunning)
            <p class="sinta-sync-hint">
                Menutup modal akan menghentikan batch berikutnya.
            </p>
            <button
                type="button"
                wire:click="stopSync"
                x-on:click="clientError = null"
                class="sinta-sync-btn sinta-sync-btn-stop"
            >
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" />
                </svg>
                Hentikan Proses
            </button>
        @else
            <p class="sinta-sync-hint">
                Data yang sudah tersimpan tidak akan hilang.
            </p>
            <button
                type="button"
                wire:click="startSync"
                x-on:click="clientError = null"
                class="sinta-sync-btn sinta-sync-btn-start"
            >
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                {{ $isCompleted ? 'Sinkronkan Ulang' : 'Mulai Sinkronisasi Sekarang' }}
            </button>
        @endif
    </div>
</div>
