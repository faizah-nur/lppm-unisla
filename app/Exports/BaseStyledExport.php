<?php

namespace App\Exports;

use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

abstract class BaseStyledExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected int $rowNumber = 0;

    protected function nextRowNumber(): int
    {
        return ++$this->rowNumber;
    }

    protected function cleanText(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '-';
        }

        $plain = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $collapsed = preg_replace('/\s+/u', ' ', trim($plain));

        return $collapsed !== '' ? $collapsed : '-';
    }

    protected function formatDate($date, string $format = 'd-m-Y'): string
    {
        if (blank($date)) {
            return '-';
        }

        try {
            return \Carbon\Carbon::parse($date)->format($format);
        } catch (\Throwable $e) {
            return (string) $date;
        }
    }

    protected function formatBoolean(mixed $value, string $trueLabel = 'Ya', string $falseLabel = 'Tidak'): string
    {
        return $value ? $trueLabel : $falseLabel;
    }

    protected function formatFileUrl(?string $path): string
    {
        return filled($path) ? url(Storage::url($path)) : '-';
    }

    protected function formatFileUrls(mixed $paths): string
    {
        if (is_string($paths)) {
            $decoded = json_decode($paths, true);
            $paths = is_array($decoded) ? $decoded : (filled($paths) ? [$paths] : []);
        }

        if (! is_array($paths) || empty($paths)) {
            return '-';
        }

        $urls = [];
        foreach ($paths as $item) {
            $path = is_array($item) ? ($item['path'] ?? null) : $item;
            if (filled($path)) {
                $urls[] = url(Storage::url((string) $path));
            }
        }

        return ! empty($urls) ? implode("\n", $urls) : '-';
    }

    public function styles(Worksheet $sheet): array
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = max(1, $sheet->getHighestRow());

        $sheet->getStyle("A1:{$highestColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '065F46'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'D1D5DB'],
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->freezePane('A2');

        return [];
    }
}
