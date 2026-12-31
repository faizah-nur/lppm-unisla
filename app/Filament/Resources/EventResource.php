<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Services\ImageOptimizerService;
use App\Support\EventFormSchema;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Kegiatan & Agenda';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Manajemen Event';

    protected static ?string $modelLabel = 'Event';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Event')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Event')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi Event')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('poster_path')
                            ->label('Gambar / Brosur Event')
                            ->image()
                            ->disk('public')
                            ->directory('event-posters')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('event-posters'))
                            ->helperText('Gambar disimpan utuh sesuai ukuran aslinya (tidak dicrop) dan otomatis dikompres.')
                            ->required(),

                        Forms\Components\TextInput::make('location')
                            ->label('Lokasi (Opsional)')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Waktu & Pelaksanaan')
                    ->schema([
                        Forms\Components\DateTimePicker::make('registration_start')
                            ->label('Mulai Pendaftaran')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->seconds(false)
                            ->closeOnDateSelection(false)
                            ->validationAttribute('Mulai Pendaftaran')
                            ->required(),

                        Forms\Components\DateTimePicker::make('registration_end')
                            ->label('Selesai Pendaftaran')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->seconds(false)
                            ->closeOnDateSelection(false)
                            ->validationAttribute('Selesai Pendaftaran')
                            ->required()
                            ->after('registration_start'),

                        Forms\Components\DateTimePicker::make('event_date')
                            ->label('Tanggal Pelaksanaan Event')
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->seconds(false)
                            ->closeOnDateSelection(false)
                            ->validationAttribute('Tanggal Pelaksanaan Event')
                            ->required()
                            ->after('registration_end'),
                    ])->columns(3),

                Forms\Components\Section::make('Pengaturan Sertifikat & Live Preview')
                    ->description('Atur font dan geser teks secara langsung pada gambar di bawah untuk menentukan posisinya.')
                    ->schema([
                        // 1. Input Upload Gambar
                        Forms\Components\FileUpload::make('certificate_template_path')
                            ->label('Template Sertifikat (PNG/JPG)')
                            ->image()
                            ->disk('public')
                            ->directory('certificate-templates')
                            ->saveUploadedFileUsing(ImageOptimizerService::filamentSaver('certificate-templates'))
                            ->helperText('Disarankan menggunakan gambar landscape resolusi tinggi.')
                            ->live() // Agar preview langsung update saat gambar diunggah
                            ->columnSpanFull(),

                        // 2. Pengaturan Font
                        Forms\Components\Grid::make(4)
                            ->schema([
                                Forms\Components\Select::make('cert_font_family')
                                    ->label('Jenis Font')
                                    ->options([
                                        'Arial' => 'Arial (Sans)',
                                        'Times New Roman' => 'Times New Roman (Serif)',
                                        'Courier New' => 'Courier (Monospace)',
                                        'Verdana' => 'Verdana',
                                    ])
                                    ->default('Arial')
                                    ->live()
                                    ->required(),

                                Forms\Components\TextInput::make('cert_font_size')
                                    ->label('Ukuran Font (Pixel)')
                                    ->numeric()
                                    ->minValue(8)
                                    ->maxValue(200)
                                    ->default(40)
                                    ->live(debounce: 300)
                                    ->required(),

                                Forms\Components\ColorPicker::make('cert_font_color')
                                    ->label('Warna Teks')
                                    ->default('#000000')
                                    ->live()
                                    ->required(),

                                Forms\Components\Toggle::make('cert_font_bold')
                                    ->label('Tebalkan (Bold)')
                                    ->default(false)
                                    ->live(),
                            ]),

                        // 3. Live Preview (Memanggil file blade kustom)
                        Forms\Components\View::make('filament.forms.certificate-preview')
                            ->viewData(function (Forms\Get $get): array {
                                $fontSize = $get('cert_font_size');

                                return [
                                    'template' => $get('certificate_template_path'),
                                    'x_pos' => filled($get('cert_x_position')) ? (int) $get('cert_x_position') : 500,
                                    'y_pos' => filled($get('cert_y_position')) ? (int) $get('cert_y_position') : 400,
                                    'font_size' => is_numeric($fontSize) ? max(8, (int) $fontSize) : 40,
                                    'font_color' => filled($get('cert_font_color')) ? $get('cert_font_color') : '#000000',
                                    'font_family' => filled($get('cert_font_family')) ? $get('cert_font_family') : 'Arial',
                                    'font_bold' => (bool) ($get('cert_font_bold') ?? false),
                                ];
                            })
                            ->columnSpanFull(),

                        // 4. Hidden Fields untuk menyimpan koordinat hasil geser
                        Forms\Components\Hidden::make('cert_x_position')
                            ->default(500)
                            ->dehydrateStateUsing(fn ($state): int => filled($state) ? (int) $state : 500),
                        Forms\Components\Hidden::make('cert_y_position')
                            ->default(400)
                            ->dehydrateStateUsing(fn ($state): int => filled($state) ? (int) $state : 400),
                    ]),

                self::registrationFormBuilderSection(),
            ]);
    }

    protected static function registrationFormBuilderSection(): Forms\Components\Section
    {
        $defaults = EventFormSchema::defaultFormSettings();

        $standardFieldDefinitions = [
            'nip_nidn' => [
                'title' => '1. NIDN / NIP / Nomor Identitas',
                'locked' => false,
                'note' => 'Digunakan juga sebagai kata kunci pemeriksaan dosen SIAKAD bila diaktifkan.',
            ],
            'full_name' => [
                'title' => '2. Nama Lengkap',
                'locked' => true,
                'note' => 'Selalu aktif & wajib karena digunakan untuk data pendaftar dan pencetakan e-sertifikat.',
            ],
            'faculty' => [
                'title' => '3. Fakultas / Unit',
                'locked' => false,
                'note' => 'Terisi otomatis jika data tersedia dari SIAKAD, atau diisi manual oleh peserta.',
            ],
            'study_program' => [
                'title' => '4. Program Studi',
                'locked' => false,
                'note' => 'Terisi otomatis jika data tersedia, atau diisi manual oleh peserta.',
            ],
            'email' => [
                'title' => '5. Email Aktif',
                'locked' => true,
                'note' => 'Selalu aktif & wajib untuk konfirmasi pendaftaran dan pengiriman e-sertifikat.',
            ],
            'whatsapp' => [
                'title' => '6. Nomor WhatsApp',
                'locked' => false,
                'note' => 'Kontak cepat panitia ke peserta.',
            ],
        ];

        $standardFieldComponents = [];
        foreach ($standardFieldDefinitions as $fieldKey => $meta) {
            $fieldDefaults = $defaults['standard_fields'][$fieldKey];
            $isLocked = $meta['locked'];

            $standardFieldComponents[] = Forms\Components\Fieldset::make($meta['title'])
                ->schema([
                    Forms\Components\Toggle::make("form_settings.standard_fields.{$fieldKey}.enabled")
                        ->label('Tampilkan Input Ini')
                        ->default($fieldDefaults['enabled'])
                        ->formatStateUsing(fn ($state) => $isLocked ? true : ($state === null ? $fieldDefaults['enabled'] : (bool) $state))
                        ->disabled($isLocked)
                        ->dehydrated()
                        ->live(),

                    Forms\Components\Toggle::make("form_settings.standard_fields.{$fieldKey}.required")
                        ->label('Wajib Diisi')
                        ->default($fieldDefaults['required'])
                        ->formatStateUsing(fn ($state) => $isLocked ? true : ($state === null ? $fieldDefaults['required'] : (bool) $state))
                        ->disabled($isLocked)
                        ->dehydrated()
                        ->visible(fn (Forms\Get $get) => $isLocked || (bool) ($get("form_settings.standard_fields.{$fieldKey}.enabled") ?? $fieldDefaults['enabled'])),

                    Forms\Components\TextInput::make("form_settings.standard_fields.{$fieldKey}.label")
                        ->label('Label Tampil')
                        ->default($fieldDefaults['label'])
                        ->formatStateUsing(fn ($state) => $state ?? $fieldDefaults['label'])
                        ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : $fieldDefaults['label']),

                    Forms\Components\TextInput::make("form_settings.standard_fields.{$fieldKey}.placeholder")
                        ->label('Placeholder')
                        ->default($fieldDefaults['placeholder'])
                        ->formatStateUsing(fn ($state) => $state ?? $fieldDefaults['placeholder']),

                    Forms\Components\TextInput::make("form_settings.standard_fields.{$fieldKey}.helper_text")
                        ->label('Teks Bantuan (Opsional)')
                        ->helperText($meta['note'])
                        ->default($fieldDefaults['helper_text'])
                        ->formatStateUsing(fn ($state) => $state ?? $fieldDefaults['helper_text'])
                        ->columnSpanFull(),
                ])
                ->columns(2);
        }

        return Forms\Components\Section::make('Konfigurasi Formulir Pendaftaran Peserta')
            ->description('Opsional — secara default event menggunakan formulir sederhana (tanpa wajib validasi SIAKAD & tanpa bagian tambahan). Buka bagian ini hanya jika ingin kustomisasi atau memuat template.')
            ->collapsible()
            ->collapsed()
            ->headerActions([
                Forms\Components\Actions\Action::make('apply_bima_preset')
                    ->label('Muat Template Klinik Proposal BIMA')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Terapkan Template Klinik Proposal BIMA?')
                    ->modalDescription('Pengaturan formulir dan bagian input tambahan saat ini akan diisi dengan struktur form pendaftaran & unggah proposal BIMA.')
                    ->action(function (Forms\Set $set) {
                        $preset = EventFormSchema::presetBimaClinic();
                        $set('form_settings', $preset['form_settings']);
                        $set('form_sections', $preset['form_sections']);

                        Notification::make()
                            ->title('Template Klinik Proposal BIMA Dimuat')
                            ->body('Silakan sesuaikan kembali bagian atau field sesuai kebutuhan event ini, lalu simpan perubahan.')
                            ->success()
                            ->send();
                    }),
                Forms\Components\Actions\Action::make('reset_simple_form')
                    ->label('Reset ke Form Sederhana')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->modalHeading('Reset ke Formulir Sederhana?')
                    ->modalDescription('Semua bagian kustom akan dikosongkan dan formulir dikembalikan ke pengaturan sederhana (tanpa wajib validasi SIAKAD).')
                    ->action(function (Forms\Set $set) {
                        $set('form_settings', EventFormSchema::defaultFormSettings());
                        $set('form_sections', []);

                        Notification::make()
                            ->title('Direset ke Formulir Sederhana')
                            ->body('Bagian kustom telah dikosongkan. Silakan simpan perubahan.')
                            ->success()
                            ->send();
                    }),
            ])
            ->schema([
                Forms\Components\Tabs::make('FormConfigTabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Tampilan & Aturan Utama')
                            ->icon('heroicon-o-adjustments-horizontal')
                            ->schema([
                                Forms\Components\TextInput::make('form_settings.form_title')
                                    ->label('Judul Formulir')
                                    ->default($defaults['form_title'])
                                    ->formatStateUsing(fn ($state) => $state ?? $defaults['form_title'])
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : $defaults['form_title']),

                                Forms\Components\TextInput::make('form_settings.submit_button_text')
                                    ->label('Teks Tombol Kirim')
                                    ->default($defaults['submit_button_text'])
                                    ->formatStateUsing(fn ($state) => $state ?? $defaults['submit_button_text'])
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : $defaults['submit_button_text']),

                                Forms\Components\Textarea::make('form_settings.form_subtitle')
                                    ->label('Subjudul / Deskripsi Singkat Formulir')
                                    ->rows(2)
                                    ->default($defaults['form_subtitle'])
                                    ->formatStateUsing(fn ($state) => $state ?? $defaults['form_subtitle'])
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('form_settings.form_notice')
                                    ->label('Kotak Informasi / Catatan Penting (Opsional)')
                                    ->rows(3)
                                    ->placeholder('Contoh: Formulir ini untuk dosen UNISLA yang tercantum dalam MASTER_DOSEN. Satu dosen hanya dapat mendaftar satu kali...')
                                    ->default($defaults['form_notice'])
                                    ->formatStateUsing(fn ($state) => $state ?? $defaults['form_notice'])
                                    ->columnSpanFull(),

                                Forms\Components\Toggle::make('form_settings.enable_lecturer_lookup')
                                    ->label('Aktifkan Tombol "Periksa Dosen" (Database SIAKAD)')
                                    ->helperText('Jika aktif, peserta dapat memeriksa NIDN untuk mengisi identitas dosen otomatis.')
                                    ->default($defaults['enable_lecturer_lookup'])
                                    ->formatStateUsing(fn ($state) => $state === null ? $defaults['enable_lecturer_lookup'] : (bool) $state)
                                    ->live(),

                                Forms\Components\Toggle::make('form_settings.strict_lecturer_lookup')
                                    ->label('Wajib Terdaftar di SIAKAD Saat Mengirim')
                                    ->helperText('Nonaktifkan jika peserta boleh melanjutkan pengisian manual meski NIDN belum ditemukan.')
                                    ->default($defaults['strict_lecturer_lookup'])
                                    ->formatStateUsing(fn ($state) => $state === null ? $defaults['strict_lecturer_lookup'] : (bool) $state)
                                    ->visible(fn (Forms\Get $get) => (bool) ($get('form_settings.enable_lecturer_lookup') ?? $defaults['enable_lecturer_lookup'])),

                                Forms\Components\Toggle::make('form_settings.limit_one_registration')
                                    ->label('Batasi 1x Pendaftaran per Email / NIDN')
                                    ->helperText('Mencegah peserta yang sama mendaftar lebih dari satu kali pada event ini.')
                                    ->default($defaults['limit_one_registration'])
                                    ->formatStateUsing(fn ($state) => $state === null ? $defaults['limit_one_registration'] : (bool) $state),

                                Forms\Components\Toggle::make('form_settings.require_consent')
                                    ->label('Tampilkan Kotak Persetujuan Wajib')
                                    ->default($defaults['require_consent'])
                                    ->formatStateUsing(fn ($state) => $state === null ? $defaults['require_consent'] : (bool) $state)
                                    ->live(),

                                Forms\Components\Textarea::make('form_settings.consent_text')
                                    ->label('Teks Pernyataan Persetujuan')
                                    ->rows(2)
                                    ->default($defaults['consent_text'])
                                    ->formatStateUsing(fn ($state) => $state ?? $defaults['consent_text'])
                                    ->visible(fn (Forms\Get $get) => (bool) ($get('form_settings.require_consent') ?? $defaults['require_consent']))
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        Forms\Components\Tabs\Tab::make('Bagian 1: Identitas Peserta')
                            ->icon('heroicon-o-identification')
                            ->schema([
                                Forms\Components\TextInput::make('form_settings.standard_section_title')
                                    ->label('Judul Bagian 1')
                                    ->default($defaults['standard_section_title'])
                                    ->formatStateUsing(fn ($state) => $state ?? $defaults['standard_section_title'])
                                    ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : $defaults['standard_section_title']),
                                ...$standardFieldComponents,
                            ]),

                        Forms\Components\Tabs\Tab::make('Bagian & Input Kustom (Dinamis)')
                            ->icon('heroicon-o-squares-plus')
                            ->schema([
                                Forms\Components\Repeater::make('form_sections')
                                    ->label('Daftar Bagian Tambahan Formulir (Bagian 2, 3, dst.)')
                                    ->helperText('Tambahkan bagian khusus per event (misal: Informasi Proposal Hibah BIMA, Konfirmasi Kehadiran, Upload Berkas, dll).')
                                    ->collapsible()
                                    ->cloneable()
                                    ->reorderableWithButtons()
                                    ->addActionLabel('Tambah Bagian Formulir')
                                    ->itemLabel(fn (array $state): ?string => filled($state['section_title'] ?? null) ? $state['section_title'] : 'Bagian Baru')
                                    ->schema([
                                        Forms\Components\TextInput::make('section_title')
                                            ->label('Judul Bagian')
                                            ->placeholder('Contoh: Informasi proposal hibah BIMA')
                                            ->required(),

                                        Forms\Components\TextInput::make('section_description')
                                            ->label('Keterangan Bagian (Opsional)')
                                            ->placeholder('Penjelasan singkat untuk bagian ini'),

                                        Forms\Components\Repeater::make('fields')
                                            ->label('Daftar Input Pada Bagian Ini')
                                            ->collapsible()
                                            ->cloneable()
                                            ->reorderableWithButtons()
                                            ->addActionLabel('Tambah Input')
                                            ->itemLabel(fn (array $state): ?string => filled($state['label'] ?? null)
                                                ? $state['label'].' ('.(EventFormSchema::fieldTypes()[$state['type'] ?? 'text'] ?? 'Teks').')'
                                                : 'Input Baru')
                                            ->schema([
                                                Forms\Components\TextInput::make('label')
                                                    ->label('Label Input')
                                                    ->placeholder('Contoh: Judul proposal penelitian')
                                                    ->required()
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (?string $state, Forms\Set $set, Forms\Get $get) {
                                                        if (blank($get('key')) && filled($state)) {
                                                            $set('key', Str::slug($state, '_'));
                                                        }
                                                    }),

                                                Forms\Components\TextInput::make('key')
                                                    ->label('Kode Field Unik')
                                                    ->placeholder('Otomatis dari label')
                                                    ->helperText('Digunakan untuk penyimpanan data & export. Hindari mengubah jika sudah ada pendaftar.')
                                                    ->alphaDash(),

                                                Forms\Components\Select::make('type')
                                                    ->label('Tipe Input')
                                                    ->options(EventFormSchema::fieldTypes())
                                                    ->default('text')
                                                    ->required()
                                                    ->live(),

                                                Forms\Components\Select::make('width')
                                                    ->label('Lebar Kolom')
                                                    ->options([
                                                        'full' => 'Lebar Penuh (1 Kolom)',
                                                        'half' => 'Setengah Lebar (2 Kolom Sejajar)',
                                                    ])
                                                    ->default('full')
                                                    ->required(),

                                                Forms\Components\Toggle::make('required')
                                                    ->label('Wajib Diisi')
                                                    ->default(false),

                                                Forms\Components\TextInput::make('placeholder')
                                                    ->label('Placeholder')
                                                    ->hidden(fn (Forms\Get $get) => in_array($get('type'), ['file', 'checkbox'], true)),

                                                Forms\Components\TextInput::make('helper_text')
                                                    ->label('Keterangan Bantuan')
                                                    ->columnSpanFull(),

                                                Forms\Components\Textarea::make('options_text')
                                                    ->label('Daftar Pilihan (1 baris = 1 pilihan)')
                                                    ->rows(4)
                                                    ->placeholder("Ketua Pengusul\nAnggota Peneliti")
                                                    ->visible(fn (Forms\Get $get) => in_array($get('type'), ['select', 'radio'], true))
                                                    ->required(fn (Forms\Get $get) => in_array($get('type'), ['select', 'radio'], true))
                                                    ->columnSpanFull(),

                                                Forms\Components\TextInput::make('dropzone_title')
                                                    ->label('Judul Kotak Unggah Berkas')
                                                    ->default('Lampirkan dokumen')
                                                    ->visible(fn (Forms\Get $get) => $get('type') === 'file'),

                                                Forms\Components\TextInput::make('max_size_mb')
                                                    ->label('Ukuran Maksimal (MB)')
                                                    ->numeric()
                                                    ->minValue(1)
                                                    ->maxValue(50)
                                                    ->default(15)
                                                    ->suffix('MB')
                                                    ->visible(fn (Forms\Get $get) => $get('type') === 'file')
                                                    ->required(fn (Forms\Get $get) => $get('type') === 'file'),

                                                Forms\Components\CheckboxList::make('allowed_extensions')
                                                    ->label('Format Berkas yang Diizinkan')
                                                    ->options(EventFormSchema::extensionOptions())
                                                    ->default(['pdf', 'docx'])
                                                    ->columns(4)
                                                    ->visible(fn (Forms\Get $get) => $get('type') === 'file')
                                                    ->required(fn (Forms\Get $get) => $get('type') === 'file')
                                                    ->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('poster_path')
                    ->label('Brosur')
                    ->disk('public')
                    ->checkFileExistence(false)
                    ->extraImgAttributes([
                        'loading' => 'lazy',
                        'decoding' => 'async',
                    ])
                    ->square(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Event')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(fn (Event $record) => $record->title),
                Tables\Columns\TextColumn::make('registration_end')
                    ->label('Tutup Pendaftaran')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('registrations_count')
                    ->label('Total Pendaftar')
                    ->counts('registrations')
                    ->badge()
                    ->color('success')
                    ->url(fn (Event $record): string => EventRegistrationResource::getUrl('index', ['activeTab' => 'event_'.$record->id])),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('lihat_pendaftar')
                    ->label('Pendaftar')
                    ->icon('heroicon-o-users')
                    ->color('success')
                    ->url(fn (Event $record): string => EventRegistrationResource::getUrl('index', ['activeTab' => 'event_'.$record->id])),
                Tables\Actions\Action::make('preview_brosur')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading('Preview Brosur & Detail Event')
                    ->modalWidth('4xl')
                    ->modalContent(fn (Event $record) => view('filament.modals.event-brochure-preview', ['event' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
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
            'index' => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit' => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
