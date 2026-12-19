<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Exports\EventsExport;
use App\Filament\Resources\EventResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(EventsExport::class, 'rekap-event'),
            Actions\CreateAction::make(),
        ];
    }
}
