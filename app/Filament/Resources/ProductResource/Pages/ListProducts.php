<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Exports\ProductsExport;
use App\Filament\Resources\ProductResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(ProductsExport::class, 'rekap-produk-jasa'),
            Actions\CreateAction::make(),
        ];
    }
}
