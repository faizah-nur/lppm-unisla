<?php

namespace App\Exports;

use App\Models\Journal;
use Illuminate\Support\Facades\Storage;

class JournalsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Direktori Jurnal';
    }

    public function query()
    {
        return Journal::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Jurnal',
            'Deskripsi',
            'Link URL Jurnal',
            'Cover Jurnal',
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
            $row->external_url ?: '-',
            $row->cover_image ? url(Storage::url($row->cover_image)) : '-',
            $row->is_active ? 'Aktif' : 'Nonaktif',
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
