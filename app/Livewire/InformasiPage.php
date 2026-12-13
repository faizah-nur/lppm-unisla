<?php

namespace App\Livewire;

use App\Models\Information;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class InformasiPage extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public $search = '';

    #[Url(as: 'kategori')]
    public $filterCategory = '';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'filterCategory'])) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterCategory = '';
        $this->resetPage();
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
            ->paginate(2);

        return view('livewire.informasi-page', [
            'informations' => $informations,
            'categories' => $categories,
        ])->layout('layouts.app');
    }
}
