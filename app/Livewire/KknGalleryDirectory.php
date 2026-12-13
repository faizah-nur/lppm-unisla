<?php

namespace App\Livewire;

use App\Models\KknGallery;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Livewire\Component;
use Livewire\WithPagination;

class KknGalleryDirectory extends Component
{
    use WithPagination;

    public $search = '';

    public $filterCategory = '';

    public $filterYear = '';

    public function updating($property)
    {
        if (in_array($property, ['search', 'filterCategory', 'filterYear'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $baseQuery = KknGallery::where('is_active', true);

        $categories = (clone $baseQuery)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $years = (clone $baseQuery)
            ->whereNotNull('year')
            ->select('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $allItems = (clone $baseQuery)
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('category', 'like', '%'.$this->search.'%')
                        ->orWhere('description', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterCategory !== '', fn ($q) => $q->where('category', $this->filterCategory))
            ->when($this->filterYear !== '', fn ($q) => $q->where('year', (int) $this->filterYear))
            ->orderByDesc('year')
            ->orderByDesc('created_at')
            ->get();

        // Tampilkan 1 galeri perwakilan per kategori beserta jumlah total fotonya
        $allCategoryGroups = $allItems
            ->groupBy(fn (KknGallery $item): string => filled($item->category) ? $item->category : 'Dokumentasi Lainnya')
            ->map(function ($items, string $categoryName): array {
                $representative = $items->first();

                return [
                    'category' => $categoryName,
                    'item' => $representative,
                    'count' => $items->count(),
                ];
            })
            ->values();

        $perPage = 8;
        $currentPage = $this->getPage();
        $categoryGroups = new LengthAwarePaginator(
            $allCategoryGroups->forPage($currentPage, $perPage)->values(),
            $allCategoryGroups->count(),
            $perPage,
            $currentPage,
            ['path' => Paginator::resolveCurrentPath()],
        );

        return view('livewire.kkn-gallery-directory', [
            'categoryGroups' => $categoryGroups,
            'categories' => $categories,
            'years' => $years,
        ])->layout('layouts.app');
    }
}
