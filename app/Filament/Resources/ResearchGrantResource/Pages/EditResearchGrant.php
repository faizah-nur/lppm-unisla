<?php

namespace App\Filament\Resources\ResearchGrantResource\Pages;

use App\Filament\Resources\ResearchGrantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResearchGrant extends EditRecord
{
    protected static string $resource = ResearchGrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['kategori_kegiatan'] = 'Penelitian';

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
