<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KknGalleryCategoryResource\Pages;
use App\Models\KknGalleryCategory;
use App\Services\ImageOptimizerService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KknGalleryCategoryResource extends Resource
{
    protected static ?string $model = KknGalleryCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'KKN';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Kategori Galeri KKN';

    protected static ?string $modelLabel = 'Kategori Galeri KKN';

    protected static ?string $pluralModelLabel = 'Kategori Galeri KKN';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kategori Galeri KKN')
                    ->description('Isi nama kategori (misalnya: KKN 2026) dan unggah gambar cover yang akan tampil pada card utama Galeri KKN.')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kategori')
                            ->placeholder('Contoh: KKN 2026')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Cover Kategori')
                            ->image()
                            ->disk('public')
                            ->directory('kkn-gallery-categories')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('kkn-gallery-categories'))
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth('800')
                            ->imageResizeTargetHeight('800')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                null,
                                '16:9',
                                '1:1',
                            ])
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120)
                            ->required()
                            ->helperText('Cover/logo akan ditampilkan utuh tanpa terpotong. Disarankan format PNG transparan (maks. 5MB).'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Cover')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->weight('medium')
                    ->sortable(),

                Tables\Columns\TextColumn::make('galleries_count')
                    ->label('Total Foto')
                    ->counts('galleries')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name', 'desc')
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
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKknGalleryCategories::route('/'),
            'create' => Pages\CreateKknGalleryCategory::route('/create'),
            'edit' => Pages\EditKknGalleryCategory::route('/{record}/edit'),
        ];
    }
}
