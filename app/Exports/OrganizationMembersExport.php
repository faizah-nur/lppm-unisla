<?php

namespace App\Exports;

use App\Models\OrganizationMember;

class OrganizationMembersExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Struktur Organisasi';
    }

    public function query()
    {
        return OrganizationMember::query()
            ->orderBy('order')
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'No',
            'Urutan Tampil',
            'Nama Lengkap & Gelar',
            'Jabatan',
            'Tautan Foto Profil',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            (int) ($row->order ?? 0),
            $row->name ?? '-',
            $row->position ?? '-',
            $this->formatFileUrl($row->image),
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
