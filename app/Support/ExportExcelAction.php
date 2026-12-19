<?php

namespace App\Support;

use Filament\Actions\Action;
use Maatwebsite\Excel\Facades\Excel;

class ExportExcelAction
{
    /**
     * Membuat tombol aksi Download Excel pada halaman daftar Filament.
     *
     * @param  class-string  $exportClass
     */
    public static function make(string $exportClass, string $filePrefix, array $constructorArgs = []): Action
    {
        return Action::make('export_excel')
            ->label('Download Excel')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('success')
            ->action(fn () => Excel::download(
                new $exportClass(...$constructorArgs),
                $filePrefix . '-' . now()->format('Y-m-d') . '.xlsx'
            ));
    }
}
