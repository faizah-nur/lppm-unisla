<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Pengaturan Sistem';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Manajemen Pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdminLppm() ?? false;
    }

    public static function canViewAny(): bool
    {
        return static::canAccess();
    }

    public static function canCreate(): bool
    {
        return static::canAccess();
    }

    public static function canEdit(Model $record): bool
    {
        return static::canAccess();
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess() && (int) $record->getKey() !== (int) auth()->id();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Akun')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('role')
                            ->label('Role / Hak Akses')
                            ->options(User::roleOptions())
                            ->required()
                            ->default(User::ROLE_ADMIN_SILUAR)
                            ->live()
                            ->disabled(fn (?User $record): bool => $record !== null && (int) $record->id === (int) auth()->id())
                            ->dehydrated(true)
                            ->helperText('Admin LPPM memiliki akses penuh ke /admin dan read-only di /siluar-admin. Admin SILUAR hanya dapat mengelola /siluar-admin.'),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->required(fn (Forms\Get $get): bool => $get('role') !== User::ROLE_DOSEN)
                            ->helperText('Wajib untuk Admin LPPM & Admin SILUAR. Untuk dosen, email dapat diisi saat aktivasi OTP pertama.'),

                        Forms\Components\TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $operation, Forms\Get $get): bool => $operation === 'create' && $get('role') !== User::ROLE_DOSEN)
                            ->helperText(fn (string $operation): string => $operation === 'edit'
                                ? 'Kosongkan jika tidak ingin mengubah password.'
                                : 'Minimal 8 karakter. Untuk dosen, kosongkan jika akan aktivasi sendiri dengan default NIDN.'),
                    ])->columns(2),

                Forms\Components\Section::make('Data Dosen (Khusus Role Dosen)')
                    ->visible(fn (Forms\Get $get): bool => $get('role') === User::ROLE_DOSEN)
                    ->schema([
                        Forms\Components\TextInput::make('nidn')
                            ->label('NIDN')
                            ->maxLength(32)
                            ->unique(ignoreRecord: true)
                            ->required(fn (Forms\Get $get): bool => $get('role') === User::ROLE_DOSEN),

                        Forms\Components\TextInput::make('faculty')
                            ->label('Fakultas')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('study_program')
                            ->label('Program Studi')
                            ->maxLength(255),

                        Forms\Components\Toggle::make('identity_checked')
                            ->label('Identitas Terverifikasi')
                            ->default(false),

                        Forms\Components\Toggle::make('must_setup_account')
                            ->label('Wajib Aktivasi Ulang (First Login + OTP)')
                            ->helperText('Jika aktif, dosen harus memasukkan email baru/verifikasi OTP dan membuat password baru saat login berikutnya.')
                            ->default(false),
                    ])->columns(2),

                Forms\Components\Section::make('Status Akun')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Akun Aktif')
                            ->default(true)
                            ->disabled(fn (?User $record): bool => $record !== null && (int) $record->id === (int) auth()->id())
                            ->dehydrated(true)
                            ->helperText('Akun yang dinonaktifkan tidak dapat masuk ke panel mana pun.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->placeholder('Belum aktivasi')
                    ->copyable(),

                Tables\Columns\TextColumn::make('nidn')
                    ->label('NIDN')
                    ->searchable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => User::roleOptions()[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => User::roleColor($state))
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email_verified_at')
                    ->label('Email Terverifikasi')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Belum')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Role')
                    ->options(User::roleOptions()),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('reset_dosen_activation')
                    ->label('Reset Aktivasi')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (User $record): bool => $record->isDosen())
                    ->requiresConfirmation()
                    ->modalHeading('Reset Aktivasi Akun Dosen?')
                    ->modalDescription('Email terikat akan dikosongkan dan dosen wajib aktivasi ulang menggunakan default password NIDN + verifikasi OTP email baru.')
                    ->action(function (User $record): void {
                        $record->update([
                            'email' => null,
                            'email_verified_at' => null,
                            'password' => Hash::make((string) ($record->nidn ?: str()->random(16))),
                            'must_setup_account' => true,
                        ]);

                        Notification::make()
                            ->title('Aktivasi dosen berhasil direset')
                            ->body("Dosen {$record->name} dapat login kembali menggunakan NIDN {$record->nidn} sebagai password awal.")
                            ->success()
                            ->send();
                    }),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (User $record): bool => (int) $record->id !== (int) auth()->id()),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
