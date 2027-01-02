<?php

namespace App\Filament\Siluar\Resources;

use App\Filament\Siluar\Resources\SiluarDosenResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class SiluarDosenResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'dosen';

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Administrasi';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Akun Dosen';

    protected static ?string $modelLabel = 'Dosen';

    protected static ?string $pluralModelLabel = 'Akun Dosen';

    public static function canViewAny(): bool
    {
        return auth()->user()?->canViewSiluar() ?? false;
    }

    public static function canCreate(): bool
    {
        return false; // Dosen otomatis terdaftar via login NIDN SIAKAD atau dikelola Admin LPPM
    }

    public static function canEdit(Model $record): bool
    {
        return (auth()->user()?->canManageSiluar() ?? false) && $record->role === User::ROLE_DOSEN;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', User::ROLE_DOSEN)
            ->withCount('siluarSubmissions');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Nama Lengkap')->disabled(),
            Forms\Components\TextInput::make('nidn')->label('NIDN')->disabled(),
            Forms\Components\TextInput::make('email')->label('Email')->disabled(),
            Forms\Components\TextInput::make('study_program')->label('Program Studi')->disabled(),
            Forms\Components\Toggle::make('is_active')->label('Akun Aktif'),
            Forms\Components\Toggle::make('identity_checked')->label('Identitas Diperiksa'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Dosen')
                    ->description(fn (User $record): string => $record->nidn.' · '.($record->study_program ?: '-'))
                    ->searchable(['name', 'nidn', 'email']),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->placeholder('Belum aktivasi'),
                Tables\Columns\TextColumn::make('siluar_submissions_count')
                    ->label('Pengajuan')
                    ->alignCenter(),
                Tables\Columns\IconColumn::make('identity_checked')
                    ->label('Diperiksa')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Status Aktif'),
                Tables\Filters\TernaryFilter::make('identity_checked')->label('Identitas Diperiksa'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Kelola')
                    ->visible(fn (): bool => auth()->user()?->canManageSiluar() ?? false),
                Tables\Actions\Action::make('reset_activation')
                    ->label('Reset Aktivasi')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (): bool => auth()->user()?->canManageSiluar() ?? false)
                    ->requiresConfirmation()
                    ->modalDescription('Email terikat akan dikosongkan dan dosen wajib aktivasi ulang menggunakan default password NIDN + verifikasi OTP email baru.')
                    ->action(function (User $record): void {
                        $record->update([
                            'email' => null,
                            'email_verified_at' => null,
                            'password' => Hash::make((string) ($record->nidn ?: str()->random(16))),
                            'must_setup_account' => true,
                        ]);

                        Notification::make()->title('Aktivasi dosen direset')->success()->send();
                    }),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSiluarDosens::route('/'),
        ];
    }
}
