<?php

namespace App\Filament\Resources\HkiResource\Pages;

use App\Exports\HkisExport;
use App\Exports\HkiTemplateExport;
use App\Filament\Resources\HkiResource;
use App\Imports\HkisImport;
use App\Support\ExportExcelAction;
use App\Support\ImportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHkis extends ListRecords
{
    protected static string $resource = HkiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportExcelAction::makeTemplate(HkiTemplateExport::class, 'template-import-hki.xlsx'),
            ImportExcelAction::makeImport(
                HkisImport::class,
                'Import Data HKI dari Excel',
                'Gunakan tombol Download Template terlebih dahulu agar kolom sesuai format sistem. Kolom wajib: jenis_ki, judul, tahun_permohonan, dan inventor.',
                'HKI',
                'Jika aktif, baris dengan Nomor Permohonan / Nomor Sertifikat yang sama atau Judul + Tahun Permohonan yang sama akan memperbarui data lama.'
            ),
            ExportExcelAction::make(HkisExport::class, 'rekap-data-hki'),
            Actions\CreateAction::make(),
        ];
    }
}
