<?php

namespace App\Filament\Resources\KknFlowResource\Pages;

use App\Filament\Resources\KknFlowResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknFlows extends ListRecords
{
    protected static string $resource = KknFlowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
