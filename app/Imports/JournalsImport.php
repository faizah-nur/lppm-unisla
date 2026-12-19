<?php

namespace App\Imports;

use App\Models\Journal;
use Illuminate\Support\Collection;

class JournalsImport extends BaseSpreadsheetImport
{
    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $excelRow = $index + 2;
            $data = $row instanceof Collection ? $row->toArray() : (array) $row;

            if ($this->isBlankRow($data)) {
                continue;
            }

            $title = $this->firstFilled($data, ['nama_jurnal', 'judul', 'title']);
            $description = $this->firstFilled($data, ['deskripsi', 'deskripsi_singkat', 'description']);
            $rawUrl = $this->firstFilled($data, ['link_url_jurnal', 'url_jurnal', 'external_url', 'link']);
            $externalUrl = $this->validateOptionalUrl($rawUrl);

            $rowErrors = [];
            if ($title === null) {
                $rowErrors[] = 'kolom nama_jurnal wajib diisi';
            }
            if ($description === null) {
                $rowErrors[] = 'kolom deskripsi wajib diisi';
            }
            if ($rawUrl === null) {
                $rowErrors[] = 'kolom link_url_jurnal wajib diisi';
            } elseif ($externalUrl === null) {
                $rowErrors[] = 'link_url_jurnal harus berupa URL valid (https://...)';
            }

            if (! empty($rowErrors)) {
                $this->skippedCount++;
                $this->errors[] = "Baris {$excelRow}: ".implode('; ', $rowErrors);
                continue;
            }

            $isActive = $this->parseBoolean($this->firstFilled($data, ['status_tampil', 'status_aktif', 'is_active']), true);

            $payload = [
                'title' => mb_substr($title, 0, 255),
                'description' => $description,
                'external_url' => $externalUrl,
                'is_active' => $isActive,
            ];

            if ($this->updateExisting) {
                $existing = $this->findExistingJournal($payload['title'], $externalUrl);
                if ($existing) {
                    $existing->update($payload);
                    $this->updatedCount++;
                    continue;
                }
            }

            // Gunakan string kosong bila cover belum diunggah agar aman pada skema lama NOT NULL
            $payload['cover_image'] = '';

            Journal::create($payload);
            $this->insertedCount++;
        }
    }

    protected function findExistingJournal(string $title, string $externalUrl): ?Journal
    {
        $byUrl = Journal::whereRaw('LOWER(external_url) = ?', [mb_strtolower($externalUrl)])->first();
        if ($byUrl) {
            return $byUrl;
        }

        return Journal::whereRaw('LOWER(title) = ?', [mb_strtolower($title)])->first();
    }
}
