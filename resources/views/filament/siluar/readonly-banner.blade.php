@if (auth()->user()?->isAdminLppm())
    <div class="mb-4 flex items-center gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <svg class="h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <span class="font-semibold">Mode Read-Only (Audit Admin LPPM).</span>
            Anda dapat melihat seluruh data dan laporan SILUAR, namun perubahan data, verifikasi, dan pencairan hanya dapat dilakukan oleh <strong>Admin SILUAR</strong>.
        </div>
    </div>
@endif
