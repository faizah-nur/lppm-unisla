<?php

namespace App\Filament\Siluar\Resources\SiluarCategoryResource\Pages;

use App\Filament\Siluar\Resources\SiluarCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageSiluarCategories extends ManageRecords
{
    protected static string $resource = SiluarCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Kategori'),
        ];
    }
}
