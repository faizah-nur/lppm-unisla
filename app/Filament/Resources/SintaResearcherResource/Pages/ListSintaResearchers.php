<?php

namespace App\Filament\Resources\SintaResearcherResource\Pages;

use App\Exports\SintaResearchersExport;
use App\Filament\Resources\SintaResearcherResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\On;

class ListSintaResearchers extends ListRecords
{
    protected static string $resource = SintaResearcherResource::class;

    #[On('sinta-sync-finished')]
    public function refreshAfterSync(): void
    {
        $this->resetTable();
    }

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(SintaResearchersExport::class, 'rekap-dosen-peneliti'),
            Actions\CreateAction::make(),
        ];
    }
}
