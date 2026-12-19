<?php

namespace App\Exports;

use App\Models\KknStep;

class KknStepsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Alur Pendaftaran KKN';
    }

    public function query()
    {
        return KknStep::query()
            ->orderBy('order')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Urutan Tampil',
            'Tahun',
            'Judul Langkah',
            'Deskripsi Singkat',
            'File Panduan',
            'Link GDrive',
            'Status Tampil',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            (int) ($row->order ?? 0),
            $row->year ?? '-',
            $row->title ?? '-',
            $this->cleanText($row->description),
            $this->formatFileUrl($row->file_path),
            $row->external_url ?: '-',
            $this->formatBoolean($row->is_active, 'Aktif', 'Nonaktif'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
