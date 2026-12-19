<?php

namespace App\Filament\Resources\KknGalleryCategoryResource\Pages;

use App\Exports\KknGalleryCategoriesExport;
use App\Filament\Resources\KknGalleryCategoryResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknGalleryCategories extends ListRecords
{
    protected static string $resource = KknGalleryCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(KknGalleryCategoriesExport::class, 'rekap-kategori-galeri-kkn'),
            Actions\CreateAction::make(),
        ];
    }
}
