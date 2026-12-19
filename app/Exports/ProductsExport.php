<?php

namespace App\Exports;

use App\Models\Product;

class ProductsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Produk & Jasa';
    }

    public function query()
    {
        return Product::query()
            ->orderByDesc('creation_date')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Produk / Jasa',
            'Kategori',
            'Tanggal Pembuatan / Rilis',
            'Nama Pencipta / Pengembang',
            'Deskripsi Singkat',
            'Link Eksternal',
            'Tautan Gambar Produk',
            'Status Tampil',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->name ?? '-',
            $row->category ?: '-',
            $this->formatDate($row->creation_date),
            $row->creator ?: '-',
            $this->cleanText($row->description),
            $row->link_url ?: '-',
            $this->formatFileUrls($row->images ?: ($row->image_path ? [$row->image_path] : [])),
            $this->formatBoolean($row->is_active, 'Aktif', 'Nonaktif'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
