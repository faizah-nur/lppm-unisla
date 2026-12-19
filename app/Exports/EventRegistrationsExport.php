<?php

namespace App\Exports;

use App\Models\EventRegistration;
use Illuminate\Support\Facades\Storage;

class EventRegistrationsExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Pendaftar Event';
    }

    public function query()
    {
        return EventRegistration::query()
            ->with('event')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Event',
            'Nama Lengkap',
            'NIP / NIDN',
            'Fakultas / Unit',
            'Program Studi',
            'Email',
            'Nomor WhatsApp',
            'Isian & Berkas Tambahan',
            'Sertifikat Terkirim',
            'Waktu Daftar',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->event?->title ?? '-',
            $row->full_name ?? '-',
            $row->nip_nidn ?: '-',
            $row->faculty ?: '-',
            $row->study_program ?: '-',
            $row->email ?? '-',
            $row->whatsapp ?: '-',
            $this->formatCustomAnswers($row->custom_answers),
            $row->is_certified ? 'Sudah' : 'Belum',
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }

    protected function formatCustomAnswers(mixed $answers): string
    {
        if (! is_array($answers) || empty($answers)) {
            return '-';
        }

        $lines = [];
        foreach ($answers as $key => $item) {
            $label = (string) ($item['label'] ?? $key);
            $type = (string) ($item['type'] ?? 'text');
            $val = $item['value'] ?? null;

            if ($type === 'file') {
                $display = filled($val) ? url(Storage::url($val)) : '-';
            } else {
                $display = filled($val) ? (string) $val : '-';
            }

            $lines[] = $label.': '.$display;
        }

        return implode("\n", $lines);
    }
}
