<?php

namespace App\Livewire;

use App\Models\ResearchCenter;
use Livewire\Component;

class ResearchCenterDetail extends Component
{
    public $center;

    public function mount($slug)
    {
        $this->center = ResearchCenter::with(['members' => function ($query) {
            $query->orderBy('order', 'asc');
        }])->where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.research-center-detail')->layout('layouts.app');
    }
}