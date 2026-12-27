<?php

namespace App\Filament\Resources\SintaResearcherResource\Pages;

use App\Exports\SintaResearchersExport;
use App\Exports\SintaResearcherTemplateExport;
use App\Filament\Resources\SintaResearcherResource;
use App\Imports\SintaResearchersImport;
use App\Support\ExportExcelAction;
use App\Support\ImportExcelAction;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Livewire\Attributes\On;

class ListSintaResearchers extends ListRecords
{
    protected static string $resource = SintaResearcherResource::class;

    #[On('sinta-sync-finished')]
    public function refreshAfterSync(): void
    {
        $this->resetTable();
    }

    protected function getHeaderActions(): array
    {
        return [
            ImportExcelAction::makeTemplate(
                SintaResearcherTemplateExport::class,
                'template-data-peneliti-sinta-'.now()->format('Y-m-d').'.xlsx'
            ),
            ImportExcelAction::makeImport(
                SintaResearchersImport::class,
                'Import & Edit Data Peneliti SINTA (Excel)',
                'Download Template terlebih dahulu — template sudah berisi data peneliti terbaru hasil sinkronisasi. Edit langsung di Excel lalu upload kembali. Kolom wajib: sinta_id dan nama_peneliti.',
                'peneliti SINTA',
                'Jika aktif, baris dengan SINTA ID yang sama akan memperbarui data lama (foto profil dan waktu sinkronisasi terakhir tetap aman).',
                true
            ),
            ExportExcelAction::make(SintaResearchersExport::class, 'rekap-dosen-peneliti'),
            Actions\CreateAction::make()->label('Tambah Peneliti'),
        ];
    }
}
