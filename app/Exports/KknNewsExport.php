<?php

namespace App\Exports;

use App\Models\KknNews;

class KknNewsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Informasi KKN';
    }

    public function query()
    {
        return KknNews::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Berita',
            'Kategori',
            'Tanggal Publikasi',
            'Konten Berita',
            'Link Video',
            'Link Sumber Informasi',
            'Tautan Gambar Berita',
            'Status Terbit',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->title ?? '-',
            $row->category ?: '-',
            $this->formatDate($row->published_at),
            $this->cleanText($row->content),
            $row->video_url ?: '-',
            $row->source_url ?: '-',
            $this->formatFileUrls($row->images),
            $this->formatBoolean($row->is_active, 'Aktif', 'Nonaktif'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
