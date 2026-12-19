<?php

namespace App\Filament\Resources\KknSchemeResource\Pages;

use App\Exports\KknSchemesExport;
use App\Filament\Resources\KknSchemeResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknSchemes extends ListRecords
{
    protected static string $resource = KknSchemeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(KknSchemesExport::class, 'rekap-skema-kkn'),
            Actions\CreateAction::make(),
        ];
    }
}
