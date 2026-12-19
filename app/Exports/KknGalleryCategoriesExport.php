<?php

namespace App\Exports;

use App\Models\KknGalleryCategory;

class KknGalleryCategoriesExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Kategori Galeri KKN';
    }

    public function query()
    {
        return KknGalleryCategory::query()
            ->withCount('galleries')
            ->orderByDesc('name');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Kategori',
            'Total Foto Galeri',
            'Tautan Cover Kategori',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->name ?? '-',
            (int) ($row->galleries_count ?? 0),
            $this->formatFileUrl($row->cover_image),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
