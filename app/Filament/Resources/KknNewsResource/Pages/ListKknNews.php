<?php

namespace App\Filament\Resources\KknNewsResource\Pages;

use App\Exports\KknNewsExport;
use App\Filament\Resources\KknNewsResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknNews extends ListRecords
{
    protected static string $resource = KknNewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(KknNewsExport::class, 'rekap-informasi-kkn'),
            Actions\CreateAction::make(),
        ];
    }
}
