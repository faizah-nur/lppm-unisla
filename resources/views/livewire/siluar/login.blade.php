<div class="min-h-screen bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-900 pt-24 pb-16 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <span class="inline-flex items-center gap-2 rounded-full bg-amber-400/20 border border-amber-400/40 px-3.5 py-1 text-xs font-semibold text-amber-300 uppercase tracking-wider mb-3">
                Portal Dosen · Litbang Pemas
            </span>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">SILUAR UNISLA</h1>
            <p class="mt-2 text-sm text-emerald-100/80">
                Sistem Penggantian Biaya Publikasi Ilmiah Dosen
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl border border-emerald-100/60 overflow-hidden">
            <div class="p-6 sm:p-8">
                @if (session('siluar_success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('siluar_success') }}
                    </div>
                @endif

                @if (session('siluar_error'))
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        {{ session('siluar_error') }}
                    </div>
                @endif

                <form wire:submit="login" class="space-y-4">
                    <div>
                        <label for="nidn" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            NIDN
                        </label>
                        <input id="nidn" type="text" wire:model="nidn" autocomplete="username" autofocus
                            placeholder="Contoh: 0712345678"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                        @error('nidn')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold text-slate-700">
                                Password
                            </label>
                            <a href="{{ route('siluar.forgot-password') }}" wire:navigate
                                class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                                Lupa password?
                            </a>
                        </div>
                        <input id="password" type="password" wire:model="password" autocomplete="current-password"
                            placeholder="Default login pertama: NIDN Anda"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" wire:model="remember"
                                class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white font-semibold py-2.5 px-4 text-sm shadow-sm transition">
                        <span wire:loading.remove wire:target="login">Masuk ke SILUAR</span>
                        <span wire:loading wire:target="login">Memverifikasi...</span>
                    </button>
                </form>

                <div class="mt-5 rounded-xl bg-slate-50 border border-slate-200 p-3.5 text-xs text-slate-600 leading-relaxed">
                    <strong class="text-slate-800">Login pertama kali?</strong>
                    Gunakan <strong>NIDN</strong> sebagai username dan password default. Setelah terverifikasi di SIAKAD UNISLA, Anda akan diminta mengisi email aktif (dengan kode OTP 6 digit) dan membuat password baru.
                </div>
            </div>

            <div class="bg-slate-50 border-t border-slate-200 px-6 py-3.5 text-center text-xs text-slate-600">
                Pengelola / Admin SILUAR?
                <a href="{{ url('/siluar-admin') }}" class="font-semibold text-emerald-700 hover:underline">
                    Masuk ke Panel Pengelola
                </a>
            </div>
        </div>
    </div>
</div>
