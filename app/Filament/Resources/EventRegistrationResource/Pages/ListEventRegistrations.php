<?php

namespace App\Filament\Resources\EventRegistrationResource\Pages;

use App\Exports\EventRegistrationsExport;
use App\Filament\Resources\EventRegistrationResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEventRegistrations extends ListRecords
{
    protected static string $resource = EventRegistrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(EventRegistrationsExport::class, 'rekap-pendaftar-event'),
            Actions\CreateAction::make(),
        ];
    }
}
