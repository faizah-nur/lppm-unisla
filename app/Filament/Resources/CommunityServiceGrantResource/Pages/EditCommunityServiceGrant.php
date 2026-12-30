<?php

namespace App\Filament\Resources\CommunityServiceGrantResource\Pages;

use App\Filament\Resources\CommunityServiceGrantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCommunityServiceGrant extends EditRecord
{
    protected static string $resource = CommunityServiceGrantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['kategori_kegiatan'] = 'Pengabdian';

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
