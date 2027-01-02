<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                    Selamat datang di Panel SILUAR, {{ auth()->user()?->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                    Sistem Penggantian Biaya Publikasi Ilmiah · Litbang Pemas Universitas Islam Lamongan
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                    {{ auth()->user()?->isAdminSiluar() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ auth()->user()?->roleLabel() }}{{ auth()->user()?->isAdminLppm() ? ' (Read-Only)' : '' }}
                </span>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
