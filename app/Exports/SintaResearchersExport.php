<?php

namespace App\Exports;

use App\Models\SintaResearcher;

class SintaResearchersExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Dosen Peneliti';
    }

    public function query()
    {
        return SintaResearcher::query()
            ->orderByDesc('sinta_score_3yr')
            ->orderBy('name');
    }

    public function headings(): array
    {
        return [
            'No',
            'SINTA ID',
            'Nama Peneliti',
            'Program Studi',
            'Afiliasi',
            'SINTA Score 3Yr',
            'SINTA Score Overall',
            'Scopus H-Index',
            'GScholar H-Index',
            'SINTA H-Index',
            'URL Profil SINTA',
            'Terakhir Sinkron',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->sinta_id ?? '-',
            $row->name ?? '-',
            $row->study_program ?: '-',
            $row->affiliation ?: '-',
            (int) ($row->sinta_score_3yr ?? 0),
            (int) ($row->sinta_score_overall ?? 0),
            (int) ($row->scopus_hindex ?? 0),
            (int) ($row->gs_hindex ?? 0),
            (int) ($row->sinta_hindex ?? 0),
            $row->profile_url ?: '-',
            $this->formatDate($row->last_synced_at, 'd-m-Y H:i'),
        ];
    }
}
