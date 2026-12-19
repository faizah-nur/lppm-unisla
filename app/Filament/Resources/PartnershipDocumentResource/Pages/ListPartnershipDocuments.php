<?php

namespace App\Filament\Resources\PartnershipDocumentResource\Pages;

use App\Exports\PartnershipDocumentsExport;
use App\Filament\Resources\PartnershipDocumentResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartnershipDocuments extends ListRecords
{
    protected static string $resource = PartnershipDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(PartnershipDocumentsExport::class, 'rekap-moa-kerjasama'),
            Actions\CreateAction::make(),
        ];
    }
}
