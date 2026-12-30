<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommunityServiceGrantResource\Pages;
use App\Models\Grant;
use App\Support\GrantResourceSchema;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CommunityServiceGrantResource extends Resource
{
    protected static ?string $model = Grant::class;

    protected static ?string $navigationIcon = 'heroicon-o-hand-raised';

    protected static ?string $navigationGroup = 'Penelitian & Pengabdian';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Data Pengabdian';

    protected static ?string $modelLabel = 'Data Pengabdian';

    protected static ?string $pluralModelLabel = 'Data Pengabdian';

    protected static ?string $slug = 'community-service-grants';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('kategori_kegiatan', 'Pengabdian');
    }

    public static function form(Form $form): Form
    {
        return GrantResourceSchema::form($form, 'Pengabdian');
    }

    public static function table(Table $table): Table
    {
        return GrantResourceSchema::table($table, 'Pengabdian');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCommunityServiceGrants::route('/'),
            'create' => Pages\CreateCommunityServiceGrant::route('/create'),
            'edit' => Pages\EditCommunityServiceGrant::route('/{record}/edit'),
        ];
    }
}
