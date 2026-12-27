<?php

namespace App\Filament\Resources\SintaResearcherResource\Pages;

use App\Filament\Resources\SintaResearcherResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSintaResearcher extends EditRecord
{
    protected static string $resource = SintaResearcherResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (filled($data['uploaded_photo'] ?? null)) {
            $data['image_url'] = $data['uploaded_photo'];
        }
        unset($data['uploaded_photo']);

        if (blank($data['profile_url'] ?? null) && filled($data['sinta_id'] ?? null)) {
            $data['profile_url'] = 'https://sinta.kemdiktisaintek.go.id/authors/profile/'.trim((string) $data['sinta_id']);
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
