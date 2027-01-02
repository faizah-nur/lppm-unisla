<div class="min-h-screen bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-900 pt-24 pb-16 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-lg">
        <div class="text-center mb-6">
            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-400/20 border border-emerald-400/40 px-3.5 py-1 text-xs font-semibold text-emerald-200 uppercase tracking-wider mb-3">
                Aktivasi Login Pertama
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Lengkapi Akun SILUAR</h1>
            <p class="mt-2 text-sm text-emerald-100/80">
                NIDN Anda telah terverifikasi di SIAKAD UNISLA.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl border border-emerald-100/60 overflow-hidden">
            <div class="p-6 sm:p-8 space-y-5">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm">
                    <div class="text-xs font-bold uppercase tracking-wider text-emerald-700 mb-2">
                        Data Dosen dari SIAKAD (Otomatis)
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-slate-800">
                        <div>
                            <div class="text-[11px] text-slate-500">Nama Lengkap</div>
                            <div class="font-semibold">{{ $nama }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] text-slate-500">NIDN</div>
                            <div class="font-semibold">{{ $nidn }}</div>
                        </div>
                        @if ($fakultas !== '')
                            <div>
                                <div class="text-[11px] text-slate-500">Fakultas</div>
                                <div class="font-medium">{{ $fakultas }}</div>
                            </div>
                        @endif
                        @if ($prodi !== '')
                            <div>
                                <div class="text-[11px] text-slate-500">Program Studi</div>
                                <div class="font-medium">{{ $prodi }}</div>
                            </div>
                        @endif
                    </div>
                </div>

                @if (session('otp_status'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm text-emerald-800">
                        {{ session('otp_status') }}
                    </div>
                @endif

                <form wire:submit="activate" class="space-y-4">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            1. Email Aktif (untuk OTP & Notifikasi)
                        </label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input id="email" type="email" wire:model="email" placeholder="nama@unisla.ac.id"
                                class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                            <button type="button" wire:click="sendOtp" wire:loading.attr="disabled"
                                class="shrink-0 inline-flex items-center justify-center rounded-xl bg-amber-400 hover:bg-amber-300 disabled:opacity-60 text-emerald-950 font-semibold px-4 py-2.5 text-sm transition">
                                <span wire:loading.remove wire:target="sendOtp">{{ $otpSent ? 'Kirim Ulang OTP' : 'Kirim Kode OTP' }}</span>
                                <span wire:loading wire:target="sendOtp">Mengirim...</span>
                            </button>
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="otpCode" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            2. Kode OTP (6 Digit dari Email)
                        </label>
                        <input id="otpCode" type="text" inputmode="numeric" maxlength="6" wire:model="otpCode"
                            placeholder="000000"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-center text-lg font-bold tracking-[0.4em] text-slate-900 placeholder-slate-300 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                        @error('otpCode')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                3. Password Baru
                            </label>
                            <input id="password" type="password" wire:model="password" autocomplete="new-password"
                                placeholder="Min. 8 karakter"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Konfirmasi Password
                            </label>
                            <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password"
                                placeholder="Ulangi password"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row gap-2.5 pt-2">
                        <button type="button" wire:click="cancelActivation"
                            class="w-full sm:w-auto rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2.5 text-sm transition">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="flex-1 rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white font-semibold px-4 py-2.5 text-sm shadow-sm transition">
                            <span wire:loading.remove wire:target="activate">Aktifkan Akun & Masuk</span>
                            <span wire:loading wire:target="activate">Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
