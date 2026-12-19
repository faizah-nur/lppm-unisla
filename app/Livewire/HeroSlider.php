<?php

namespace App\Livewire;

use App\Models\HeroSlider as HeroSliderModel;
use Livewire\Component;

class HeroSlider extends Component
{
    public function render()
    {
        $sliders = HeroSliderModel::query()
            ->active()
            ->forPlacement(HeroSliderModel::PLACEMENT_HOME)
            ->ordered()
            ->get();

        return view('livewire.hero-slider', compact('sliders'));
    }
}
