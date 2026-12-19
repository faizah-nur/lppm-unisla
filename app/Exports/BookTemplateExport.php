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

class BookTemplateExport implements WithMultipleSheets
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
                return 'Template Data Buku';
            }

            public function headings(): array
            {
                return [
                    'isbn',
                    'kategori',
                    'judul',
                    'penulis',
                    'penerbit',
                    'kota_terbit',
                    'tahun_terbit',
                    'jumlah_halaman',
                    'tautan_google_drive',
                    'tampil_gdrive_publik',
                ];
            }

            public function array(): array
            {
                return [];
            }

            public function styles(Worksheet $sheet): array
            {
                $highestColumn = 'J';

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
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                ]);

                // Tandai header kolom wajib (judul, penulis, tahun_terbit)
                foreach (['C1', 'D1', 'G1'] as $requiredCell) {
                    $sheet->getStyle($requiredCell)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('047857');
                }

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->freezePane('A2');

                $sheet->getStyle('A2:A500')->getNumberFormat()->setFormatCode('@');
                $sheet->getStyle('G2:H500')->getNumberFormat()->setFormatCode('0');

                $validation = $sheet->getCell('J2')->getDataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setFormula1('"Tidak,Ya"');

                for ($row = 2; $row <= 200; $row++) {
                    $sheet->getCell("J{$row}")->setDataValidation(clone $validation);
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
                    ['isbn', 'Opsional', 'Nomor ISBN buku (maksimal 25 karakter). Format teks agar tanda hubung tidak hilang.', '978-602-1234-56-7'],
                    ['kategori', 'Opsional', 'Kategori buku, misal: Buku Referensi, Buku Monograf, Buku Ajar, Buku Umum.', 'Buku Ajar'],
                    ['judul', 'WAJIB', 'Judul lengkap buku.', 'Algoritma dan Pemrograman Berbasis Web'],
                    ['penulis', 'WAJIB', 'Nama lengkap & gelar penulis. Jika lebih dari 1 penulis, pisahkan dengan tanda titik koma (;).', 'Dr. Budi Santoso, M.Kom.; Siti Aminah, S.T., M.T.'],
                    ['penerbit', 'Opsional', 'Nama penerbit buku.', 'Unisla Press'],
                    ['kota_terbit', 'Opsional', 'Kota penerbitan buku.', 'Lamongan'],
                    ['tahun_terbit', 'WAJIB', 'Tahun terbit 4 digit angka (1900 s/d '.((int) date('Y') + 1).').', (string) date('Y')],
                    ['jumlah_halaman', 'Opsional', 'Angka bulat jumlah halaman buku (tanpa tulisan halaman).', '210'],
                    ['tautan_google_drive', 'Opsional', 'URL Google Drive lengkap diawali https:// atau http://.', 'https://drive.google.com/file/d/contoh/view'],
                    ['tampil_gdrive_publik', 'Opsional', 'Isi Ya (tampil ke pengunjung website) atau Tidak (hanya di admin). Default: Tidak.', 'Ya'],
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
