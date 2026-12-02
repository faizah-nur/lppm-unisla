<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HkiResource\Pages;
use App\Models\Hki;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HkiResource extends Resource
{
    protected static ?string $model = Hki::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationGroup = 'Publikasi & KI';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Data HKI';

    protected static ?string $modelLabel = 'HKI';

    protected static ?string $pluralModelLabel = 'Data HKI';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Utama')
                    ->schema([
                        Forms\Components\Select::make('jenis_ki')
                            ->label('Jenis Kekayaan Intelektual')
                            ->options(fn (Get $get): array => self::getJenisKiOptions($get('jenis_ki')))
                            ->searchable()
                            ->optionsLimit(100)
                            ->required()
                            ->live() // Agar form bisa bereaksi saat dipilih
                            ->createOptionForm([
                                Forms\Components\TextInput::make('jenis_ki')
                                    ->label('Jenis Kekayaan Intelektual Baru')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Rahasia Dagang'),
                            ])
                            ->createOptionModalHeading('Tambah Jenis Kekayaan Intelektual')
                            ->createOptionUsing(fn (array $data): string => trim($data['jenis_ki']))
                            ->helperText('Pilih atau cari jenis KI, atau klik ikon + untuk menulis manual.'),

                        Forms\Components\Select::make('kategori')
                            ->label('Kategori')
                            ->options(fn (Get $get): array => self::getCategoryOptions($get('kategori')))
                            ->searchable()
                            ->optionsLimit(100)
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('kategori')
                                    ->label('Nama Kategori Baru')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Karya Sinematografi'),
                            ])
                            ->createOptionModalHeading('Tambah Kategori Baru')
                            ->createOptionUsing(fn (array $data): string => trim($data['kategori']))
                            ->helperText('Pilih atau cari kategori, atau klik ikon + untuk menulis kategori baru.'),

                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Karya / Invensi')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('tahun_permohonan')
                            ->label('Tahun Permohonan')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('nomor_permohonan')
                            ->label('Nomor Permohonan'),
                    ])->columns(2),

                Forms\Components\Section::make('Detail Paten (Abaikan jika Hak Cipta)')
                    ->schema([
                        Forms\Components\TextInput::make('nomor_publikasi')
                            ->label('Nomor Publikasi'),
                        Forms\Components\DatePicker::make('tanggal_publikasi')
                            ->label('Tanggal Publikasi'),
                        Forms\Components\DatePicker::make('tanggal_pengajuan')
                            ->label('Tanggal Pengajuan'),
                        Forms\Components\DatePicker::make('tanggal_penerimaan')
                            ->label('Tanggal Penerimaan'),
                    ])->columns(2),

                Forms\Components\Section::make('Pihak Terkait')
                    ->schema([
                        Forms\Components\Textarea::make('pemegang_paten')
                            ->label('Pemegang Paten / Hak Cipta')
                            ->rows(2)
                            ->placeholder('Contoh: Universitas Islam Lamongan; Dr. Budi Santoso, M.Kom.')
                            ->helperText('Jika lebih dari satu, pisahkan dengan titik koma (;).'),
                        Forms\Components\Textarea::make('inventor')
                            ->label('Inventor / Pencipta')
                            ->required()
                            ->rows(2)
                            ->placeholder('Contoh: Dr. Budi Santoso, M.Kom.; Siti Aminah, S.T., M.T.')
                            ->helperText('Jika lebih dari satu, pisahkan dengan titik koma (;).'),
                    ]),

                Forms\Components\Section::make('Status & Sertifikat')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'Dalam Proses' => 'Dalam Proses',
                                'Disetujui' => 'Disetujui',
                                'Tercatat' => 'Tercatat',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('nomor_sertifikat')
                            ->label('Nomor Sertifikat'),
                        Forms\Components\DatePicker::make('tanggal_sertifikat')
                            ->label('Tanggal Sertifikat'),
                    ])->columns(3),

                Forms\Components\Section::make('Abstrak / Deskripsi')
                    ->schema([
                        Forms\Components\RichEditor::make('abstrak')
                            ->label('Abstrak HKI')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Tautan Berkas & Referensi')
                    ->schema([
                        Forms\Components\TextInput::make('gdrive_url')
                            ->label('Link Google Drive (Opsional)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://drive.google.com/...')
                            ->helperText('Masukkan tautan berkas atau sertifikat HKI di Google Drive.'),

                        Forms\Components\Select::make('show_gdrive_public')
                            ->label('Visibilitas Link Google Drive')
                            ->options([
                                0 => 'Hanya di Admin',
                                1 => 'Tampilkan ke Halaman User',
                            ])
                            ->default(0)
                            ->formatStateUsing(fn ($state): int => $state ? 1 : 0)
                            ->selectablePlaceholder(false)
                            ->helperText('Atur apakah link Google Drive ditampilkan ke pengunjung website atau hanya bisa diakses admin di Filament.'),

                        Forms\Components\TextInput::make('pdki_url')
                            ->label('Link PDKI DJKI (Opsional)')
                            ->url()
                            ->maxLength(255)
                            ->placeholder('https://pdki-indonesia.dgip.go.id/detail/...')
                            ->helperText('Masukkan tautan halaman detail HKI di portal PDKI DJKI agar tombol "Lihat di PDKI DJKI" tampil di halaman detail.')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('jenis_ki')
                    ->label('Jenis KI')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('success')
                    ->searchable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(40),
                Tables\Columns\TextColumn::make('inventor')
                    ->label('Inventor')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('tahun_permohonan')
                    ->label('Tahun')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Disetujui' => 'success',
                        'Tercatat' => 'primary',
                        'Dalam Proses' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('gdrive_url')
                    ->label('Link GDrive')
                    ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Buka GDrive' : '-')
                    ->badge()
                    ->color(fn (?string $state): string => filled($state) ? 'success' : 'gray')
                    ->icon(fn (?string $state): ?string => filled($state) ? 'heroicon-o-arrow-top-right-on-square' : null)
                    ->url(fn (Hki $record): ?string => filled($record->gdrive_url) ? $record->gdrive_url : null, shouldOpenInNewTab: true)
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('show_gdrive_public')
                    ->label('Tampil Publik')
                    ->boolean()
                    ->tooltip(fn (Hki $record): string => $record->show_gdrive_public ? 'Tampil di halaman user' : 'Hanya di Filament'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_ki')
                    ->label('Filter Jenis KI')
                    ->options(fn (): array => self::getJenisKiOptions())
                    ->searchable(),
                Tables\Filters\SelectFilter::make('kategori')
                    ->label('Filter Kategori')
                    ->options(fn (): array => self::getCategoryOptions())
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status')
                    ->options([
                        'Disetujui' => 'Disetujui',
                        'Tercatat' => 'Tercatat',
                    ]),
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

    public static function getJenisKiOptions(?string $currentJenis = null): array
    {
        return self::mergeColumnOptions('jenis_ki', [
            'Hak Cipta',
            'Paten',
            'Paten Sederhana',
            'Desain Industri',
            'Merek',
            'Indikasi Geografis',
            'Desain Tata Letak Sirkuit Terpadu',
        ], $currentJenis);
    }

    public static function getCategoryOptions(?string $currentCategory = null): array
    {
        return self::mergeColumnOptions('kategori', [
            'Buku / Modul Ajar',
            'Program Komputer / Aplikasi',
            'Karya Tulis / Artikel',
            'Karya Rekaman Video',
            'Alat / Teknologi Tepat Guna',
            'Desain / Karya Seni',
            'Produk Pangan / UMKM',
            'Lainnya',
        ], $currentCategory);
    }

    protected static function mergeColumnOptions(string $column, array $defaults, ?string $current = null): array
    {
        $existingValues = Hki::query()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->orderBy($column)
            ->pluck($column)
            ->all();

        $options = collect($defaults)
            ->merge($existingValues)
            ->when(filled($current), fn ($collection) => $collection->push($current))
            ->map(fn (string $value): string => trim($value))
            ->filter()
            ->unique()
            ->values();

        return $options->combine($options)->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHkis::route('/'),
            'create' => Pages\CreateHki::route('/create'),
            'edit' => Pages\EditHki::route('/{record}/edit'),
        ];
    }
}
