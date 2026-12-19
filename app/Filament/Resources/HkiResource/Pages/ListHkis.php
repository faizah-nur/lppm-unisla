<?php

namespace App\Filament\Resources\HkiResource\Pages;

use App\Exports\HkisExport;
use App\Filament\Resources\HkiResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHkis extends ListRecords
{
    protected static string $resource = HkiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(HkisExport::class, 'rekap-data-hki'),
            Actions\CreateAction::make(),
        ];
    }
}
