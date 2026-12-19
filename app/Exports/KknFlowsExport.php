<?php

namespace App\Exports;

use App\Models\KknFlow;

class KknFlowsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Alur & Skema KKN';
    }

    public function query()
    {
        return KknFlow::query()
            ->orderByDesc('year')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Tahun',
            'Nama Skema',
            'Judul Alur / Skema',
            'Status Pendaftaran',
            'Link Pendaftaran',
            'Durasi',
            'Lokasi',
            'Tanggal Update',
            'Deskripsi',
            'Jadwal Kegiatan',
            'Persyaratan Peserta',
            'Proses Validasi',
            'Catatan Penting',
            'Gambar Alur',
            'Dokumen Pendukung',
            'Link GDrive Tambahan',
            'Status Tampil',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->year ?? '-',
            $row->scheme_name ?: '-',
            $row->title ?? '-',
            $row->registration_status ?: '-',
            $row->registration_url ?: '-',
            $row->duration ?: '-',
            $row->location ?: '-',
            $this->formatDate($row->updated_date),
            $this->cleanText($row->description),
            $this->cleanText($row->schedule),
            $this->cleanText($row->requirements),
            $this->cleanText($row->validation_process),
            $this->cleanText($row->important_notes),
            $this->formatFileUrls($row->images),
            $this->formatFileUrls($row->documents),
            $row->external_url ?: '-',
            $this->formatBoolean($row->is_active, 'Aktif', 'Nonaktif'),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
