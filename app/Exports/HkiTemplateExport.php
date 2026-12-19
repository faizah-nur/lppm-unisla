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

class HkiTemplateExport implements WithMultipleSheets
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
                return 'Template Data HKI';
            }

            public function headings(): array
            {
                return [
                    'jenis_ki',
                    'kategori',
                    'judul',
                    'tahun_permohonan',
                    'nomor_permohonan',
                    'nomor_publikasi',
                    'tanggal_publikasi',
                    'tanggal_pengajuan',
                    'tanggal_penerimaan',
                    'pemegang_paten',
                    'inventor',
                    'status',
                    'nomor_sertifikat',
                    'tanggal_sertifikat',
                    'uraian_ciptaan',
                    'link_google_drive',
                    'tampil_gdrive_publik',
                    'link_pdki_djki',
                ];
            }

            public function array(): array
            {
                return [];
            }

            public function styles(Worksheet $sheet): array
            {
                $highestColumn = 'R';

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

                // Tandai kolom wajib: jenis_ki, judul, tahun_permohonan, inventor, status
                foreach (['A1', 'C1', 'D1', 'K1', 'L1'] as $requiredCell) {
                    $sheet->getStyle($requiredCell)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('047857');
                }

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->freezePane('A2');

                // Format teks untuk nomor-nomor resmi & format tanggal ISO
                $sheet->getStyle('D2:D500')->getNumberFormat()->setFormatCode('0');
                $sheet->getStyle('E2:F500')->getNumberFormat()->setFormatCode('@');
                $sheet->getStyle('M2:M500')->getNumberFormat()->setFormatCode('@');

                $jenisValidation = $this->makeListValidation('"Hak Cipta,Paten,Paten Sederhana,Desain Industri,Merek,Indikasi Geografis,Desain Tata Letak Sirkuit Terpadu"');
                $statusValidation = $this->makeListValidation('"Dalam Proses,Disetujui,Tercatat"');
                $publicValidation = $this->makeListValidation('"Tidak,Ya"');

                for ($row = 2; $row <= 200; $row++) {
                    $sheet->getCell("A{$row}")->setDataValidation(clone $jenisValidation);
                    $sheet->getCell("L{$row}")->setDataValidation(clone $statusValidation);
                    $sheet->getCell("Q{$row}")->setDataValidation(clone $publicValidation);
                }

                return [];
            }

            private function makeListValidation(string $formula): DataValidation
            {
                $validation = new DataValidation;
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
                $validation->setAllowBlank(true);
                $validation->setShowDropDown(true);
                $validation->setFormula1($formula);

                return $validation;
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
                    ['jenis_ki', 'WAJIB', 'Jenis KI (Hak Cipta, Paten, Paten Sederhana, Desain Industri, Merek, Indikasi Geografis, dll).', 'Hak Cipta'],
                    ['kategori', 'Opsional', 'Kategori ciptaan/invensi (mis. Program Komputer / Aplikasi, Buku / Modul Ajar, Karya Tulis / Artikel).', 'Program Komputer / Aplikasi'],
                    ['judul', 'WAJIB', 'Judul karya atau invensi HKI (maksimal 255 karakter).', 'Sistem Informasi Monitoring Riset Berbasis Web'],
                    ['tahun_permohonan', 'WAJIB', 'Tahun permohonan 4 digit angka (1900 s/d '.((int) date('Y') + 1).').', (string) date('Y')],
                    ['nomor_permohonan', 'Opsional', 'Nomor permohonan pada DJKI.', 'EC00202512345'],
                    ['nomor_publikasi', 'Opsional', 'Nomor publikasi (terutama untuk Paten).', '2025/00123'],
                    ['tanggal_publikasi', 'Opsional', 'Format YYYY-MM-DD atau DD-MM-YYYY.', date('Y').'-05-12'],
                    ['tanggal_pengajuan', 'Opsional', 'Format YYYY-MM-DD atau DD-MM-YYYY.', date('Y').'-03-01'],
                    ['tanggal_penerimaan', 'Opsional', 'Format YYYY-MM-DD atau DD-MM-YYYY.', date('Y').'-04-15'],
                    ['pemegang_paten', 'Opsional', 'Nama pemegang hak cipta / paten. Jika lebih dari 1, pisahkan dengan titik koma (;).', 'Universitas Islam Lamongan; Dr. Budi Santoso, M.Kom.'],
                    ['inventor', 'WAJIB', 'Nama inventor / pencipta. Jika lebih dari 1, pisahkan dengan titik koma (;).', 'Dr. Budi Santoso, M.Kom.; Siti Aminah, S.T., M.T.'],
                    ['status', 'WAJIB', 'Pilihan: Dalam Proses, Disetujui, atau Tercatat (default: Dalam Proses).', 'Tercatat'],
                    ['nomor_sertifikat', 'Opsional', 'Nomor sertifikat HKI yang telah terbit.', '000512345'],
                    ['tanggal_sertifikat', 'Opsional', 'Format YYYY-MM-DD atau DD-MM-YYYY.', date('Y').'-06-20'],
                    ['uraian_ciptaan', 'Opsional', 'Ringkasan atau uraian ciptaan / invensi.', 'Aplikasi berbasis web untuk pencatatan luaran penelitian dosen.'],
                    ['link_google_drive', 'Opsional', 'URL Google Drive sertifikat/berkas (diawali https://).', 'https://drive.google.com/file/d/contoh/view'],
                    ['tampil_gdrive_publik', 'Opsional', 'Isi Ya atau Tidak (default: Tidak / Hanya di Admin).', 'Ya'],
                    ['link_pdki_djki', 'Opsional', 'URL detail HKI pada portal PDKI DJKI (diawali https://).', 'https://pdki-indonesia.dgip.go.id/detail/contoh'],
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
