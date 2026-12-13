<?php

namespace App\Livewire;

use App\Models\KknFlow;
use Livewire\Component;
use Livewire\WithPagination;

class KknFlowDirectory extends Component
{
    use WithPagination;

    public $selectedYear = '';

    public function setYear($year)
    {
        $this->selectedYear = $year;
        $this->resetPage();
    }

    public function render()
    {
        $availableYears = KknFlow::where('is_active', true)
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $summary = KknFlow::getActiveRegistrationSummary();

        $flows = KknFlow::where('is_active', true)
            ->when($this->selectedYear !== '', fn ($q) => $q->where('year', (int) $this->selectedYear))
            ->orderByDesc('year')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('livewire.kkn-flow-directory', [
            'flows' => $flows,
            'availableYears' => $availableYears,
            'activeYear' => $summary['activeYear'],
            'statusFlows' => $summary['statusFlows'],
        ])->layout('layouts.app');
    }
}
