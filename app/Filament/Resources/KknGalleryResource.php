<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KknGalleryResource\Pages;
use App\Models\KknGallery;
use App\Services\ImageOptimizerService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KknGalleryResource extends Resource
{
    protected static ?string $model = KknGallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'KKN';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Galeri KKN';

    protected static ?string $modelLabel = 'Galeri KKN';

    protected static ?string $pluralModelLabel = 'Galeri KKN';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Mode Create: Bisa input banyak kegiatan / gambar sekaligus
                Forms\Components\Repeater::make('items')
                    ->label('Daftar Foto & Kegiatan Galeri KKN')
                    ->schema([
                        self::makeCategoryField(),

                        Forms\Components\TextInput::make('title')
                            ->label('Nama Kegiatan')
                            ->placeholder('Contoh: Penerjunan Mahasiswa KKN Tematik Desa Sukamaju')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('images')
                            ->label('Gambar Kegiatan (Bisa pilih banyak sekaligus)')
                            ->image()
                            ->multiple()
                            ->maxFiles(10)
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('kkn-galleries')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('kkn-galleries'))
                            ->reorderable()
                            ->panelLayout('grid')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->required()
                            ->columnSpanFull()
                            ->helperText('Maksimal 10 gambar per blok kegiatan (JPG, PNG, WEBP, maks. 5MB/file).'),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Kegiatan')
                            ->placeholder('Tuliskan keterangan singkat kegiatan yang akan tampil saat gambar diklik...')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->defaultItems(1)
                    ->minItems(1)
                    ->addActionLabel('Tambah Blok Kegiatan Lain')
                    ->reorderable()
                    ->collapsible()
                    ->cloneable()
                    ->itemLabel(fn (array $state): ?string => filled($state['title'] ?? null) ? $state['title'] : 'Kegiatan Baru')
                    ->columnSpanFull()
                    ->visible(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (string $operation): bool => $operation === 'create'),

                // Mode Edit: Mengedit 1 item galeri terpilih
                Forms\Components\Section::make('Informasi Galeri Kegiatan')
                    ->schema([
                        self::makeCategoryField(),

                        Forms\Components\TextInput::make('title')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('image_path')
                            ->label('Gambar Kegiatan')
                            ->image()
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('kkn-galleries')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('kkn-galleries'))
                            ->imageEditor()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Kegiatan')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->visible(fn (string $operation): bool => $operation !== 'create')
                    ->dehydrated(fn (string $operation): bool => $operation !== 'create'),
            ]);
    }

    protected static function makeCategoryField(): Forms\Components\Select
    {
        return Forms\Components\Select::make('kkn_gallery_category_id')
            ->label('Kategori Galeri')
            ->relationship('galleryCategory', 'name', fn ($query) => $query->orderBy('order')->orderBy('id'))
            ->searchable()
            ->preload()
            ->required()
            ->columnSpanFull()
            ->createOptionForm([
                Forms\Components\TextInput::make('name')
                    ->label('Nama Kategori Baru')
                    ->placeholder('Contoh: KKN 2026')
                    ->required()
                    ->maxLength(255)
                    ->unique('kkn_gallery_categories', 'name'),
                Forms\Components\TextInput::make('order')
                    ->label('Urutan Tampil')
                    ->numeric()
                    ->integer()
                    ->minValue(0)
                    ->default(fn (): int => ((int) \App\Models\KknGalleryCategory::max('order')) + 1)
                    ->required()
                    ->helperText('Angka lebih kecil tampil lebih dulu.'),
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
                    ->required(),
            ])
            ->createOptionModalHeading('Tambah Kategori Galeri Baru')
            ->helperText('Pilih kategori galeri yang sudah dibuat, atau klik + untuk menambahkan kategori & cover baru.');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Gambar')
                    ->disk('public')
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Nama Kegiatan')
                    ->searchable()
                    ->weight('medium')
                    ->limit(45),
                Tables\Columns\TextColumn::make('galleryCategory.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('success')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('kkn_gallery_category_id')
                    ->label('Kategori')
                    ->relationship('galleryCategory', 'name')
                    ->searchable()
                    ->preload(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKknGalleries::route('/'),
            'create' => Pages\CreateKknGallery::route('/create'),
            'edit' => Pages\EditKknGallery::route('/{record}/edit'),
        ];
    }
}
