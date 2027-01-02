<?php

namespace App\Filament\Siluar\Resources;

use App\Filament\Siluar\Resources\SiluarPeriodResource\Pages;
use App\Models\SiluarPeriod;
use App\Services\SiluarWorkflowService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class SiluarPeriodResource extends Resource
{
    protected static ?string $model = SiluarPeriod::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Administrasi';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Periode & Anggaran';

    protected static ?string $modelLabel = 'Periode';

    protected static ?string $pluralModelLabel = 'Periode & Anggaran';

    public static function canViewAny(): bool
    {
        return auth()->user()?->canViewSiluar() ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->canManageSiluar() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->canManageSiluar() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nama Periode')
                ->required()
                ->disabled(fn (?SiluarPeriod $record): bool => (bool) ($record?->is_locked ?? false))
                ->dehydrated(true)
                ->maxLength(255)
                ->columnSpanFull(),
            Forms\Components\DatePicker::make('start_date')
                ->label('Awal Tanggal Terbit')
                ->required()
                ->disabled(fn (?SiluarPeriod $record): bool => $record !== null)
                ->dehydrated(true),
            Forms\Components\DatePicker::make('end_date')
                ->label('Akhir Tanggal Terbit')
                ->required()
                ->afterOrEqual('start_date')
                ->disabled(fn (?SiluarPeriod $record): bool => $record !== null)
                ->dehydrated(true),
            Forms\Components\TextInput::make('budget_limit')
                ->label('Pagu RKAT (Rp)')
                ->numeric()
                ->minValue(0)
                ->required()
                ->disabled(fn (?SiluarPeriod $record): bool => (bool) ($record?->is_locked ?? false))
                ->dehydrated(true),
            Forms\Components\TextInput::make('rkat_code')
                ->label('Nomor Referensi RKAT')
                ->required()
                ->maxLength(100)
                ->disabled(fn (?SiluarPeriod $record): bool => (bool) ($record?->is_locked ?? false))
                ->dehydrated(true),
            Forms\Components\TextInput::make('head_name')
                ->label('Ketua Lembaga')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('coordinator_name')
                ->label('Ketua Panitia')
                ->required()
                ->maxLength(255),
            Forms\Components\Textarea::make('narrative_note')
                ->label('Narasi Pengantar Dokumen (opsional)')
                ->rows(3)
                ->maxLength(900)
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        $rp = fn ($v): string => 'Rp '.number_format((float) $v, 0, ',', '.');

        return $table
            ->defaultSort('start_date', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Periode')
                    ->description(fn (SiluarPeriod $record): string => $record->rkat_code)
                    ->searchable()
                    ->weight('semibold'),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Rentang Terbit')
                    ->formatStateUsing(fn (SiluarPeriod $record): string => $record->start_date->format('d/m/Y').' – '.$record->end_date->format('d/m/Y')),
                Tables\Columns\TextColumn::make('budget_limit')
                    ->label('Pagu RKAT')
                    ->formatStateUsing($rp)
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('is_locked')
                    ->label('Status Seleksi')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Ditutup' : 'Terbuka')
                    ->color(fn (bool $state): string => $state ? 'gray' : 'success'),
                Tables\Columns\TextColumn::make('submissions_count')
                    ->label('Pengajuan')
                    ->counts('submissions')
                    ->alignCenter(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->canManageSiluar() ?? false),
                Tables\Actions\Action::make('lock_selection')
                    ->label('Tutup Seleksi')
                    ->icon('heroicon-o-lock-closed')
                    ->color('warning')
                    ->visible(fn (SiluarPeriod $record): bool => (auth()->user()?->canManageSiluar() ?? false) && ! $record->is_locked)
                    ->requiresConfirmation()
                    ->modalHeading('Tutup seleksi periode ini?')
                    ->modalDescription('Pengajuan yang sudah disetujui akan dikunci untuk pembuatan Surat Permohonan RKAT dan Proposal.')
                    ->action(function (SiluarPeriod $record): void {
                        try {
                            app(SiluarWorkflowService::class)->lockPeriod($record, auth()->user());
                            Notification::make()->title('Seleksi berhasil ditutup')->success()->send();
                        } catch (InvalidArgumentException $e) {
                            Notification::make()->title('Seleksi belum dapat ditutup')->body($e->getMessage())->danger()->send();
                        }
                    }),
                Tables\Actions\Action::make('reopen_selection')
                    ->label('Buka Kembali')
                    ->icon('heroicon-o-lock-open')
                    ->color('gray')
                    ->visible(fn (SiluarPeriod $record): bool => (auth()->user()?->canManageSiluar() ?? false) && $record->is_locked)
                    ->form([
                        Forms\Components\Textarea::make('reason')
                            ->label('Alasan Pembukaan Kembali')
                            ->required(),
                    ])
                    ->action(function (SiluarPeriod $record, array $data): void {
                        try {
                            app(SiluarWorkflowService::class)->reopenPeriod($record, auth()->user(), (string) $data['reason']);
                            Notification::make()->title('Seleksi dibuka kembali')->success()->send();
                        } catch (InvalidArgumentException $e) {
                            Notification::make()->title('Periode tidak dapat dibuka kembali')->body($e->getMessage())->danger()->send();
                        }
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSiluarPeriods::route('/'),
        ];
    }
}
