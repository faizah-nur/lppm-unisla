<div class="min-h-screen bg-gradient-to-br from-emerald-950 via-emerald-900 to-slate-900 pt-24 pb-16 px-4 sm:px-6 lg:px-8 flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Reset Password SILUAR</h1>
            <p class="mt-2 text-sm text-emerald-100/80">
                Kode OTP akan dikirim ke email yang terdaftar pada NIDN Anda.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl border border-emerald-100/60 overflow-hidden">
            <div class="p-6 sm:p-8 space-y-4">
                @if (session('otp_status'))
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm text-emerald-800">
                        {{ session('otp_status') }}
                    </div>
                @endif

                <form wire:submit="resetPassword" class="space-y-4">
                    <div>
                        <label for="nidn" class="block text-sm font-semibold text-slate-700 mb-1.5">NIDN</label>
                        <div class="flex flex-col sm:flex-row gap-2">
                            <input id="nidn" type="text" wire:model="nidn" placeholder="Masukkan NIDN Anda"
                                class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                            <button type="button" wire:click="sendOtp" wire:loading.attr="disabled"
                                class="shrink-0 rounded-xl bg-amber-400 hover:bg-amber-300 disabled:opacity-60 text-emerald-950 font-semibold px-4 py-2.5 text-sm transition">
                                <span wire:loading.remove wire:target="sendOtp">{{ $otpSent ? 'Kirim Ulang' : 'Kirim OTP' }}</span>
                                <span wire:loading wire:target="sendOtp">Mengirim...</span>
                            </button>
                        </div>
                        @error('nidn')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($otpSent)
                        <div>
                            <label for="otpCode" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Kode OTP (6 Digit)
                            </label>
                            <input id="otpCode" type="text" inputmode="numeric" maxlength="6" wire:model="otpCode"
                                placeholder="000000"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-center text-lg font-bold tracking-[0.4em] text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                            @error('otpCode')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Password Baru
                            </label>
                            <input id="password" type="password" wire:model="password" autocomplete="new-password"
                                placeholder="Min. 8 karakter"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Konfirmasi Password Baru
                            </label>
                            <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/20 outline-none transition">
                        </div>

                        <button type="submit" wire:loading.attr="disabled"
                            class="w-full rounded-xl bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white font-semibold py-2.5 px-4 text-sm transition">
                            Simpan Password Baru
                        </button>
                    @endif
                </form>
            </div>
            <div class="bg-slate-50 border-t border-slate-200 px-6 py-3.5 text-center text-xs text-slate-600">
                <a href="{{ route('siluar.login') }}" wire:navigate class="font-semibold text-emerald-700 hover:underline">
                    Kembali ke halaman login
                </a>
            </div>
        </div>
    </div>
</div>
