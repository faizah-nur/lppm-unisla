<?php

namespace App\Livewire;

use App\Models\KknFlow;
use Livewire\Component;

class KknFlowDetail extends Component
{
    public $flow;

    public $activeImage;

    public $imageList = [];

    public function mount($id)
    {
        $this->flow = KknFlow::findOrFail($id);

        if (is_array($this->flow->images)) {
            foreach ($this->flow->images as $img) {
                $path = is_array($img) ? ($img['path'] ?? null) : $img;
                if ($path) {
                    $this->imageList[] = $path;
                }
            }
        }

        if (count($this->imageList) > 0) {
            $this->activeImage = $this->imageList[0];
        }
    }

    public function setActiveImage($path)
    {
        $this->activeImage = $path;
    }

    public function render()
    {
        return view('livewire.kkn-flow-detail')->layout('layouts.app');
    }
}
