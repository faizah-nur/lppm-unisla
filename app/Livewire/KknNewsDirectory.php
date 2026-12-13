<?php

namespace App\Livewire;

use App\Models\KknFlow;
use App\Models\KknNews;
use Livewire\Component;
use Livewire\WithPagination;

class KknNewsDirectory extends Component
{
    use WithPagination;

    public $search = '';

    public $filterCategory = '';

    public function updating($property)
    {
        if (in_array($property, ['search', 'filterCategory'])) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $categories = KknNews::where('is_active', true)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $news = KknNews::where('is_active', true)
            ->when($this->search, function ($query) {
                $query->where(function ($subQuery) {
                    $subQuery->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('content', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->filterCategory, fn ($q) => $q->where('category', $this->filterCategory))
            ->orderByDesc('published_at')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(6); // 6 card per halaman (grid 2 kolom)

        $summary = KknFlow::getActiveRegistrationSummary();

        return view('livewire.kkn-news-directory', [
            'news' => $news,
            'categories' => $categories,
            'activeYear' => $summary['activeYear'],
            'statusFlows' => $summary['statusFlows'],
        ])->layout('layouts.app');
    }
}
