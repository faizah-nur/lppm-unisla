<?php

namespace App\Livewire;

use App\Models\SintaResearcher;
use Livewire\Component;
use Livewire\WithPagination;

class ResearcherList extends Component
{
    use WithPagination;

    public $search = '';

    public $studyProgram = '';

    public $sortBy = 'score_3yr';

    // Reset halaman pagination saat mencari / memfilter
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStudyProgram(): void
    {
        $this->resetPage();
    }

    public function updatingSortBy(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'studyProgram']);
        $this->sortBy = 'score_3yr';
        $this->resetPage();
    }

    public function render()
    {
        $query = SintaResearcher::query()
            ->when(filled($this->search), function ($q) {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', $term)
                        ->orWhere('study_program', 'like', $term)
                        ->orWhere('sinta_id', 'like', $term);
                });
            })
            ->when(filled($this->studyProgram), function ($q) {
                $q->where('study_program', $this->studyProgram);
            });

        match ($this->sortBy) {
            'score_overall' => $query->orderByDesc('sinta_score_overall')->orderBy('name'),
            'scopus' => $query->orderByDesc('scopus_hindex')->orderByDesc('sinta_score_3yr'),
            'gs' => $query->orderByDesc('gs_hindex')->orderByDesc('sinta_score_3yr'),
            'name_asc' => $query->orderBy('name'),
            default => $query->orderByDesc('sinta_score_3yr')->orderBy('name'),
        };

        $researchers = $query->paginate(12);

        $studyPrograms = SintaResearcher::query()
            ->whereNotNull('study_program')
            ->where('study_program', '!=', '')
            ->distinct()
            ->orderBy('study_program')
            ->pluck('study_program');

        // Hitung statistik untuk hero section
        $totalResearchers = SintaResearcher::count();
        $totalScopus = SintaResearcher::where('scopus_hindex', '>', 0)->count();
        $totalGS = SintaResearcher::where('gs_hindex', '>', 0)->count();

        // Rata-rata skor SINTA 3Yr (dibulatkan)
        $avgSintaScore = round(SintaResearcher::avg('sinta_score_3yr') ?? 0);

        // Skor SINTA 3Yr tertinggi dari seluruh peneliti di database (untuk acuan skala progress bar universal)
        $maxSintaScore = max(1, SintaResearcher::max('sinta_score_3yr') ?? 1);

        return view('livewire.researcher-list', [
            'researchers' => $researchers,
            'studyPrograms' => $studyPrograms,
            'totalResearchers' => $totalResearchers,
            'totalScopus' => $totalScopus,
            'totalGS' => $totalGS,
            'avgSintaScore' => $avgSintaScore,
            'maxSintaScore' => $maxSintaScore,
        ])->layout('layouts.app'); // Gunakan layout utama
    }
}
