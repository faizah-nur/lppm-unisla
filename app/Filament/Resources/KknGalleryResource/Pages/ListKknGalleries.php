<?php

namespace App\Filament\Resources\KknGalleryResource\Pages;

use App\Exports\KknGalleriesExport;
use App\Filament\Resources\KknGalleryResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKknGalleries extends ListRecords
{
    protected static string $resource = KknGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(KknGalleriesExport::class, 'rekap-galeri-kkn'),
            Actions\CreateAction::make(),
        ];
    }
}
