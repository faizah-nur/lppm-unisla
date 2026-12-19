<?php

namespace App\Filament\Resources\ResearchCenterResource\Pages;

use App\Exports\ResearchCentersExport;
use App\Filament\Resources\ResearchCenterResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResearchCenters extends ListRecords
{
    protected static string $resource = ResearchCenterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(ResearchCentersExport::class, 'rekap-pusat-riset'),
            Actions\CreateAction::make(),
        ];
    }
}
