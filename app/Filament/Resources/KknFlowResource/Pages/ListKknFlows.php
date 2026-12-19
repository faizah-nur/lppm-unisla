<?php

namespace App\Filament\Resources\KknFlowResource\Pages;

use App\Exports\KknFlowsExport;
use App\Filament\Resources\KknFlowResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknFlows extends ListRecords
{
    protected static string $resource = KknFlowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(KknFlowsExport::class, 'rekap-alur-skema-kkn'),
            Actions\CreateAction::make(),
        ];
    }
}
