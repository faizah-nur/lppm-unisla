<?php

namespace App\Livewire\Siluar;

use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        $this->redirectRoute('siluar.login');
    }

    public function render()
    {
        $user = Auth::user();
        $periods = SiluarPeriod::orderByDesc('start_date')->get();
        $submissions = SiluarSubmission::with(['period', 'category', 'payments'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->limit(10)
            ->get();

        return view('livewire.siluar.dashboard', [
            'user' => $user,
            'periods' => $periods,
            'submissions' => $submissions,
        ])->layout('layouts.app');
    }
}
