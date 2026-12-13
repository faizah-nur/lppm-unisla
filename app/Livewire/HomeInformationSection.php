<?php

namespace App\Livewire;

use App\Models\Information;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class HomeInformationSection extends Component
{
    public $search = '';

    public $filterCategory = '';

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterCategory = '';
    }

    public function render()
    {
        $hasCategoryColumn = Schema::hasColumn('informations', 'category');

        $categories = $hasCategoryColumn
            ? Information::query()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
            : collect();

        $informations = Information::query()
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('content', 'like', '%'.$this->search.'%');
                });
            })
            ->when(
                $hasCategoryColumn && $this->filterCategory !== '',
                fn ($q) => $q->where('category', $this->filterCategory)
            )
            ->orderByDesc('published_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('livewire.home-information-section', [
            'informations' => $informations,
            'categories' => $categories,
        ]);
    }
}
