<?php

namespace App\Filament\Resources\ResearchGrantResource\Pages;

use App\Filament\Pages\ImportResearch;
use App\Filament\Resources\ResearchGrantResource;
use App\Support\GrantResourceSchema;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResearchGrants extends ListRecords
{
    protected static string $resource = ResearchGrantResource::class;

    public function getTabs(): array
    {
        return GrantResourceSchema::tabs('Penelitian');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open_import')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->url(ImportResearch::getUrl()),
            GrantResourceSchema::makeExportAction('Penelitian'),
            Actions\CreateAction::make()->label('Tambah Riset'),
        ];
    }
}
