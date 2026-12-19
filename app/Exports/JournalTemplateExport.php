<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JournalTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            $this->makeInputSheet(),
            $this->makeGuideSheet(),
        ];
    }

    protected function makeInputSheet(): object
    {
        return new class implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
        {
            public function title(): string
            {
                return 'Template Direktori Jurnal';
            }

            public function headings(): array
            {
                return [
                    'nama_jurnal',
                    'deskripsi',
                    'link_url_jurnal',
                    'status_tampil',
                ];
            }

            public function array(): array
            {
                return [];
            }

            public function styles(Worksheet $sheet): array
            {
                $sheet->getStyle('A1:D1')->applyFromArray([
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
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                // Tandai kolom wajib: nama_jurnal, deskripsi, link_url_jurnal
                foreach (['A1', 'B1', 'C1'] as $requiredCell) {
                    $sheet->getStyle($requiredCell)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('047857');
                }

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->freezePane('A2');

                $validation = $sheet->getCell('D2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setFormula1('"Aktif,Nonaktif"');

                for ($row = 2; $row <= 200; $row++) {
                    $sheet->getCell("D{$row}")->setDataValidation(clone $validation);
                }

                return [];
            }
        };
    }

    protected function makeGuideSheet(): object
    {
        return new class implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
        {
            public function title(): string
            {
                return 'Panduan & Contoh';
            }

            public function headings(): array
            {
                return [
                    'Nama Kolom',
                    'Status',
                    'Aturan & Format Pengisian',
                    'Contoh Pengisian',
                ];
            }

            public function array(): array
            {
                return [
                    ['nama_jurnal', 'WAJIB', 'Nama jurnal ilmiah berkala (maksimal 255 karakter).', 'IJASC (International Journal of Applied Science)'],
                    ['deskripsi', 'WAJIB', 'Deskripsi singkat ruang lingkup atau fokus jurnal.', 'Jurnal ilmiah multidisiplin bidang sains terapan dan teknologi.'],
                    ['link_url_jurnal', 'WAJIB', 'URL lengkap OJS/website jurnal diawali https:// atau http://.', 'https://jurnal.unisla.ac.id/index.php/ijasc'],
                    ['status_tampil', 'Opsional', 'Isi Aktif/Ya (tampil di website) atau Nonaktif/Tidak (disembunyikan). Default: Aktif. Cover dapat diunggah via Edit setelah import.', 'Aktif'],
                ];
            }

            public function styles(Worksheet $sheet): array
            {
                $highestRow = $sheet->getHighestRow();

                $sheet->getStyle('A1:D1')->applyFromArray([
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

                $sheet->getStyle("A1:D{$highestRow}")->applyFromArray([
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

                $sheet->getRowDimension(1)->setRowHeight(24);
                $sheet->freezePane('A2');

                return [];
            }
        };
    }
}
