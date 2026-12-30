<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ResearchGrantResource;
use App\Imports\GrantsPenelitianImport;
use App\Support\GrantResourceSchema;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ImportResearch extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-up';

    protected static ?string $navigationLabel = 'Import Riset';

    protected static ?string $navigationGroup = 'Penelitian & Pengabdian';

    protected static ?int $navigationSort = 5;

    protected static ?string $title = 'Upload Data Riset (Excel)';

    protected static string $view = 'filament.pages.import-research';

    public ?array $data = [];

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_research_data')
                ->label('Lihat Data Riset')
                ->icon('heroicon-o-table-cells')
                ->color('gray')
                ->url(ResearchGrantResource::getUrl('index')),
            GrantResourceSchema::makeExportAction('Penelitian'),
        ];
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('file_research')
                    ->label('File Excel Data Riset')
                    ->disk('public')
                    ->directory('temp-imports')
                    ->acceptedFileTypes([
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/csv',
                    ])
                    ->maxSize(5120)
                    ->required()
                    ->helperText('Format didukung: .xlsx, .xls, .csv (maksimal 5MB).'),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $data = $this->form->getState();
        $relativePath = $data['file_research'] ?? null;

        if (! $relativePath || ! Storage::disk('public')->exists($relativePath)) {
            Notification::make()
                ->title('File Tidak Ditemukan')
                ->body('File import gagal dibaca dari penyimpanan sementara.')
                ->danger()
                ->send();

            return;
        }

        $filePath = Storage::disk('public')->path($relativePath);
        $import = new GrantsPenelitianImport;

        try {
            Excel::import($import, $filePath);

            if ($import->importedCount === 0) {
                Notification::make()
                    ->title('Tidak Ada Data Diimpor')
                    ->body('Pastikan sheet pertama berisi baris data sesuai header template (kolom judul atau nama_ketua harus terisi).')
                    ->warning()
                    ->send();
            } else {
                Notification::make()
                    ->title('Import Riset Berhasil!')
                    ->body($import->summaryText())
                    ->success()
                    ->persistent()
                    ->send();
            }
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal Import')
                ->body('Terjadi kesalahan: '.$e->getMessage())
                ->danger()
                ->persistent()
                ->send();
        } finally {
            Storage::disk('public')->delete($relativePath);
        }

        $this->form->fill();
    }
}
