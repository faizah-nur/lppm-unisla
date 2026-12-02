<?php

namespace App\Filament\Resources\KknGalleryResource\Pages;

use App\Filament\Resources\KknGalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKknGallery extends EditRecord
{
    protected static string $resource = KknGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
