<?php

namespace App\Filament\Resources\BookResource\Pages;

use App\Exports\BooksExport;
use App\Exports\BookTemplateExport;
use App\Filament\Resources\BookResource;
use App\Imports\BooksImport;
use App\Support\ExportExcelAction;
use App\Support\ImportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBooks extends ListRecords
{
    protected static string $resource = BookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportExcelAction::makeTemplate(BookTemplateExport::class, 'template-import-buku.xlsx'),
            ImportExcelAction::makeImport(
                BooksImport::class,
                'Import Data Buku dari Excel',
                'Gunakan tombol Download Template terlebih dahulu agar kolom sesuai format sistem. Kolom wajib: judul, penulis, dan tahun_terbit.',
                'buku',
                'Jika aktif, baris dengan ISBN yang sama atau Judul + Tahun Terbit yang sama akan memperbarui data lama.'
            ),
            ExportExcelAction::make(BooksExport::class, 'rekap-data-buku'),
            Actions\CreateAction::make(),
        ];
    }
}
