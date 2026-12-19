<?php

namespace App\Exports;

use App\Models\PartnershipDocument;
use Illuminate\Support\Facades\Storage;

class PartnershipDocumentsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap MoA Kerjasama';
    }

    public function query()
    {
        return PartnershipDocument::query()
            ->with('partner')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Mitra / Instansi',
            'Jenis Dokumen',
            'Judul Kerjasama',
            'Nomor Dokumen',
            'Status',
            'Tanggal Mulai',
            'Tanggal Berakhir',
            'Arsip Berantai',
            'Tautan File PDF',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->partner?->name ?? '-',
            $row->type ?? '-',
            $row->title ?? '-',
            $row->document_number ?: '-',
            $row->status ?? '-',
            $this->formatDate($row->start_date),
            $this->formatDate($row->end_date),
            $row->is_archived ? 'Ya' : 'Tidak',
            $row->file_path ? url(Storage::url($row->file_path)) : '-',
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
