<?php

namespace App\Exports;

use App\Models\Hki;

class HkisExport extends BaseStyledExport
{
    public function title(): string
    {
        return 'Rekap Data HKI';
    }

    public function query()
    {
        return Hki::query()
            ->orderByDesc('tahun_permohonan')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'No',
            'Jenis KI',
            'Kategori',
            'Judul Karya / Invensi',
            'Tahun Permohonan',
            'Nomor Permohonan',
            'Nomor Publikasi',
            'Tanggal Publikasi',
            'Tanggal Pengajuan',
            'Tanggal Penerimaan',
            'Pemegang Paten / Hak Cipta',
            'Inventor / Pencipta',
            'Status',
            'Nomor Sertifikat',
            'Tanggal Sertifikat',
            'Uraian Ciptaan',
            'Link Google Drive',
            'Tampil GDrive Publik',
            'Link PDKI DJKI',
            'Dibuat Pada',
        ];
    }

    public function map($row): array
    {
        return [
            $this->nextRowNumber(),
            $row->jenis_ki ?? '-',
            $row->kategori ?: '-',
            $row->judul ?? '-',
            $row->tahun_permohonan ?? '-',
            $row->nomor_permohonan ?: '-',
            $row->nomor_publikasi ?: '-',
            $this->formatDate($row->tanggal_publikasi),
            $this->formatDate($row->tanggal_pengajuan),
            $this->formatDate($row->tanggal_penerimaan),
            $row->pemegang_paten ?: '-',
            $row->inventor ?: '-',
            $row->status ?? '-',
            $row->nomor_sertifikat ?: '-',
            $this->formatDate($row->tanggal_sertifikat),
            $this->cleanText($row->uraian_ciptaan),
            $row->gdrive_url ?: '-',
            $row->show_gdrive_public ? 'Ya' : 'Tidak',
            $row->pdki_url ?: '-',
            $this->formatDate($row->created_at, 'd-m-Y H:i'),
        ];
    }
}
