<div class="flex items-center gap-2">
    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
        title="Buka Website Utama (Halaman Pengguna)"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-800 hover:bg-emerald-600 hover:text-white border border-emerald-200 hover:border-emerald-600 transition-all duration-200 shadow-2xs group">
        <svg class="w-3.5 h-3.5 text-emerald-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
        </svg>
        <span>Lihat Website</span>
    </a>

    @if (auth()->user()?->isAdminLppm())
        <a href="{{ url('/siluar-admin') }}"
            title="Buka Panel SILUAR (Mode Read-Only)"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-50 text-amber-800 hover:bg-amber-500 hover:text-white border border-amber-200 hover:border-amber-500 transition-all duration-200 shadow-2xs group">
            <svg class="w-3.5 h-3.5 text-amber-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span>Audit SILUAR</span>
        </a>
    @endif

    <button type="button"
        x-data="{ isMac: navigator.platform.toUpperCase().includes('MAC') }"
        @click="window.dispatchEvent(new CustomEvent('open-admin-menu-search'))"
        title="Cari Menu Navigasi (Ctrl + K)"
        class="unisla-cmd-trigger">
        <svg style="width: 0.875rem; height: 0.875rem; color: #059669;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
        <span>Cari menu...</span>
        <kbd class="unisla-cmd-kbd" x-text="isMac ? '⌘K' : 'Ctrl+K'"></kbd>
    </button>
</div>
