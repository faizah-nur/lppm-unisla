<?php

namespace App\Exports;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\Storage;

class EventRegistrationsExport extends BaseStyledExport
{
    protected ?Event $event = null;

    public function __construct(protected ?int $eventId = null)
    {
        if ($this->eventId !== null) {
            $this->event = Event::find($this->eventId);
        }
    }

    public function title(): string
    {
        if ($this->event && filled($this->event->title)) {
            $clean = preg_replace('/[\\\\\\/\\?\\*\\[\\]:]/', '', (string) $this->event->title) ?: 'Pendaftar Event';

            return mb_substr(trim($clean), 0, 31);
        }

        return 'Rekap Pendaftar Event';
    }

    public function query()
    {
        return EventRegistration::query()
            ->with('event')
            ->when($this->eventId !== null, fn ($q) => $q->where('event_id', $this->eventId))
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
                $display = filled($val) ? url(Storage::disk('public')->url($val)) : '-';
            } else {
                $display = filled($val) ? (string) $val : '-';
            }

            $lines[] = $label.': '.$display;
        }

        return implode("\n", $lines);
    }
}
