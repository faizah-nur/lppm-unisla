<?php

namespace App\Exports;

use App\Models\Partner;

class PartnersExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Mitra Kerjasama';
    }

    public function query()
    {
        return Partner::query()
            ->withCount('documents')
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Mitra / Instansi',
            'Total Dokumen Kerjasama',
            'Tautan Logo Mitra',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->name ?? '-',
            (int) ($row->documents_count ?? 0),
            $this->formatFileUrl($row->logo_path),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
