<?php

namespace App\Exports;

use App\Models\Event;

class EventsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Manajemen Event';
    }

    public function query()
    {
        return Event::query()
            ->withCount('registrations')
            ->orderByDesc('event_date')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Event',
            'Deskripsi',
            'Lokasi',
            'Mulai Pendaftaran',
            'Tutup Pendaftaran',
            'Tanggal Pelaksanaan',
            'Total Pendaftar',
            'Tautan Brosur',
            'Template Sertifikat',
            'Diperbarui Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->title ?? '-',
            $this->cleanText($row->description),
            $row->location ?: '-',
            $this->formatDate($row->registration_start, 'd-m-Y H:i'),
            $this->formatDate($row->registration_end, 'd-m-Y H:i'),
            $this->formatDate($row->event_date, 'd-m-Y H:i'),
            (int) ($row->registrations_count ?? 0),
            $this->formatFileUrl($row->poster_path),
            $this->formatFileUrl($row->certificate_template_path),
            $this->formatDate($row->updated_at, 'd-m-Y H:i'),
        ];
    }
}
