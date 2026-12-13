<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResearchCenterResource\Pages;
use App\Filament\Resources\ResearchCenterResource\RelationManagers;
use App\Models\ResearchCenter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ResearchCenterResource extends Resource
{
    protected static ?string $model = ResearchCenter::class;
    protected static ?string $navigationIcon = 'heroicon-o-beaker';
    protected static ?string $navigationGroup = 'Profil Lembaga';
    protected static ?string $navigationLabel = 'Pusat Riset';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pusat Riset')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Pusat Riset')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, $state, Forms\Set $set) => 
                                $operation === 'create' ? $set('slug', Str::slug($state)) : null
                            ),
                        Forms\Components\TextInput::make('acronym')
                            ->label('Singkatan / Akronim')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ResearchCenter::class, 'slug', ignoreRecord: true)
                            ->disabled()
                            ->dehydrated(),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi / Fokus Bidang')
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('icon')
                            ->label('Ikon (Heroicon)')
                            ->options([
                                'heroicon-o-book-open' => 'Buku (Islam)',
                                'heroicon-o-globe-alt' => 'Bumi (Agro)',
                                'heroicon-o-cpu-chip' => 'Chip (Teknologi)',
                                'heroicon-o-scale' => 'Timbangan (Sosial/Hukum)',
                                'heroicon-o-heart' => 'Hati (Kesehatan)',
                                'heroicon-o-beaker' => 'Beaker (Umum)',
                            ])
                            ->default('heroicon-o-beaker'),
                        Forms\Components\TextInput::make('order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('acronym')
                    ->label('Akronim')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Pusat Riset')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('members_count')
                    ->label('Jumlah Anggota')
                    ->counts('members')
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Diubah')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('order', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\MembersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResearchCenters::route('/'),
            'create' => Pages\CreateResearchCenter::route('/create'),
            'edit' => Pages\EditResearchCenter::route('/{record}/edit'),
        ];
    }
}