<?php

namespace App\Exports;

use App\Models\KknScheme;

class KknSchemesExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Skema KKN';
    }

    public function query()
    {
        return KknScheme::query()
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Skema',
            'Deskripsi Singkat',
            'Durasi Pelaksanaan',
            'Lokasi Pelaksanaan',
            'Persyaratan Peserta',
            'Link Pendaftaran',
            'Status Tampil',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->title ?? '-',
            $this->cleanText($row->description),
            $row->duration ?: '-',
            $row->location ?: '-',
            $this->cleanText($row->requirements),
            $row->registration_url ?: '-',
            $this->formatBoolean($row->is_active, 'Aktif', 'Nonaktif'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
