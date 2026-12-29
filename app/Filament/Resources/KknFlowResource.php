<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KknFlowResource\Pages;
use App\Models\KknFlow;
use App\Services\ImageOptimizerService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class KknFlowResource extends Resource
{
    protected static ?string $model = KknFlow::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'KKN';

    protected static ?string $navigationLabel = 'Alur & Skema KKN';

    protected static ?string $modelLabel = 'Alur KKN';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Utama')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Alur / Skema')
                            ->placeholder('Contoh: Alur Pendaftaran KKN 2026 Skema Internasional')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('year')
                            ->label('Tahun Kegiatan')
                            ->numeric()
                            ->default(date('Y'))
                            ->required(),

                        Forms\Components\TextInput::make('scheme_name')
                            ->label('Nama Skema')
                            ->placeholder('Contoh: KKN Reguler, KKN Internasional, KKN Rekognisi')
                            ->required(),

                        Forms\Components\Select::make('registration_status')
                            ->label('Status Pendaftaran')
                            ->options([
                                'Buka' => 'Sedang Dibuka',
                                'Tutup' => 'Sudah Ditutup',
                                'Belum Dibuka' => 'Belum Dibuka',
                            ])
                            ->default('Belum Dibuka')
                            ->required(),

                        Forms\Components\DatePicker::make('updated_date')
                            ->label('Tanggal Update')
                            ->default(now())
                            ->native(false),

                        Forms\Components\TextInput::make('registration_url')
                            ->label('Link Pendaftaran (Opsional)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://forms.gle/... atau https://simkkn.unisla.ac.id/...')
                            ->helperText('Kosongkan jika pendaftaran masih offline. Jika diisi saat status Sedang Dibuka, tombol Daftar Sekarang otomatis tampil di website.')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Detail Pelaksanaan')
                    ->schema([
                        Forms\Components\TextInput::make('duration')
                            ->label('Durasi')
                            ->placeholder('Contoh: 28 Hari'),

                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi')
                            ->placeholder('Contoh: Malaysia, Lamongan'),
                    ])->columns(2),

                Forms\Components\Section::make('Konten Detail (Rich Text)')
                    ->description('Gunakan editor di bawah untuk membuat list, menebalkan teks, dll.')
                    ->schema([
                        Forms\Components\RichEditor::make('description')
                            ->label('Deskripsi Singkat / Pembuka')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('schedule')
                            ->label('Jadwal Kegiatan')
                            ->helperText('Isi dengan jadwal pelaksanaan, seleksi, dll.')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('requirements')
                            ->label('Persyaratan Peserta')
                            ->helperText('Buat dalam bentuk list (poin-poin).')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('validation_process')
                            ->label('Proses Validasi')
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('important_notes')
                            ->label('Catatan Penting')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Media & Dokumen Pendukung')
                    ->schema([
                        Forms\Components\FileUpload::make('images')
                            ->label('Gambar Alur (Bisa lebih dari 1)')
                            ->image()
                            ->multiple()
                            ->maxFiles(5)
                            ->disk('public')
                            ->directory('kkn-flow-images')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('kkn-flow-images'))
                            ->reorderable()
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('documents')
                            ->label('Dokumen Pendukung (PDF)')
                            ->multiple()
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->directory('kkn-flow-documents')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('external_url')
                            ->label('Link GDrive Tambahan (Opsional)')
                            ->url()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Toggle::make('is_active')
                    ->label('Tampilkan di Website')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('year')
                    ->label('Tahun')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                Tables\Columns\TextColumn::make('scheme_name')
                    ->label('Skema')
                    ->searchable()
                    ->limit(30)
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Alur')
                    ->searchable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('registration_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Buka' => 'success',
                        'Tutup' => 'danger',
                        default => 'warning',
                    }),
                Tables\Columns\TextColumn::make('duration')
                    ->label('Durasi'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('year')
                    ->label('Filter Tahun')
                    ->options(
                        KknFlow::query()->pluck('year', 'year')->unique()->toArray()
                    ),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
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
            'index' => Pages\ListKknFlows::route('/'),
            'create' => Pages\CreateKknFlow::route('/create'),
            'edit' => Pages\EditKknFlow::route('/{record}/edit'),
        ];
    }
}
