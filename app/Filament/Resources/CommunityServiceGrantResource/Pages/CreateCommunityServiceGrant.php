<?php

namespace App\Filament\Resources\CommunityServiceGrantResource\Pages;

use App\Filament\Resources\CommunityServiceGrantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCommunityServiceGrant extends CreateRecord
{
    protected static string $resource = CommunityServiceGrantResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['kategori_kegiatan'] = 'Pengabdian';

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
