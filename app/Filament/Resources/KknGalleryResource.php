<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KknGalleryResource\Pages;
use App\Models\KknGallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KknGalleryResource extends Resource
{
    protected static ?string $model = KknGallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'KKN';

    protected static ?int $navigationSort = 3;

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
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Kegiatan')
                            ->placeholder('Contoh: Penerjunan Mahasiswa KKN Tematik Desa Sukamaju')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        self::makeCategoryField(),

                        Forms\Components\TextInput::make('year')
                            ->label('Tahun')
                            ->numeric()
                            ->required()
                            ->default((int) date('Y'))
                            ->minValue(2000)
                            ->maxValue((int) date('Y') + 5)
                            ->helperText('Otomatis terisi tahun saat ini, tetap bisa diubah.'),

                        Forms\Components\FileUpload::make('images')
                            ->label('Gambar Kegiatan (Bisa pilih banyak sekaligus)')
                            ->image()
                            ->multiple()
                            ->maxFiles(10)
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('kkn-galleries')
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
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Kegiatan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        self::makeCategoryField(),

                        Forms\Components\TextInput::make('year')
                            ->label('Tahun')
                            ->numeric()
                            ->required()
                            ->default((int) date('Y'))
                            ->minValue(2000)
                            ->maxValue((int) date('Y') + 5),

                        Forms\Components\FileUpload::make('image_path')
                            ->label('Gambar Kegiatan')
                            ->image()
                            ->maxSize(5120)
                            ->disk('public')
                            ->directory('kkn-galleries')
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
        return Forms\Components\Select::make('category')
            ->label('Kategori')
            ->options(fn (Get $get): array => self::getCategoryOptions($get('category')))
            ->searchable()
            ->optionsLimit(100)
            ->required()
            ->createOptionForm([
                Forms\Components\TextInput::make('category')
                    ->label('Nama Kategori Baru')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Bakti Sosial'),
            ])
            ->createOptionModalHeading('Tambah Kategori Baru')
            ->createOptionUsing(fn (array $data): string => trim($data['category']))
            ->helperText('Pilih atau cari kategori, atau klik + untuk menulis kategori baru.');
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
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('success')
                    ->searchable(),
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(fn (): array => self::getCategoryOptions())
                    ->searchable(),
                Tables\Filters\SelectFilter::make('year')
                    ->label('Tahun')
                    ->options(fn (): array => KknGallery::query()
                        ->whereNotNull('year')
                        ->distinct()
                        ->orderByDesc('year')
                        ->pluck('year', 'year')
                        ->all()),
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

    public static function getCategoryOptions(?string $currentCategory = null): array
    {
        $defaultCategories = [
            'Penerjunan KKN',
            'Program Kerja',
            'Pengabdian Masyarakat',
            'Monitoring & Evaluasi',
            'Penarikan & Expo KKN',
            'Dokumentasi Lainnya',
        ];

        $existingCategories = KknGallery::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        $categories = collect($defaultCategories)
            ->merge($existingCategories)
            ->when(filled($currentCategory), fn ($collection) => $collection->push($currentCategory))
            ->map(fn (string $category): string => trim($category))
            ->filter()
            ->unique()
            ->values();

        return $categories->combine($categories)->all();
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
