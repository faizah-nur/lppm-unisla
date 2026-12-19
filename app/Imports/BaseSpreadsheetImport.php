<?php

namespace App\Imports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Shared parsing, counters, and single-sheet enforcement for spreadsheet imports.
 */
abstract class BaseSpreadsheetImport implements SkipsEmptyRows, ToCollection, WithHeadingRow, WithMultipleSheets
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

    protected function parseBoolean(?string $value, bool $default = false): bool
    {
        if ($value === null || $value === '' || $value === '-') {
            return $default;
        }

        $normalized = mb_strtolower(trim($value));

        if (in_array($normalized, ['ya', 'yes', 'y', '1', 'true', 'aktif', 'publik', 'tampil'], true)) {
            return true;
        }

        if (in_array($normalized, ['tidak', 'no', 'n', '0', 'false', 'nonaktif', 'admin'], true)) {
            return false;
        }

        return $default;
    }

    /**
     * Parse Excel serial date or common Indonesian/ISO string dates into Y-m-d.
     */
    protected function parseDate(?string $value, ?string &$error = null): ?string
    {
        $clean = $this->normalizeOptionalText($value);
        if ($clean === null) {
            return null;
        }

        try {
            if (is_numeric($clean)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $clean))->format('Y-m-d');
            }

            foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'Y/m/d'] as $format) {
                try {
                    $parsed = Carbon::createFromFormat($format, $clean);
                    if ($parsed !== false && $parsed->format($format) === $clean) {
                        return $parsed->format('Y-m-d');
                    }
                } catch (\Throwable) {
                    // Coba format berikutnya
                }
            }

            return Carbon::parse($clean)->format('Y-m-d');
        } catch (\Throwable) {
            $error = 'format tanggal tidak valid (gunakan YYYY-MM-DD atau DD-MM-YYYY)';

            return null;
        }
    }

    protected function validateOptionalUrl(?string $value): ?string
    {
        $clean = $this->normalizeOptionalText($value);
        if ($clean === null) {
            return null;
        }

        return filter_var($clean, FILTER_VALIDATE_URL) ? $clean : null;
    }
}
