<?php

namespace App\Filament\Resources\PartnerResource\Pages;

use App\Exports\PartnersExport;
use App\Filament\Resources\PartnerResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartners extends ListRecords
{
    protected static string $resource = PartnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(PartnersExport::class, 'rekap-mitra-kerjasama'),
            Actions\CreateAction::make(),
        ];
    }
}
