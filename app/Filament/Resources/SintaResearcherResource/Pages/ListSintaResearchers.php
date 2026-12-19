<?php

namespace App\Filament\Resources\SintaResearcherResource\Pages;

use App\Exports\SintaResearchersExport;
use App\Filament\Resources\SintaResearcherResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSintaResearchers extends ListRecords
{
    protected static string $resource = SintaResearcherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(SintaResearchersExport::class, 'rekap-dosen-peneliti'),
            Actions\CreateAction::make(),
        ];
    }
}
