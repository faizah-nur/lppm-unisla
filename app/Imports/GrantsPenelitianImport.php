<?php

namespace App\Imports;

use App\Models\Grant;
use App\Models\GrantMember;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GrantsPenelitianImport implements SkipsEmptyRows, ToModel, WithChunkReading, WithHeadingRow
{
    public int $importedCount = 0;

    public int $skippedCount = 0;

    /** @var array<string, int> */
    public array $categoryCounts = [
        'internal' => 0,
        'eksternal_dn' => 0,
        'internasional' => 0,
    ];

    protected function kategoriKegiatan(): string
    {
        return 'Penelitian';
    }

    public function model(array $row)
    {
        $judul = trim((string) ($row['judul'] ?? ''));
        $namaKetua = trim((string) ($row['nama_ketua'] ?? ''));

        if ($judul === '' && $namaKetua === '') {
            $this->skippedCount++;

            return null;
        }

        // Petakan teks bebas "Kategori Sumber Dana" dari Excel ke enum database
        $rawKategori = $row['kategori_sumber_dana'] ?? $row['kategori_sumber'] ?? null;
        $kategoriSumber = Grant::resolveKategoriSumber($rawKategori !== null ? (string) $rawKategori : null);

        $grant = Grant::create([
            'kategori_kegiatan' => $this->kategoriKegiatan(),
            'kategori_sumber' => $kategoriSumber,

            'sinta_id_ketua' => $this->nullableString($row['sinta_id_ketua'] ?? null),
            'nama_ketua' => $namaKetua !== '' ? $namaKetua : '-',
            'nidn_ketua' => trim((string) ($row['nidn_ketua'] ?? '')) ?: '-',
            'afiliasi_ketua' => $this->nullableString($row['afiliasi_ketua'] ?? null),

            'judul' => $judul !== '' ? $judul : '-',
            'nama_singkat_skema' => $this->nullableString($row['nama_singkat_skema'] ?? null),
            'thn_pertama_usulan' => $this->nullableInt($row['thn_pertama_usulan'] ?? null),
            'thn_usulan_kegiatan' => $this->nullableInt($row['thn_usulan_kegiatan'] ?? null) ?? (int) now()->year,
            'thn_pelaksanaan_kegiatan' => $this->nullableInt($row['thn_pelaksanaan_kegiatan'] ?? null) ?? (int) now()->year,
            'lama_kegiatan_tahun' => $this->nullableInt($row['lama_kegiatantahun'] ?? $row['lama_kegiatan_tahun'] ?? null),
            'bidang_fokus' => $this->nullableString($row['bidang_fokus'] ?? null),
            'nama_skema' => $this->nullableString($row['nama_skema'] ?? null),
            'status_usulan' => Grant::normalizeStatusUsulan($row['status_usulan_hanya_didanai'] ?? $row['status_usulan'] ?? null),
            'target_tkt' => $this->nullableString($row['target_tkt'] ?? null),
            'nama_program_hibah' => $this->nullableString($row['nama_program_hibah'] ?? null),

            'negara_sumber_dana' => $this->nullableString($row['negara_sumber_dana'] ?? null),
            'sumber_dana' => trim((string) ($row['sumber_dana'] ?? '')) ?: '-',
            'dana_disetujui' => $this->parseMoney($row['dana_disetujui'] ?? 0),
            'nama_institusi_penerima_dana' => $this->nullableString($row['nama_institusi_penerima_dana'] ?? null),
            'link_kontrak' => $this->nullableString($row['link_kontrak'] ?? null),

            'nama_mahasiswa' => $this->nullableString($row['nama_mahasiswa'] ?? null),
            'nim_mahasiswa' => $this->nullableString($row['nim'] ?? $row['nim_mahasiswa'] ?? null),
            'prodi_mahasiswa' => $this->nullableString($row['program_studi'] ?? $row['prodi_mahasiswa'] ?? null),
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $namaMember = trim((string) ($row['nama_member'.$i] ?? $row['nama_member_sinta'.$i] ?? ''));
            if ($namaMember !== '') {
                GrantMember::create([
                    'grant_id' => $grant->id,
                    'sinta_id' => $this->nullableString($row['sinta_id_member'.$i] ?? $row['sinta_id_member_sinta'.$i] ?? null),
                    'nidn' => trim((string) ($row['nidn_member'.$i] ?? $row['nidn_member_sinta'.$i] ?? '')) ?: '-',
                    'nama' => $namaMember,
                    'urutan' => $i,
                ]);
            }
        }

        $this->importedCount++;
        $this->categoryCounts[$kategoriSumber] = ($this->categoryCounts[$kategoriSumber] ?? 0) + 1;

        return $grant;
    }

    public function summaryText(): string
    {
        $parts = [];
        foreach (Grant::kategoriSumberOptions() as $key => $label) {
            $count = $this->categoryCounts[$key] ?? 0;
            if ($count > 0) {
                $parts[] = "{$label}: {$count}";
            }
        }

        $detail = ! empty($parts) ? ' ('.implode(', ', $parts).')' : '';
        $skipped = $this->skippedCount > 0 ? " {$this->skippedCount} baris kosong/tidak lengkap dilewati." : '';

        return "{$this->importedCount} data {$this->kategoriKegiatan()} berhasil diimpor{$detail}.{$skipped}";
    }

    public function chunkSize(): int
    {
        return 100;
    }

    protected function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $clean = trim((string) $value);

        return $clean !== '' && $clean !== '-' ? $clean : null;
    }

    protected function nullableInt(mixed $value): ?int
    {
        if ($value === null) {
            return null;
        }
        $clean = trim((string) $value);

        return is_numeric($clean) ? (int) round((float) $clean) : null;
    }

    protected function parseMoney(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0;
        }
        if (is_numeric($value)) {
            return (float) $value;
        }

        $cleaned = preg_replace('/[^0-9,.\-]/', '', (string) $value) ?? '';
        if ($cleaned === '') {
            return 0;
        }

        // Format Indonesia: 15.000.000 atau 15.000.000,50
        if (str_contains($cleaned, '.') && str_contains($cleaned, ',')) {
            $cleaned = str_replace('.', '', $cleaned);
            $cleaned = str_replace(',', '.', $cleaned);
        } elseif (substr_count($cleaned, '.') > 1) {
            $cleaned = str_replace('.', '', $cleaned);
        } elseif (str_contains($cleaned, ',')) {
            $cleaned = str_replace(',', '.', $cleaned);
        }

        return is_numeric($cleaned) ? (float) $cleaned : 0;
    }
}
