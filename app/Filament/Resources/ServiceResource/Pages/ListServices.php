<?php

namespace App\Filament\Resources\ServiceResource\Pages;

use App\Exports\ServicesExport;
use App\Filament\Resources\ServiceResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListServices extends ListRecords
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(ServicesExport::class, 'rekap-layanan-unduhan'),
            Actions\CreateAction::make(),
        ];
    }
}
