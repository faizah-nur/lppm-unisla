<?php

namespace App\Livewire;

use App\Models\KknGallery;
use App\Models\KknGalleryCategory;
use Livewire\Component;
use Livewire\WithPagination;

class KknGalleryDetail extends Component
{
    use WithPagination;

    public KknGalleryCategory $galleryCategory;

    public string $categoryName = '';

    public $search = '';

    public function mount($id): void
    {
        $this->galleryCategory = KknGalleryCategory::findOrFail($id);
        $this->categoryName = $this->galleryCategory->name;
    }

    public function updating($property): void
    {
        if ($property === 'search') {
            $this->resetPage();
        }
    }

    public function render()
    {
        $items = KknGallery::query()
            ->where('is_active', true)
            ->where('kkn_gallery_category_id', $this->galleryCategory->id)
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('livewire.kkn-gallery-detail', [
            'items' => $items,
        ])->layout('layouts.app');
    }
}
