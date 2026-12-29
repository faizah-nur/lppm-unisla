<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SintaResearcherResource\Pages;
use App\Models\SintaResearcher;
use App\Services\ImageOptimizerService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SintaResearcherResource extends Resource
{
    protected static ?string $model = SintaResearcher::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Penelitian & Pengabdian';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Peneliti SINTA';

    protected static ?string $modelLabel = 'Peneliti SINTA';

    protected static ?string $pluralModelLabel = 'Data Peneliti SINTA';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Peneliti')
                    ->schema([
                        Forms\Components\TextInput::make('sinta_id')
                            ->label('SINTA ID')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->placeholder('Contoh: 6020108'),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Peneliti')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: NUR AZIZAH AFFANDY'),

                        Forms\Components\TextInput::make('study_program')
                            ->label('Program Studi')
                            ->maxLength(255)
                            ->placeholder('Contoh: S1 - Teknik Sipil'),

                        Forms\Components\TextInput::make('affiliation')
                            ->label('Afiliasi')
                            ->maxLength(255)
                            ->default('Universitas Islam Lamongan'),

                        Forms\Components\TextInput::make('profile_url')
                            ->label('URL Profil SINTA')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://sinta.kemdiktisaintek.go.id/authors/profile/...')
                            ->helperText('Opsional. Jika dikosongkan akan dibuat otomatis dari SINTA ID.')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('image_url')
                            ->label('Path / URL Foto Profil')
                            ->maxLength(255)
                            ->placeholder('researchers/6020108.jpg atau https://...')
                            ->helperText('Diisi otomatis oleh sinkronisasi atau unggahan foto di samping.'),

                        Forms\Components\FileUpload::make('uploaded_photo')
                            ->label('Unggah Foto Baru (Opsional)')
                            ->image()
                            ->avatar()
                            ->disk('public')
                            ->directory('researchers')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('researchers'))
                            ->maxSize(2048)
                            ->helperText('Format JPG/PNG/WebP, maks. 2MB. Akan menggantikan foto profil saat disimpan.'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Skor & Indeks')
                    ->schema([
                        Forms\Components\TextInput::make('sinta_score_3yr')
                            ->label('SINTA Score 3Yr')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Forms\Components\TextInput::make('sinta_score_overall')
                            ->label('SINTA Score Overall')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Forms\Components\TextInput::make('scopus_hindex')
                            ->label('Scopus H-Index')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Forms\Components\TextInput::make('gs_hindex')
                            ->label('GS H-Index')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Forms\Components\TextInput::make('sinta_hindex')
                            ->label('SINTA H-Index')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        Forms\Components\DateTimePicker::make('last_synced_at')
                            ->label('Terakhir Sinkron')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('Belum pernah disinkronkan'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        $defaultAvatar = 'data:image/svg+xml;utf8,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><rect width="80" height="80" fill="#d1fae5"/><circle cx="40" cy="30" r="14" fill="#059669"/><path d="M16 70c4-14 14-20 24-20s20 6 24 20" fill="#059669"/></svg>');

        return $table
            ->deferLoading()
            ->defaultPaginationPageOption(10)
            ->paginationPageOptions([10, 25, 50])
            ->headerActions([
                Tables\Actions\Action::make('sync_sinta')
                    ->label('Sinkronisasi Data SINTA')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->modalHeading('Sinkronisasi Data Peneliti SINTA')
                    ->modalWidth('lg')
                    ->closeModalByClickingAway(false)
                    ->modalContent(fn () => view('filament.modals.sinta-sync'))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
            ])
            ->columns([
                Tables\Columns\ImageColumn::make('image_url')
                    ->label('Foto')
                    ->disk('public')
                    ->checkFileExistence(false)
                    ->circular()
                    ->extraImgAttributes([
                        'loading' => 'lazy',
                        'decoding' => 'async',
                    ])
                    ->defaultImageUrl($defaultAvatar),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Peneliti')
                    ->description(fn ($record) => $record->study_program) // Menampilkan prodi di bawah nama
                    ->searchable()
                    ->limit(35)
                    ->tooltip(fn ($record) => $record->name)
                    ->sortable(),

                Tables\Columns\TextColumn::make('sinta_id')
                    ->label('SINTA ID')
                    ->searchable(),

                Tables\Columns\TextColumn::make('sinta_score_3yr')
                    ->label('SINTA Score 3Yr')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sinta_score_overall')
                    ->label('SINTA Score Overall')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('scopus_hindex')
                    ->label('Scopus H-Index')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('gs_hindex')
                    ->label('GS H-Index')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_synced_at')
                    ->label('Terakhir Sinkron')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('buka_sinta')
                    ->label('Profil')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => $record->profile_url ?: "https://sinta.kemdiktisaintek.go.id/authors/profile/{$record->sinta_id}")
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sinta_score_3yr', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canCreate(): bool
    {
        return true;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSintaResearchers::route('/'),
            'create' => Pages\CreateSintaResearcher::route('/create'),
            'edit' => Pages\EditSintaResearcher::route('/{record}/edit'),
        ];
    }
}
