<div
    class="space-y-4 py-2"
    x-data="{
        running: @entangle('isRunning'),
        async loopStep() {
            while (this.running) {
                await $wire.processNextStep();
            }
        }
    }"
    x-init="$watch('running', (val) => { if (val) loopStep(); })"
>
    <div class="rounded-lg border border-emerald-200 bg-emerald-50/70 p-3.5 text-sm text-emerald-950">
        Sinkronisasi berjalan secara bertahap langsung melalui koneksi aktif browser Anda (per 3 peneliti) sehingga tidak membutuhkan <code class="font-semibold">queue:work</code> dan aman dari batas waktu request.
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1">
            ID Afiliasi SINTA
        </label>
        <input
            type="text"
            wire:model="affiliationId"
            @disabled($isRunning)
            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-emerald-600 focus:ring-emerald-600 disabled:bg-gray-100"
        >
    </div>

    <div class="rounded-lg border border-gray-200 bg-gray-50 p-3.5 space-y-2 text-sm">
        <div class="flex items-center justify-between">
            <span class="font-semibold text-gray-800">Status</span>
            <span class="text-xs font-medium text-emerald-700">
                Tersimpan: {{ $totalSaved }} | Gagal: {{ $totalFailed }}
            </span>
        </div>
        <p class="text-gray-600 text-xs leading-relaxed">{{ $statusText }}</p>

        @if ($errorMessage)
            <p class="text-red-600 text-xs font-medium">{{ $errorMessage }}</p>
        @endif
    </div>

    <div class="flex items-center justify-end gap-2 pt-2">
        @if (! $isRunning)
            <button
                type="button"
                wire:click="startSync"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700 transition"
            >
                Mulai Sinkronisasi Sekarang
            </button>
        @else
            <button
                type="button"
                wire:click="stopSync"
                class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700 transition"
            >
                Hentikan Proses
            </button>
        @endif
    </div>
</div>
