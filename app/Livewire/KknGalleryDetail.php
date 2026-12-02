<?php

namespace App\Livewire;

use App\Models\KknGallery;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class KknGalleryDetail extends Component
{
    use WithPagination;

    public $gallery;

    public $categoryName;

    public $search = '';

    #[Url(as: 'year')]
    public $filterYear = '';

    public function mount($id)
    {
        $this->gallery = KknGallery::where('is_active', true)->findOrFail($id);
        $this->categoryName = filled($this->gallery->category)
            ? $this->gallery->category
            : 'Dokumentasi Lainnya';
    }

    public function updating($property)
    {
        if (in_array($property, ['search', 'filterYear'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $categoryQuery = KknGallery::where('is_active', true)
            ->when(
                filled($this->gallery->category),
                fn ($q) => $q->where('category', $this->gallery->category),
                fn ($q) => $q->where(function ($sub) {
                    $sub->whereNull('category')->orWhere('category', '');
                }),
            );

        $years = (clone $categoryQuery)
            ->whereNotNull('year')
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $items = (clone $categoryQuery)
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterYear !== '', fn ($q) => $q->where('year', (int) $this->filterYear))
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('livewire.kkn-gallery-detail', [
            'items' => $items,
            'years' => $years,
        ])->layout('layouts.app');
    }
}
