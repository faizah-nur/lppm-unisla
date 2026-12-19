<?php

namespace App\Filament\Resources\BookResource\Pages;

use App\Exports\BooksExport;
use App\Exports\BookTemplateExport;
use App\Filament\Resources\BookResource;
use App\Imports\BooksImport;
use App\Support\ExportExcelAction;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ListBooks extends ListRecords
{
    protected static string $resource = BookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download_template')
                ->label('Download Template')
                ->icon('heroicon-o-document-arrow-down')
                ->color('info')
                ->action(fn () => Excel::download(
                    new BookTemplateExport(),
                    'template-import-buku.xlsx'
                )),

            Actions\Action::make('import_excel')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->modalHeading('Import Data Buku dari Excel')
                ->modalDescription('Gunakan tombol Download Template terlebih dahulu agar kolom sesuai format sistem. Kolom wajib: judul, penulis, dan tahun_terbit.')
                ->modalSubmitActionLabel('Proses Import')
                ->form([
                    Forms\Components\FileUpload::make('file')
                        ->label('Pilih File Excel / CSV')
                        ->disk('public')
                        ->directory('temp-imports')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                        ])
                        ->maxSize(5120)
                        ->required()
                        ->helperText('Format didukung: .xlsx, .xls, .csv (maksimal 5MB).'),

                    Forms\Components\Toggle::make('update_existing')
                        ->label('Perbarui jika data buku sudah ada')
                        ->helperText('Jika aktif, baris dengan ISBN yang sama atau Judul + Tahun Terbit yang sama akan memperbarui data lama.')
                        ->default(false),
                ])
                ->action(function (array $data): void {
                    $relativePath = $data['file'] ?? null;
                    if (! $relativePath || ! Storage::disk('public')->exists($relativePath)) {
                        Notification::make()
                            ->title('File Tidak Ditemukan')
                            ->body('File import gagal dibaca dari penyimpanan sementara.')
                            ->danger()
                            ->send();

                        return;
                    }

                    $fullPath = Storage::disk('public')->path($relativePath);
                    $import = new BooksImport((bool) ($data['update_existing'] ?? false));

                    try {
                        Excel::import($import, $fullPath);
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Gagal Mengimpor Data Buku')
                            ->body('Terjadi kesalahan saat membaca file: '.$e->getMessage())
                            ->danger()
                            ->send();

                        return;
                    } finally {
                        Storage::disk('public')->delete($relativePath);
                    }

                    $summaryParts = [];
                    if ($import->insertedCount > 0) {
                        $summaryParts[] = "{$import->insertedCount} buku baru ditambahkan";
                    }
                    if ($import->updatedCount > 0) {
                        $summaryParts[] = "{$import->updatedCount} buku diperbarui";
                    }
                    if ($import->skippedCount > 0) {
                        $summaryParts[] = "{$import->skippedCount} baris dilewati";
                    }

                    if (empty($summaryParts)) {
                        Notification::make()
                            ->title('Tidak Ada Data Diimpor')
                            ->body('Pastikan sheet pertama berisi baris data di bawah baris header template.')
                            ->warning()
                            ->send();

                        return;
                    }

                    $body = implode(', ', $summaryParts).'.';
                    if (! empty($import->errors)) {
                        $previewErrors = array_slice($import->errors, 0, 5);
                        $body .= "\nDetail dilewati:\n- ".implode("\n- ", $previewErrors);
                        if (count($import->errors) > 5) {
                            $body .= "\n...dan ".(count($import->errors) - 5).' baris lainnya.';
                        }
                    }

                    $notification = Notification::make()->body($body);
                    if ($import->insertedCount === 0 && $import->updatedCount === 0) {
                        $notification->title('Import Selesai Dengan Peringatan')->danger()->persistent();
                    } elseif ($import->skippedCount > 0) {
                        $notification->title('Import Selesai Sebagian')->warning()->persistent();
                    } else {
                        $notification->title('Import Data Buku Berhasil')->success();
                    }

                    $notification->send();
                }),

            ExportExcelAction::make(BooksExport::class, 'rekap-data-buku'),
            Actions\CreateAction::make(),
        ];
    }
}
