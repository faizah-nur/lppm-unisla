<?php

namespace App\Exports;

use App\Models\KknGallery;

class KknGalleriesExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Galeri KKN';
    }

    public function query()
    {
        return KknGallery::query()
            ->with('galleryCategory')
            ->orderByDesc('year')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Kategori',
            'Tahun',
            'Nama Kegiatan',
            'Deskripsi Kegiatan',
            'Tautan Gambar',
            'Status Tampil',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->galleryCategory?->name ?? ($row->category ?: '-'),
            $row->year ?? '-',
            $row->title ?? '-',
            $this->cleanText($row->description),
            $this->formatFileUrl($row->image_path),
            $this->formatBoolean($row->is_active, 'Aktif', 'Nonaktif'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
