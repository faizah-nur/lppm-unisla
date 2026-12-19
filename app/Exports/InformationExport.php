<?php

namespace App\Exports;

use App\Models\Information;

class InformationExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Informasi & Agenda';
    }

    public function query()
    {
        return Information::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Kegiatan',
            'Kategori',
            'Tanggal Publikasi',
            'Isi / Uraian Kegiatan',
            'URL Video YouTube',
            'Link Sumber Informasi',
            'Tautan Foto Dokumentasi',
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
            $row->youtube_url ?: '-',
            $row->source_url ?: '-',
            $this->formatFileUrls($row->all_images),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
