<?php

namespace App\Filament\Resources\ResearchGrantResource\Pages;

use App\Filament\Resources\ResearchGrantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateResearchGrant extends CreateRecord
{
    protected static string $resource = ResearchGrantResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['kategori_kegiatan'] = 'Penelitian';

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
