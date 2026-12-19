<?php

namespace App\Exports;

use App\Models\ResearchCenter;

class ResearchCentersExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Pusat Riset';
    }

    public function query()
    {
        return ResearchCenter::query()
            ->with('members')
            ->orderBy('order')
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'No',
            'Urutan Tampil',
            'Akronim',
            'Nama Pusat Riset',
            'Slug',
            'Deskripsi / Fokus Bidang',
            'Jumlah Anggota',
            'Daftar Anggota',
            'Terakhir Diubah',
        ];
    }

    public function map($row): array
    {
        $membersText = $row->members->isNotEmpty()
            ? $row->members->map(fn ($member) => trim($member->name.($member->role ? ' ('.$member->role.')' : '')))->implode('; ')
            : '-';

        return [
            $this->nextRowNumber(),
            (int) ($row->order ?? 0),
            $row->acronym ?: '-',
            $row->name ?? '-',
            $row->slug ?: '-',
            $this->cleanText($row->description),
            $row->members->count(),
            $membersText,
            $this->formatDate($row->updated_at, 'd-m-Y H:i'),
        ];
    }
}
