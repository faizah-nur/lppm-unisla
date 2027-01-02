<?php

namespace App\Filament\Siluar\Resources;

use App\Filament\Siluar\Resources\SiluarCategoryResource\Pages;
use App\Models\SiluarCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SiluarCategoryResource extends Resource
{
    protected static ?string $model = SiluarCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationGroup = 'Administrasi';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Kategori & Plafon';

    protected static ?string $modelLabel = 'Kategori';

    protected static ?string $pluralModelLabel = 'Kategori & Plafon';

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
                ->label('Nama Kategori')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(100),
            Forms\Components\TextInput::make('default_cap')
                ->label('Plafon Maksimum (Rp)')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->required()
                ->helperText('Isi 0 jika belum diatur / tidak ada batas plafon kategori.'),
            Forms\Components\TextInput::make('sort_order')
                ->label('Urutan')
                ->numeric()
                ->default(0),
            Forms\Components\Toggle::make('is_active')
                ->label('Aktif')
                ->default(true),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')->label('#')->alignCenter()->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Kategori')->searchable()->weight('semibold'),
                Tables\Columns\TextColumn::make('default_cap')
                    ->label('Plafon Maksimum')
                    ->formatStateUsing(fn ($state): string => (float) $state > 0 ? 'Rp '.number_format((float) $state, 0, ',', '.') : 'Belum diatur')
                    ->alignEnd(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->canManageSiluar() ?? false),
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageSiluarCategories::route('/'),
        ];
    }
}
