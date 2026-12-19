<?php

namespace App\Filament\Resources\JournalResource\Pages;

use App\Exports\JournalsExport;
use App\Exports\JournalTemplateExport;
use App\Filament\Resources\JournalResource;
use App\Imports\JournalsImport;
use App\Support\ExportExcelAction;
use App\Support\ImportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJournals extends ListRecords
{
    protected static string $resource = JournalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportExcelAction::makeTemplate(JournalTemplateExport::class, 'template-import-jurnal.xlsx'),
            ImportExcelAction::makeImport(
                JournalsImport::class,
                'Import Direktori Jurnal dari Excel',
                'Gunakan tombol Download Template terlebih dahulu agar kolom sesuai format sistem. Kolom wajib: nama_jurnal, deskripsi, dan link_url_jurnal.',
                'jurnal',
                'Jika aktif, baris dengan Link URL Jurnal yang sama atau Nama Jurnal yang sama akan memperbarui data lama.'
            ),
            ExportExcelAction::make(JournalsExport::class, 'rekap-direktori-jurnal'),
            Actions\CreateAction::make(),
        ];
    }
}
