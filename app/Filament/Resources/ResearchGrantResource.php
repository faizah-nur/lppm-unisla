<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResearchGrantResource\Pages;
use App\Models\Grant;
use App\Support\GrantResourceSchema;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ResearchGrantResource extends Resource
{
    protected static ?string $model = Grant::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'Penelitian & Pengabdian';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Data Riset';

    protected static ?string $modelLabel = 'Data Riset';

    protected static ?string $pluralModelLabel = 'Data Riset';

    protected static ?string $slug = 'research-grants';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('kategori_kegiatan', 'Penelitian');
    }

    public static function form(Form $form): Form
    {
        return GrantResourceSchema::form($form, 'Penelitian');
    }

    public static function table(Table $table): Table
    {
        return GrantResourceSchema::table($table, 'Penelitian');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResearchGrants::route('/'),
            'create' => Pages\CreateResearchGrant::route('/create'),
            'edit' => Pages\EditResearchGrant::route('/{record}/edit'),
        ];
    }
}
