<?php

namespace App\Imports;

use App\Models\Book;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class BooksImport implements SkipsEmptyRows, ToCollection, WithHeadingRow, WithMultipleSheets
{
    public int $insertedCount = 0;

    public int $updatedCount = 0;

    public int $skippedCount = 0;

    /** @var list<string> */
    public array $errors = [];

    public function __construct(protected bool $updateExisting = false) {}

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function collection(Collection $rows): void
    {
        $maxYear = (int) date('Y') + 1;

        foreach ($rows as $index => $row) {
            $excelRow = $index + 2;
            $data = $row instanceof Collection ? $row->toArray() : (array) $row;

            if ($this->isBlankRow($data)) {
                continue;
            }

            $title = $this->firstFilled($data, ['judul', 'judul_buku', 'title']);
            $author = $this->firstFilled($data, ['penulis', 'penulis_author', 'author']);
            $rawYear = $this->firstFilled($data, ['tahun_terbit', 'tahun', 'year']);

            $rowErrors = [];
            if ($title === null) {
                $rowErrors[] = 'kolom judul wajib diisi';
            }
            if ($author === null) {
                $rowErrors[] = 'kolom penulis wajib diisi';
            }

            $year = $this->parseInt($rawYear);
            if ($year === null || $year < 1900 || $year > $maxYear) {
                $rowErrors[] = "tahun_terbit harus angka 1900-{$maxYear}";
            }

            $rawPages = $this->firstFilled($data, ['jumlah_halaman', 'halaman', 'pages']);
            $pages = $this->parseInt($rawPages);
            if ($rawPages !== null && ($pages === null || $pages < 1)) {
                $rowErrors[] = 'jumlah_halaman harus berupa angka bulat positif';
            }

            $gdriveUrl = $this->firstFilled($data, ['tautan_google_drive', 'link_google_drive', 'gdrive_url']);
            if ($gdriveUrl === '-') {
                $gdriveUrl = null;
            }
            if ($gdriveUrl !== null && ! filter_var($gdriveUrl, FILTER_VALIDATE_URL)) {
                $rowErrors[] = 'tautan_google_drive harus berupa URL valid (https://...)';
            }

            if (! empty($rowErrors)) {
                $this->skippedCount++;
                $this->errors[] = "Baris {$excelRow}: ".implode('; ', $rowErrors);
                continue;
            }

            $isbn = $this->normalizeOptionalText($this->firstFilled($data, ['isbn']));
            if ($isbn !== null && mb_strlen($isbn) > 25) {
                $isbn = mb_substr($isbn, 0, 25);
            }

            $payload = [
                'isbn' => $isbn,
                'category' => $this->normalizeOptionalText($this->firstFilled($data, ['kategori', 'kategori_buku', 'category'])),
                'title' => $title,
                'author' => $author,
                'publisher' => $this->normalizeOptionalText($this->firstFilled($data, ['penerbit', 'publisher'])),
                'city' => $this->normalizeOptionalText($this->firstFilled($data, ['kota_terbit', 'kota', 'city'])),
                'year' => $year,
                'pages' => $pages,
                'gdrive_url' => $gdriveUrl,
                'show_gdrive_public' => $this->parseBoolean($this->firstFilled($data, ['tampil_gdrive_publik', 'tampil_publik', 'show_gdrive_public'])),
            ];

            if ($this->updateExisting) {
                $existing = $this->findExistingBook($isbn, $title, $year);
                if ($existing) {
                    $existing->update($payload);
                    $this->updatedCount++;
                    continue;
                }
            }

            Book::create($payload);
            $this->insertedCount++;
        }
    }

    protected function findExistingBook(?string $isbn, string $title, int $year): ?Book
    {
        if ($isbn !== null) {
            $byIsbn = Book::where('isbn', $isbn)->first();
            if ($byIsbn) {
                return $byIsbn;
            }
        }

        return Book::whereRaw('LOWER(title) = ?', [mb_strtolower($title)])
            ->where('year', $year)
            ->first();
    }

    protected function isBlankRow(array $row): bool
    {
        foreach ($row as $value) {
            if ($value !== null && trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    protected function firstFilled(array $row, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row)) {
                $val = trim((string) ($row[$key] ?? ''));
                if ($val !== '') {
                    return $val;
                }
            }
        }

        return null;
    }

    protected function normalizeOptionalText(?string $value): ?string
    {
        if ($value === null || $value === '' || $value === '-') {
            return null;
        }

        return $value;
    }

    protected function parseInt(?string $value): ?int
    {
        if ($value === null || $value === '' || $value === '-') {
            return null;
        }

        if (! is_numeric($value)) {
            return null;
        }

        return (int) round((float) $value);
    }

    protected function parseBoolean(?string $value): bool
    {
        if ($value === null) {
            return false;
        }

        return in_array(mb_strtolower(trim($value)), ['ya', 'yes', 'y', '1', 'true', 'aktif', 'publik'], true);
    }
}
