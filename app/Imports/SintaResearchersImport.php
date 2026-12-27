<?php

namespace App\Imports;

use App\Models\SintaResearcher;
use Illuminate\Support\Collection;

/**
 * Import and round-trip edit SINTA researchers from Excel/CSV matched by sinta_id.
 */
class SintaResearchersImport extends BaseSpreadsheetImport
{
    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $excelRow = $index + 2;
            $data = $row instanceof Collection ? $row->toArray() : (array) $row;

            if ($this->isBlankRow($data)) {
                continue;
            }

            $rawSintaId = $this->firstFilled($data, ['sinta_id']);
            $sintaId = $rawSintaId !== null ? trim((string) preg_replace('/\.0+$/', '', $rawSintaId)) : null;
            $name = $this->firstFilled($data, ['nama_peneliti', 'nama', 'name']);

            $rowErrors = [];
            if ($sintaId === null || $sintaId === '-') {
                $rowErrors[] = 'kolom sinta_id wajib diisi';
            }
            if ($name === null || $name === '-') {
                $rowErrors[] = 'kolom nama_peneliti wajib diisi';
            }

            $score3yr = $this->parseNonNegativeInt($data, ['sinta_score_3yr', 'score_3yr'], 'sinta_score_3yr', $rowErrors);
            $scoreOverall = $this->parseNonNegativeInt($data, ['sinta_score_overall', 'score_overall'], 'sinta_score_overall', $rowErrors);
            $scopusHindex = $this->parseNonNegativeInt($data, ['scopus_hindex', 'scopus_h_index'], 'scopus_hindex', $rowErrors);
            $gsHindex = $this->parseNonNegativeInt($data, ['gs_hindex', 'gscholar_h_index', 'gs_h_index', 'google_scholar_hindex'], 'gs_hindex', $rowErrors);
            $sintaHindex = $this->parseNonNegativeInt($data, ['sinta_hindex', 'sinta_h_index'], 'sinta_hindex', $rowErrors);

            $rawProfileUrl = $this->normalizeOptionalText($this->firstFilled($data, ['profile_url', 'url_profil_sinta', 'url_profil']));
            $profileUrl = $this->validateOptionalUrl($rawProfileUrl);
            if ($rawProfileUrl !== null && $profileUrl === null) {
                $rowErrors[] = 'profile_url harus berupa URL valid (https://...)';
            }

            if (! empty($rowErrors)) {
                $this->skippedCount++;
                $this->errors[] = "Baris {$excelRow}: ".implode('; ', $rowErrors);
                continue;
            }

            $studyProgram = $this->normalizeOptionalText($this->firstFilled($data, ['program_studi', 'prodi', 'study_program']));
            $affiliation = $this->normalizeOptionalText($this->firstFilled($data, ['afiliasi', 'affiliation']));

            $existing = SintaResearcher::where('sinta_id', $sintaId)->first();

            if ($existing) {
                if (! $this->updateExisting) {
                    $this->skippedCount++;
                    $this->errors[] = "Baris {$excelRow}: SINTA ID {$sintaId} sudah ada (aktifkan opsi perbarui data untuk mengedit)";
                    continue;
                }

                // Pertahankan image_url, last_synced_at, dan profile_url jika kolom di Excel dikosongkan
                $updatePayload = [
                    'name' => $name,
                    'study_program' => $studyProgram,
                    'affiliation' => $affiliation ?? $existing->affiliation,
                    'sinta_score_3yr' => $score3yr ?? $existing->sinta_score_3yr ?? 0,
                    'sinta_score_overall' => $scoreOverall ?? $existing->sinta_score_overall ?? 0,
                    'scopus_hindex' => $scopusHindex ?? $existing->scopus_hindex ?? 0,
                    'gs_hindex' => $gsHindex ?? $existing->gs_hindex ?? 0,
                    'sinta_hindex' => $sintaHindex ?? $existing->sinta_hindex ?? 0,
                    'profile_url' => $profileUrl ?? $existing->profile_url ?: "https://sinta.kemdiktisaintek.go.id/authors/profile/{$sintaId}",
                ];

                $existing->update($updatePayload);
                $this->updatedCount++;
                continue;
            }

            SintaResearcher::create([
                'sinta_id' => $sintaId,
                'name' => $name,
                'study_program' => $studyProgram,
                'affiliation' => $affiliation ?? 'Universitas Islam Lamongan',
                'sinta_score_3yr' => $score3yr ?? 0,
                'sinta_score_overall' => $scoreOverall ?? 0,
                'scopus_hindex' => $scopusHindex ?? 0,
                'gs_hindex' => $gsHindex ?? 0,
                'sinta_hindex' => $sintaHindex ?? 0,
                'profile_url' => $profileUrl ?? "https://sinta.kemdiktisaintek.go.id/authors/profile/{$sintaId}",
            ]);

            $this->insertedCount++;
        }
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<int, string>  $keys
     * @param  array<int, string>  $rowErrors
     */
    protected function parseNonNegativeInt(array $row, array $keys, string $label, array &$rowErrors): ?int
    {
        $raw = $this->firstFilled($row, $keys);
        if ($raw === null || $raw === '-') {
            return null;
        }

        $parsed = $this->parseInt($raw);
        if ($parsed === null || $parsed < 0) {
            $rowErrors[] = "{$label} harus berupa angka bulat >= 0";

            return null;
        }

        return $parsed;
    }
}
