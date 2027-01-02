<?php

namespace App\Livewire\Siluar;

use App\Models\User;
use App\Services\SiakadService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Login extends Component
{
    public string $nidn = '';

    public string $password = '';

    public bool $remember = false;

    public ?string $detectedName = null;

    public ?string $detectedStatus = null;

    public function mount(): void
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdminSiluar() || $user->isAdminLppm()) {
                $this->redirect('/siluar-admin');

                return;
            }
            if ($user->isDosen() && ! $user->must_setup_account && filled($user->email)) {
                $this->redirectRoute('siluar.dashboard');

                return;
            }
        }
    }

    public function login(SiakadService $siakad): void
    {
        $this->validate([
            'nidn' => ['required', 'string', 'max:32'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'nidn.required' => 'Masukkan NIDN Anda.',
            'password.required' => 'Masukkan password Anda.',
        ]);

        $cleanNidn = trim($this->nidn);
        $user = User::where('nidn', $cleanNidn)->first();

        // Kasus 1: Dosen sudah pernah aktivasi akun (email sudah terikat & tidak wajib setup ulang)
        if ($user !== null && $user->isDosen() && ! $user->must_setup_account && filled($user->email)) {
            if (! $user->is_active) {
                $this->addError('nidn', 'Akun Anda sedang dinonaktifkan. Silakan hubungi pengelola SILUAR.');

                return;
            }

            if (! Hash::check($this->password, $user->password)) {
                $this->addError('password', 'Password salah. Gunakan menu "Lupa Password" jika Anda lupa.');

                return;
            }

            Auth::login($user, $this->remember);
            session()->regenerate();

            $this->redirectRoute('siluar.dashboard');

            return;
        }

        // Kasus 2: Jika user dengan NIDN ada tapi bukan role dosen
        if ($user !== null && ! $user->isDosen()) {
            $this->addError('nidn', 'Akun pengelola/admin silakan login melalui Panel Pengelola SILUAR.');

            return;
        }

        // Kasus 3: First login (belum ada akun atau must_setup_account = true)
        if ($user !== null && ! $user->is_active) {
            $this->addError('nidn', 'Akun Anda sedang dinonaktifkan. Silakan hubungi pengelola SILUAR.');

            return;
        }

        if (trim($this->password) !== $cleanNidn) {
            $this->addError('password', 'Untuk login pertama kali, gunakan NIDN Anda sebagai password default.');

            return;
        }

        $result = $siakad->validateDosen($cleanNidn);

        if ($result['status'] !== true) {
            $this->addError('nidn', $result['message'] ?? 'NIDN tidak terdaftar di SIAKAD UNISLA.');

            return;
        }

        session()->put('siluar_pending_activation', [
            'nidn' => $result['nidn'] ?? $cleanNidn,
            'nama' => $result['nama'] ?? ($user?->name ?? $cleanNidn),
            'fakultas' => $result['fakultas'] ?? ($user?->faculty ?? ''),
            'prodi' => $result['prodi'] ?? ($user?->study_program ?? ''),
            'user_id' => $user?->id,
            'verified_at' => now()->timestamp,
        ]);

        $this->redirectRoute('siluar.activate');
    }

    public function render()
    {
        return view('livewire.siluar.login')->layout('layouts.app');
    }
}
