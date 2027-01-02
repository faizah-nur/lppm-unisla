<div class="flex items-center gap-2">
    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer"
        title="Buka Website Utama"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-800 hover:bg-emerald-600 hover:text-white border border-emerald-200 hover:border-emerald-600 transition-all duration-200 shadow-2xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
        </svg>
        <span>Lihat Website</span>
    </a>

    @if (auth()->user()?->isAdminLppm())
        <a href="{{ url('/admin') }}"
            title="Kembali ke Panel Admin LPPM"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-slate-100 text-slate-800 hover:bg-slate-800 hover:text-white border border-slate-300 transition-all duration-200 shadow-2xs">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            <span>Panel Admin LPPM</span>
        </a>
    @endif
</div>
