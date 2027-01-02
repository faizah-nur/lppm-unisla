<?php

namespace App\Livewire\Siluar;

use App\Mail\SiluarOtpMail;
use App\Models\SiluarLoginToken;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ActivateAccount extends Component
{
    public string $nidn = '';

    public string $nama = '';

    public string $fakultas = '';

    public string $prodi = '';

    public ?int $existingUserId = null;

    public string $email = '';

    public bool $otpSent = false;

    public string $otpCode = '';

    public string $password = '';

    public string $password_confirmation = '';

    public int $cooldownUntil = 0;

    public function mount(): void
    {
        $pending = session('siluar_pending_activation');

        if (! is_array($pending) || empty($pending['nidn'])) {
            $this->redirectRoute('siluar.login');

            return;
        }

        // Masa berlaku sesi verifikasi SIAKAD sebelum aktivasi: 30 menit
        if (isset($pending['verified_at']) && (now()->timestamp - (int) $pending['verified_at']) > 1800) {
            session()->forget('siluar_pending_activation');
            session()->flash('siluar_error', 'Sesi aktivasi berakhir. Silakan login ulang dengan NIDN.');
            $this->redirectRoute('siluar.login');

            return;
        }

        $this->nidn = (string) $pending['nidn'];
        $this->nama = (string) ($pending['nama'] ?? $this->nidn);
        $this->fakultas = (string) ($pending['fakultas'] ?? '');
        $this->prodi = (string) ($pending['prodi'] ?? '');
        $this->existingUserId = isset($pending['user_id']) ? (int) $pending['user_id'] : null;

        if ($this->existingUserId) {
            $user = User::find($this->existingUserId);
            if ($user && filled($user->email)) {
                $this->email = (string) $user->email;
            }
        }
    }

    public function sendOtp(): void
    {
        $this->resetErrorBag(['email', 'otpCode']);

        $this->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->existingUserId),
            ],
        ], [
            'email.required' => 'Masukkan email aktif Anda.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
        ]);

        if ($this->cooldownUntil > now()->timestamp) {
            $remaining = $this->cooldownUntil - now()->timestamp;
            $this->addError('email', "Tunggu {$remaining} detik sebelum mengirim ulang kode OTP.");

            return;
        }

        $issued = SiluarLoginToken::issue(
            nidn: $this->nidn,
            email: $this->email,
            purpose: SiluarLoginToken::PURPOSE_ACTIVATE,
            userId: $this->existingUserId,
            ipAddress: request()->ip(),
        );

        try {
            Mail::to(trim($this->email))->send(new SiluarOtpMail(
                lecturerName: $this->nama,
                nidn: $this->nidn,
                otpCode: $issued['code'],
                purpose: SiluarLoginToken::PURPOSE_ACTIVATE,
            ));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email OTP aktivasi SILUAR: '.$e->getMessage(), [
                'nidn' => $this->nidn,
                'email' => $this->email,
            ]);
            $this->addError('email', 'Gagal mengirim kode OTP ke email. Pastikan alamat email aktif dan coba lagi.');

            return;
        }

        $this->otpSent = true;
        $this->cooldownUntil = now()->timestamp + SiluarLoginToken::RESEND_COOLDOWN_SECONDS;

        session()->flash('otp_status', 'Kode OTP 6 digit telah dikirim ke '.trim($this->email).'. Berlaku '.SiluarLoginToken::EXPIRY_MINUTES.' menit.');
    }

    public function activate(): void
    {
        $this->validate([
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->existingUserId),
            ],
            'otpCode' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'otpCode.required' => 'Masukkan kode OTP 6 digit dari email Anda.',
            'otpCode.digits' => 'Kode OTP harus berupa 6 angka.',
            'password.required' => 'Buat password baru Anda.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $cleanEmail = mb_strtolower(trim($this->email));

        $token = SiluarLoginToken::where('nidn', $this->nidn)
            ->where('email', $cleanEmail)
            ->where('purpose', SiluarLoginToken::PURPOSE_ACTIVATE)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $token) {
            $this->addError('otpCode', 'Kode OTP tidak ditemukan. Silakan klik "Kirim Kode OTP" terlebih dahulu.');

            return;
        }

        if ($token->isExpired()) {
            $this->addError('otpCode', 'Kode OTP sudah kedaluwarsa. Silakan kirim ulang kode OTP baru.');

            return;
        }

        if ($token->attempts >= SiluarLoginToken::MAX_ATTEMPTS) {
            $this->addError('otpCode', 'Percobaan OTP terlalu banyak. Silakan kirim ulang kode OTP baru.');

            return;
        }

        if (! $token->verifyCode($this->otpCode)) {
            $this->addError('otpCode', 'Kode OTP salah. Silakan periksa kembali email Anda.');

            return;
        }

        $user = $this->existingUserId
            ? User::find($this->existingUserId)
            : User::where('nidn', $this->nidn)->first();

        $payload = [
            'name' => $this->nama,
            'email' => $cleanEmail,
            'email_verified_at' => now(),
            'password' => Hash::make($this->password),
            'role' => User::ROLE_DOSEN,
            'nidn' => $this->nidn,
            'faculty' => $this->fakultas ?: null,
            'study_program' => $this->prodi ?: null,
            'is_active' => true,
            'must_setup_account' => false,
        ];

        if ($user) {
            $user->update($payload);
        } else {
            $user = User::create($payload);
        }

        session()->forget('siluar_pending_activation');
        Auth::login($user);
        session()->regenerate();

        session()->flash('siluar_success', 'Akun SILUAR Anda berhasil diaktifkan!');
        $this->redirectRoute('siluar.dashboard');
    }

    public function cancelActivation(): void
    {
        session()->forget('siluar_pending_activation');
        $this->redirectRoute('siluar.login');
    }

    public function render()
    {
        return view('livewire.siluar.activate-account')->layout('layouts.app');
    }
}
