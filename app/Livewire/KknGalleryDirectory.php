<?php

namespace App\Livewire;

use App\Models\KknGalleryCategory;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class KknGalleryDirectory extends Component
{
    use WithPagination;

    public $search = '';

    #[Url(as: 'kategori')]
    public $filterCategory = '';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'filterCategory'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $allCategories = KknGalleryCategory::query()
            ->orderBy('order')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get(['id', 'name']);

        $categories = KknGalleryCategory::query()
            ->withCount('activeGalleries')
            ->with([
                'activeGalleries' => fn ($query) => $query->latest()->limit(1),
            ])
            ->when($this->filterCategory !== '', fn ($q) => $q->whereKey((int) $this->filterCategory))
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('name', 'like', '%'.$this->search.'%')
                        ->orWhereHas('activeGalleries', function ($galleryQuery) {
                            $galleryQuery->where('title', 'like', '%'.$this->search.'%')
                                ->orWhere('description', 'like', '%'.$this->search.'%');
                        });
                });
            })
            ->orderBy('order')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(8);

        return view('livewire.kkn-gallery-directory', [
            'categories' => $categories,
            'allCategories' => $allCategories,
        ])->layout('layouts.app');
    }
}
