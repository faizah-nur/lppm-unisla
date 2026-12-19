<?php

namespace App\Filament\Resources\KknStepResource\Pages;

use App\Exports\KknStepsExport;
use App\Filament\Resources\KknStepResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknSteps extends ListRecords
{
    protected static string $resource = KknStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(KknStepsExport::class, 'rekap-alur-pendaftaran-kkn'),
            Actions\CreateAction::make(),
        ];
    }
}
