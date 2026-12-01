<?php

namespace App\Livewire;

use App\Models\KknStep;
use Livewire\Component;

class KknFlow extends Component
{
    public $filterYear = '';

    public function setYear($year)
    {
        $this->filterYear = $year;
    }

    public function render()
    {
        $availableYears = KknStep::where('is_active', true)
            ->whereNotNull('year')
            ->select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        // Ambil langkah KKN yang aktif, filter tahun bila dipilih, urutkan berdasarkan tahun terbaru & 'order'
        $steps = KknStep::where('is_active', true)
            ->when($this->filterYear !== '', fn ($q) => $q->where('year', $this->filterYear))
            ->orderBy('year', 'desc')
            ->orderBy('order', 'asc')
            ->get();

        return view('livewire.kkn-flow', [
            'steps' => $steps,
            'availableYears' => $availableYears,
        ])->layout('layouts.app');
    }
}