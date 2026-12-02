<?php

namespace App\Livewire;

use App\Models\KknFlow;
use Livewire\Component;

class KknFlowDirectory extends Component
{
    public $selectedYear = '';

    public function setYear($year)
    {
        $this->selectedYear = $year;
    }

    public function render()
    {
        $allFlows = KknFlow::where('is_active', true)
            ->orderBy('year', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $availableYears = $allFlows->pluck('year')->filter()->unique()->sortDesc()->values();

        // Menentukan tahun aktif untuk widget Status Pendaftaran:
        // 1. Tahun terbaru yang status pendaftarannya sedang 'Buka'
        // 2. Atau tahun berjalan jika tersedia
        // 3. Atau tahun terbaru yang tersedia
        $openYear = $allFlows->where('registration_status', 'Buka')->max('year');
        $currentYear = (int) date('Y');
        $activeYear = $openYear
            ?? ($availableYears->contains($currentYear) ? $currentYear : $availableYears->first());

        $flows = $this->selectedYear !== ''
            ? $allFlows->where('year', (int) $this->selectedYear)->values()
            : $allFlows;

        $statusFlows = $activeYear
            ? $allFlows->where('year', (int) $activeYear)->values()
            : collect();

        return view('livewire.kkn-flow-directory', [
            'flows' => $flows,
            'availableYears' => $availableYears,
            'activeYear' => $activeYear,
            'statusFlows' => $statusFlows,
        ])->layout('layouts.app');
    }
}
