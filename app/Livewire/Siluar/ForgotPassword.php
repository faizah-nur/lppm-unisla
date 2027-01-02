<?php

namespace App\Livewire\Siluar;

use App\Mail\SiluarOtpMail;
use App\Models\SiluarLoginToken;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ForgotPassword extends Component
{
    public string $nidn = '';

    public bool $otpSent = false;

    public string $maskedEmail = '';

    public string $otpCode = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function sendOtp(): void
    {
        $this->validate([
            'nidn' => ['required', 'string', 'max:32'],
        ], [
            'nidn.required' => 'Masukkan NIDN Anda.',
        ]);

        $cleanNidn = trim($this->nidn);
        $user = User::where('nidn', $cleanNidn)->where('role', User::ROLE_DOSEN)->first();

        if (! $user || blank($user->email) || $user->must_setup_account) {
            $this->addError('nidn', 'Akun dosen yang sudah aktif dengan NIDN ini tidak ditemukan.');

            return;
        }

        if (! $user->is_active) {
            $this->addError('nidn', 'Akun Anda sedang dinonaktifkan. Silakan hubungi pengelola SILUAR.');

            return;
        }

        $issued = SiluarLoginToken::issue(
            nidn: $cleanNidn,
            email: (string) $user->email,
            purpose: SiluarLoginToken::PURPOSE_RESET_PASSWORD,
            userId: $user->id,
            ipAddress: request()->ip(),
        );

        try {
            Mail::to((string) $user->email)->send(new SiluarOtpMail(
                lecturerName: $user->name,
                nidn: $cleanNidn,
                otpCode: $issued['code'],
                purpose: SiluarLoginToken::PURPOSE_RESET_PASSWORD,
            ));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP reset password SILUAR: '.$e->getMessage());
            $this->addError('nidn', 'Gagal mengirim kode OTP ke email. Silakan coba beberapa saat lagi.');

            return;
        }

        $this->otpSent = true;
        $this->maskedEmail = $this->maskEmail((string) $user->email);
        session()->flash('otp_status', 'Kode OTP 6 digit telah dikirim ke '.$this->maskedEmail.'.');
    }

    public function resetPassword(): void
    {
        $this->validate([
            'nidn' => ['required', 'string', 'max:32'],
            'otpCode' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'otpCode.required' => 'Masukkan kode OTP 6 digit.',
            'otpCode.digits' => 'Kode OTP harus 6 angka.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $cleanNidn = trim($this->nidn);
        $user = User::where('nidn', $cleanNidn)->where('role', User::ROLE_DOSEN)->first();

        if (! $user) {
            $this->addError('nidn', 'Akun tidak ditemukan.');

            return;
        }

        $token = SiluarLoginToken::where('nidn', $cleanNidn)
            ->where('purpose', SiluarLoginToken::PURPOSE_RESET_PASSWORD)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $token || $token->isExpired()) {
            $this->addError('otpCode', 'Kode OTP tidak ditemukan atau sudah kedaluwarsa.');

            return;
        }

        if (! $token->verifyCode($this->otpCode)) {
            $this->addError('otpCode', 'Kode OTP salah atau telah melebihi batas percobaan.');

            return;
        }

        $user->update(['password' => Hash::make($this->password)]);

        session()->flash('siluar_success', 'Password berhasil diperbarui. Silakan login menggunakan password baru.');
        $this->redirectRoute('siluar.login');
    }

    protected function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        if (count($parts) !== 2) {
            return $email;
        }
        $local = $parts[0];
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $visible.str_repeat('*', max(3, mb_strlen($local) - 2)).'@'.$parts[1];
    }

    public function render()
    {
        return view('livewire.siluar.forgot-password')->layout('layouts.app');
    }
}
