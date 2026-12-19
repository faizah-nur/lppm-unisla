<?php

namespace App\Exports;

use App\Models\Service;

class ServicesExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Layanan & Download';
    }

    public function query()
    {
        return Service::query()
            ->orderByDesc('year')
            ->orderBy('order')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Dokumen',
            'Kategori',
            'Tahun Publikasi',
            'Urutan Tampil',
            'Deskripsi Singkat',
            'Tautan File Server',
            'Link GDrive / Eksternal',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->title ?? '-',
            $row->category ?: '-',
            $row->year ?? '-',
            (int) ($row->order ?? 0),
            $this->cleanText($row->description),
            $this->formatFileUrl($row->file_path),
            $row->external_url ?: '-',
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
