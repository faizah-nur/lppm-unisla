<?php

namespace App\Filament\Resources\CommunityServiceGrantResource\Pages;

use App\Filament\Pages\ImportCommunityService;
use App\Filament\Resources\CommunityServiceGrantResource;
use App\Support\GrantResourceSchema;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCommunityServiceGrants extends ListRecords
{
    protected static string $resource = CommunityServiceGrantResource::class;

    public function getTabs(): array
    {
        return GrantResourceSchema::tabs('Pengabdian');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open_import')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->url(ImportCommunityService::getUrl()),
            GrantResourceSchema::makeExportAction('Pengabdian'),
            Actions\CreateAction::make()->label('Tambah Pengabdian'),
        ];
    }
}
