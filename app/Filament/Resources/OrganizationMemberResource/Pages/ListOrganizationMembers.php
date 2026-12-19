<?php

namespace App\Filament\Resources\OrganizationMemberResource\Pages;

use App\Exports\OrganizationMembersExport;
use App\Filament\Resources\OrganizationMemberResource;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationMembers extends ListRecords
{
    protected static string $resource = OrganizationMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(OrganizationMembersExport::class, 'rekap-struktur-organisasi'),
            Actions\CreateAction::make(),
        ];
    }
}
