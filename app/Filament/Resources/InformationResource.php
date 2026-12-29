<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InformationResource\Pages;
use App\Models\Information;
use App\Services\ImageOptimizerService;
use App\Support\CategoryOptionManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class InformationResource extends Resource
{
    protected static ?string $model = Information::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'Kegiatan & Agenda';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Informasi & Agenda';

    protected static ?string $modelLabel = 'Informasi Kegiatan';

    protected static ?string $pluralModelLabel = 'Informasi & Kegiatan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kegiatan')
                    ->description('Lengkapi data kegiatan, unggah maksimal 3 foto dokumentasi dan/atau tautan video YouTube.')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Kegiatan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        CategoryOptionManager::makeSelect('information.category', 'category')
                            ->placeholder('Pilih Kategori (Opsional)'),

                        Forms\Components\DatePicker::make('published_at')
                            ->label('Tanggal Publikasi')
                            ->required()
                            ->native(false)
                            ->default(now()),

                        // Input Tautan YouTube (bisa diisi sekaligus bersama gambar)
                        Forms\Components\TextInput::make('youtube_url')
                            ->label('URL Video YouTube (Opsional)')
                            ->url()
                            ->placeholder('https://www.youtube.com/watch?v=...')
                            ->helperText('Masukkan tautan video YouTube jika ada liputan video.'),

                        Forms\Components\TextInput::make('source_url')
                            ->label('Link Sumber Informasi (Opsional)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://...')
                            ->helperText('Masukkan tautan website sumber asli jika berita/informasi diambil dari web lain.'),

                        // Input Gambar Dokumentasi (Maksimal 3 Foto)
                        Forms\Components\FileUpload::make('images')
                            ->label('Foto Dokumentasi (Maksimal 3 Gambar)')
                            ->image()
                            ->disk('public')
                            ->directory('informations')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('informations'))
                            ->multiple()
                            ->maxFiles(3)
                            ->maxSize(5120)
                            ->reorderable()
                            ->imageEditor()
                            ->columnSpanFull()
                            ->helperText('Unggah 1 sampai 3 foto dokumentasi kegiatan (JPG/PNG/WebP, maks. 5MB per file). Gambar pertama akan menjadi cover utama.'),

                        Forms\Components\RichEditor::make('content')
                            ->label('Isi / Uraian Kegiatan')
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Cover')
                    ->getStateUsing(fn ($record) => $record->first_image)
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Kegiatan')
                    ->searchable()
                    ->limit(45),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('success')
                    ->searchable(Schema::hasColumn('informations', 'category'))
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('images_count')
                    ->label('Foto')
                    ->getStateUsing(fn ($record) => count($record->all_images))
                    ->badge()
                    ->color('success'),

                Tables\Columns\IconColumn::make('youtube_url')
                    ->label('Video YT')
                    ->boolean()
                    ->getStateUsing(fn ($record) => filled($record->youtube_url)),

                Tables\Columns\IconColumn::make('source_url')
                    ->label('Sumber Web')
                    ->boolean()
                    ->getStateUsing(fn ($record): bool => filled($record->source_url)),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Tanggal Terbit')
                    ->date('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(fn (): array => self::getCategoryOptions())
                    ->searchable()
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if (blank($value) || ! Schema::hasColumn('informations', 'category')) {
                            return $query;
                        }

                        return $query->where('category', $value);
                    }),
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
        return CategoryOptionManager::getOptions('information.category', $currentCategory);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInformation::route('/'),
            'create' => Pages\CreateInformation::route('/create'),
            'edit' => Pages\EditInformation::route('/{record}/edit'),
        ];
    }
}
