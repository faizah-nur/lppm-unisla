<?php

namespace App\Filament\Siluar\Resources\SiluarPeriodResource\Pages;

use App\Filament\Siluar\Resources\SiluarPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSiluarPeriods extends ManageRecords
{
    protected static string $resource = SiluarPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Buat Periode'),
        ];
    }
}
