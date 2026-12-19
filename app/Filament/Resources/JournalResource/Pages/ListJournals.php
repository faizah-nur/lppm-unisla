<?php

namespace App\Filament\Resources\JournalResource\Pages;

use App\Exports\JournalsExport;
use App\Filament\Resources\JournalResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJournals extends ListRecords
{
    protected static string $resource = JournalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(JournalsExport::class, 'rekap-direktori-jurnal'),
            Actions\CreateAction::make(),
        ];
    }
}
