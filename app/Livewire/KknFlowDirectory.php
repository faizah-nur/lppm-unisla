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

        $summary = KknFlow::getActiveRegistrationSummary();

        $flows = $this->selectedYear !== ''
            ? $allFlows->where('year', (int) $this->selectedYear)->values()
            : $allFlows;

        return view('livewire.kkn-flow-directory', [
            'flows' => $flows,
            'availableYears' => $availableYears,
            'activeYear' => $summary['activeYear'],
            'statusFlows' => $summary['statusFlows'],
        ])->layout('layouts.app');
    }
}
