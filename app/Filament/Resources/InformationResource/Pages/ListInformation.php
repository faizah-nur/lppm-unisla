<?php

namespace App\Filament\Resources\InformationResource\Pages;

use App\Exports\InformationExport;
use App\Filament\Resources\InformationResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInformation extends ListRecords
{
    protected static string $resource = InformationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(InformationExport::class, 'rekap-informasi-kegiatan'),
            Actions\CreateAction::make(),
        ];
    }
}
