<?php

namespace App\Exports;

use App\Models\Profile;

class ProfilesExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Visi Misi & Sejarah';
    }

    public function query()
    {
        return Profile::query()->orderBy('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Visi',
            'Misi',
            'Sejarah Lembaga',
            'Terakhir Diperbarui',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $this->cleanText($row->vision),
            $this->cleanText($row->mission),
            $this->cleanText($row->history),
            $this->formatDate($row->updated_at, 'd-m-Y H:i'),
        ];
    }
}
