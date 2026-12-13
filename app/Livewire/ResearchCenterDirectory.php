<?php

namespace App\Livewire;

use App\Models\ResearchCenter;
use Livewire\Component;

class ResearchCenterDirectory extends Component
{
    public function render()
    {
        $centers = ResearchCenter::withCount('members')
            ->orderBy('order', 'asc')
            ->get();

        return view('livewire.research-center-directory', [
            'centers' => $centers,
        ])->layout('layouts.app');
    }
}