<?php

namespace App\Filament\Resources\KknGalleryCategoryResource\Pages;

use App\Filament\Resources\KknGalleryCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditKknGalleryCategory extends EditRecord
{
    protected static string $resource = KknGalleryCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
