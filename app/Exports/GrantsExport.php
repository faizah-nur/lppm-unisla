<?php

namespace App\Exports;

use App\Models\Grant;

class GrantsExport extends BaseStyledExport
{
    public function __construct(protected string $kategoriKegiatan = 'Penelitian') {}

    public function title(): string
    {
        return 'Rekap Data '.$this->kategoriKegiatan;
    }

    public function query()
    {
        return Grant::query()
            ->with(['members' => fn ($q) => $q->orderBy('urutan')])
            ->where('kategori_kegiatan', $this->kategoriKegiatan)
            ->orderByDesc('thn_pelaksanaan_kegiatan')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Kategori Kegiatan',
            'Kategori Sumber',
            'Judul',
            'Nama Ketua',
            'NIDN Ketua',
            'SINTA ID Ketua',
            'Afiliasi Ketua',
            'Daftar Anggota',
            'Nama Skema',
            'Nama Singkat Skema',
            'Bidang Fokus',
            'Tahun Usulan',
            'Tahun Pelaksanaan',
            'Lama Kegiatan (Tahun)',
            'Status Usulan',
            'Target TKT',
            'Program Hibah',
            'Sumber Dana',
            'Negara Sumber Dana',
            'Dana Disetujui',
            'Institusi Penerima Dana',
            'Link Kontrak',
            'Mahasiswa Terlibat',
            'NIM Mahasiswa',
            'Prodi Mahasiswa',
        ];
    }

    public function map($row): array
    {
        $membersText = $row->members->isNotEmpty()
            ? $row->members->map(fn ($member) => trim($member->nama.($member->nidn && $member->nidn !== '-' ? ' (NIDN: '.$member->nidn.')' : '')))->implode('; ')
            : '-';

        return [
            $this->nextRowNumber(),
            $row->kategori_kegiatan ?? '-',
            $row->kategori_sumber ?? '-',
            $row->judul ?? '-',
            $row->nama_ketua ?? '-',
            $row->nidn_ketua ?: '-',
            $row->sinta_id_ketua ?: '-',
            $row->afiliasi_ketua ?: '-',
            $membersText,
            $row->nama_skema ?: '-',
            $row->nama_singkat_skema ?: '-',
            $row->bidang_fokus ?: '-',
            $row->thn_usulan_kegiatan ?: '-',
            $row->thn_pelaksanaan_kegiatan ?: '-',
            $row->lama_kegiatan_tahun ?: '-',
            $row->status_usulan ?: '-',
            $row->target_tkt ?: '-',
            $row->nama_program_hibah ?: '-',
            $row->sumber_dana ?: '-',
            $row->negara_sumber_dana ?: '-',
            (float) ($row->dana_disetujui ?? 0),
            $row->nama_institusi_penerima_dana ?: '-',
            $row->link_kontrak ?: '-',
            $row->nama_mahasiswa ?: '-',
            $row->nim_mahasiswa ?: '-',
            $row->prodi_mahasiswa ?: '-',
        ];
    }
}
