<?php

namespace App\Imports;

use App\Models\Hki;
use Illuminate\Support\Collection;

class HkisImport extends BaseSpreadsheetImport
{
    public function collection(Collection $rows): void
    {
        $maxYear = (int) date('Y') + 1;

        foreach ($rows as $index => $row) {
            $excelRow = $index + 2;
            $data = $row instanceof Collection ? $row->toArray() : (array) $row;

            if ($this->isBlankRow($data)) {
                continue;
            }

            $jenisKi = $this->firstFilled($data, ['jenis_ki', 'jenis']);
            $judul = $this->firstFilled($data, ['judul', 'judul_karya_invensi', 'title']);
            $inventor = $this->firstFilled($data, ['inventor', 'inventor_pencipta', 'pencipta']);
            $rawYear = $this->firstFilled($data, ['tahun_permohonan', 'tahun']);

            $rowErrors = [];
            if ($jenisKi === null) {
                $rowErrors[] = 'kolom jenis_ki wajib diisi';
            }
            if ($judul === null) {
                $rowErrors[] = 'kolom judul wajib diisi';
            }
            if ($inventor === null) {
                $rowErrors[] = 'kolom inventor wajib diisi';
            }

            $tahunPermohonan = $this->parseInt($rawYear);
            if ($tahunPermohonan === null || $tahunPermohonan < 1900 || $tahunPermohonan > $maxYear) {
                $rowErrors[] = "tahun_permohonan harus angka 1900-{$maxYear}";
            }

            $dateFields = [
                'tanggal_publikasi' => ['tanggal_publikasi'],
                'tanggal_pengajuan' => ['tanggal_pengajuan'],
                'tanggal_penerimaan' => ['tanggal_penerimaan'],
                'tanggal_sertifikat' => ['tanggal_sertifikat'],
            ];

            $parsedDates = [];
            foreach ($dateFields as $field => $aliases) {
                $dateError = null;
                $parsedDates[$field] = $this->parseDate($this->firstFilled($data, $aliases), $dateError);
                if ($dateError !== null) {
                    $rowErrors[] = "{$field}: {$dateError}";
                }
            }

            $rawGdrive = $this->normalizeOptionalText($this->firstFilled($data, ['link_google_drive', 'gdrive_url']));
            $gdriveUrl = $this->validateOptionalUrl($rawGdrive);
            if ($rawGdrive !== null && $gdriveUrl === null) {
                $rowErrors[] = 'link_google_drive harus berupa URL valid (https://...)';
            }

            $rawPdki = $this->normalizeOptionalText($this->firstFilled($data, ['link_pdki_djki', 'pdki_url']));
            $pdkiUrl = $this->validateOptionalUrl($rawPdki);
            if ($rawPdki !== null && $pdkiUrl === null) {
                $rowErrors[] = 'link_pdki_djki harus berupa URL valid (https://...)';
            }

            if (! empty($rowErrors)) {
                $this->skippedCount++;
                $this->errors[] = "Baris {$excelRow}: ".implode('; ', $rowErrors);
                continue;
            }

            $nomorPermohonan = $this->normalizeOptionalText($this->firstFilled($data, ['nomor_permohonan']));
            $nomorSertifikat = $this->normalizeOptionalText($this->firstFilled($data, ['nomor_sertifikat']));

            $payload = [
                'jenis_ki' => mb_substr($jenisKi, 0, 255),
                'kategori' => $this->normalizeOptionalText($this->firstFilled($data, ['kategori'])),
                'judul' => mb_substr($judul, 0, 255),
                'tahun_permohonan' => $tahunPermohonan,
                'nomor_permohonan' => $nomorPermohonan,
                'nomor_publikasi' => $this->normalizeOptionalText($this->firstFilled($data, ['nomor_publikasi'])),
                'tanggal_publikasi' => $parsedDates['tanggal_publikasi'],
                'tanggal_pengajuan' => $parsedDates['tanggal_pengajuan'],
                'tanggal_penerimaan' => $parsedDates['tanggal_penerimaan'],
                'pemegang_paten' => $this->normalizeOptionalText($this->firstFilled($data, ['pemegang_paten', 'pemegang_paten_hak_cipta'])),
                'inventor' => $inventor,
                'status' => $this->normalizeStatus($this->firstFilled($data, ['status'])),
                'nomor_sertifikat' => $nomorSertifikat,
                'tanggal_sertifikat' => $parsedDates['tanggal_sertifikat'],
                'uraian_ciptaan' => $this->normalizeOptionalText($this->firstFilled($data, ['uraian_ciptaan', 'abstrak'])),
                'gdrive_url' => $gdriveUrl,
                'show_gdrive_public' => $this->parseBoolean($this->firstFilled($data, ['tampil_gdrive_publik', 'show_gdrive_public']), false),
                'pdki_url' => $pdkiUrl,
            ];

            if ($this->updateExisting) {
                $existing = $this->findExistingHki($nomorPermohonan, $nomorSertifikat, $payload['judul'], $tahunPermohonan);
                if ($existing) {
                    $existing->update($payload);
                    $this->updatedCount++;
                    continue;
                }
            }

            Hki::create($payload);
            $this->insertedCount++;
        }
    }

    protected function normalizeStatus(?string $status): string
    {
        if ($status === null || $status === '-' || $status === '') {
            return 'Dalam Proses';
        }

        return match (mb_strtolower(trim($status))) {
            'disetujui' => 'Disetujui',
            'tercatat' => 'Tercatat',
            'dalam proses' => 'Dalam Proses',
            default => trim($status),
        };
    }

    protected function findExistingHki(?string $nomorPermohonan, ?string $nomorSertifikat, string $judul, int $tahun): ?Hki
    {
        if ($nomorPermohonan !== null) {
            $byPermohonan = Hki::where('nomor_permohonan', $nomorPermohonan)->first();
            if ($byPermohonan) {
                return $byPermohonan;
            }
        }

        if ($nomorSertifikat !== null) {
            $bySertifikat = Hki::where('nomor_sertifikat', $nomorSertifikat)->first();
            if ($bySertifikat) {
                return $bySertifikat;
            }
        }

        return Hki::whereRaw('LOWER(judul) = ?', [mb_strtolower($judul)])
            ->where('tahun_permohonan', $tahun)
            ->first();
    }
}
