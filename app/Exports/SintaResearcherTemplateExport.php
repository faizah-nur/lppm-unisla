<?php

namespace App\Exports;

use App\Models\SintaResearcher;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Editable Excel template pre-filled with the latest synced SINTA researcher data.
 */
class SintaResearcherTemplateExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            $this->makeDataSheet(),
            $this->makeGuideSheet(),
        ];
    }

    protected function makeDataSheet(): object
    {
        $rows = SintaResearcher::query()
            ->orderByDesc('sinta_score_3yr')
            ->orderBy('name')
            ->get()
            ->map(fn (SintaResearcher $r): array => [
                (string) $r->sinta_id,
                (string) $r->name,
                $r->study_program ?? '',
                $r->affiliation ?? '',
                (int) ($r->sinta_score_3yr ?? 0),
                (int) ($r->sinta_score_overall ?? 0),
                (int) ($r->scopus_hindex ?? 0),
                (int) ($r->gs_hindex ?? 0),
                (int) ($r->sinta_hindex ?? 0),
                $r->profile_url ?? '',
            ])
            ->values()
            ->all();

        return new class($rows) implements FromArray, ShouldAutoSize, WithHeadings, WithStyles, WithTitle
        {
            /**
             * @param  array<int, array<int, mixed>>  $rows
             */
            public function __construct(protected array $rows) {}

            public function title(): string
            {
                return 'Template Peneliti SINTA';
            }

            public function headings(): array
            {
                return [
                    'sinta_id',
                    'nama_peneliti',
                    'program_studi',
                    'afiliasi',
                    'sinta_score_3yr',
                    'sinta_score_overall',
                    'scopus_hindex',
                    'gs_hindex',
                    'sinta_hindex',
                    'profile_url',
                ];
            }

            public function array(): array
            {
                return $this->rows;
            }

            public function styles(Worksheet $sheet): array
            {
                $highestColumn = 'J';
                $highestRow = max(1, count($this->rows) + 1);
                $formatEndRow = max(500, $highestRow + 100);

                // Header style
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

                // Tandai kolom wajib (sinta_id, nama_peneliti)
                foreach (['A1', 'B1'] as $requiredCell) {
                    $sheet->getStyle($requiredCell)->getFill()
                        ->setFillType(Fill::FILL_SOLID)
                        ->getStartColor()
                        ->setRGB('047857');
                }

                // Borders untuk semua baris terisi
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'D1D5DB'],
                        ],
                    ],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // Pastikan kolom sinta_id bertipe teks agar tidak berubah ke notasi ilmiah
                $sheet->getStyle("A2:A{$formatEndRow}")->getNumberFormat()->setFormatCode('@');
                foreach ($this->rows as $idx => $rowData) {
                    $excelRow = $idx + 2;
                    $sheet->setCellValueExplicit("A{$excelRow}", (string) $rowData[0], DataType::TYPE_STRING);
                }

                // Kolom skor & h-index diformat sebagai angka bulat
                $sheet->getStyle("E2:I{$formatEndRow}")->getNumberFormat()->setFormatCode('0');

                $sheet->getRowDimension(1)->setRowHeight(26);
                $sheet->freezePane('A2');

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
                return 'Panduan Pengisian';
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
                    ['sinta_id', 'WAJIB', 'ID unik peneliti dari SINTA. Jangan diubah jika ingin mengedit data peneliti yang sudah ada. Gunakan SINTA ID baru untuk menambah peneliti baru.', '6020108'],
                    ['nama_peneliti', 'WAJIB', 'Nama lengkap peneliti.', 'NUR AZIZAH AFFANDY'],
                    ['program_studi', 'Opsional', 'Nama program studi peneliti (boleh dikosongkan).', 'S1 - Teknik Sipil'],
                    ['afiliasi', 'Opsional', 'Nama perguruan tinggi/institusi. Default jika kosong saat tambah baru: Universitas Islam Lamongan.', 'Universitas Islam Lamongan'],
                    ['sinta_score_3yr', 'Opsional', 'Angka bulat >= 0. Default jika kosong: 0.', '373'],
                    ['sinta_score_overall', 'Opsional', 'Angka bulat >= 0. Default jika kosong: 0.', '642'],
                    ['scopus_hindex', 'Opsional', 'Angka bulat >= 0. Default jika kosong: 0.', '2'],
                    ['gs_hindex', 'Opsional', 'Angka bulat >= 0 (Google Scholar H-Index). Default jika kosong: 0.', '12'],
                    ['sinta_hindex', 'Opsional', 'Angka bulat >= 0. Default jika kosong: 0.', '0'],
                    ['profile_url', 'Opsional', 'URL profil SINTA diawali https://. Jika dikosongkan saat tambah baru, otomatis dibuat dari sinta_id.', 'https://sinta.kemdiktisaintek.go.id/authors/profile/6020108'],
                    ['CATATAN EDIT', 'PENTING', 'Sheet pertama sudah diisi otomatis dengan data terbaru hasil sinkronisasi. Edit langsung nilainya lalu upload kembali pada menu Import Excel (aktifkan opsi Perbarui data).', 'Menghapus baris di Excel TIDAK menghapus data di website. Foto profil & waktu sinkronisasi terakhir tetap aman.'],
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

                // Highlight catatan penting
                $sheet->getStyle("A{$highestRow}:D{$highestRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('ECFDF5');

                $sheet->getRowDimension(1)->setRowHeight(24);
                $sheet->freezePane('A2');

                return [];
            }
        };
    }
}
