<?php

namespace App\Support;

use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ImportExcelAction
{
    /**
     * Membuat tombol aksi Download Template Excel pada halaman daftar Filament.
     *
     * @param  class-string  $templateExportClass
     */
    public static function makeTemplate(string $templateExportClass, string $fileName): Action
    {
        return Action::make('download_template')
            ->label('Download Template')
            ->icon('heroicon-o-document-arrow-down')
            ->color('info')
            ->action(fn () => Excel::download(
                new $templateExportClass(),
                $fileName
            ));
    }

    /**
     * Membuat tombol aksi Import Excel standar dengan ringkasan hasil & pembersihan file sementara.
     *
     * @param  class-string  $importClass
     */
    public static function makeImport(
        string $importClass,
        string $modalHeading,
        string $modalDescription,
        string $itemLabel,
        string $updateExistingHelper,
        bool $defaultUpdateExisting = false,
    ): Action {
        return Action::make('import_excel')
            ->label('Import Excel')
            ->icon('heroicon-o-arrow-up-tray')
            ->color('warning')
            ->modalHeading($modalHeading)
            ->modalDescription($modalDescription)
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
                    ->label("Perbarui jika data {$itemLabel} sudah ada")
                    ->helperText($updateExistingHelper)
                    ->default($defaultUpdateExisting),
            ])
            ->action(function (array $data) use ($importClass, $itemLabel): void {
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
                $import = new $importClass((bool) ($data['update_existing'] ?? false));

                try {
                    Excel::import($import, $fullPath);
                } catch (\Throwable $e) {
                    Notification::make()
                        ->title("Gagal Mengimpor Data {$itemLabel}")
                        ->body('Terjadi kesalahan saat membaca file: '.$e->getMessage())
                        ->danger()
                        ->send();

                    return;
                } finally {
                    Storage::disk('public')->delete($relativePath);
                }

                $summaryParts = [];
                if ($import->insertedCount > 0) {
                    $summaryParts[] = "{$import->insertedCount} {$itemLabel} baru ditambahkan";
                }
                if ($import->updatedCount > 0) {
                    $summaryParts[] = "{$import->updatedCount} {$itemLabel} diperbarui";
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
                    $notification->title("Import Data {$itemLabel} Berhasil")->success();
                }

                $notification->send();
            });
    }
}
