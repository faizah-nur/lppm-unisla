<?php

namespace App\Filament\Siluar\Resources;

use App\Filament\Siluar\Resources\SiluarSubmissionResource\Pages;
use App\Models\SiluarPayment;
use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use App\Models\SiluarSubmissionCheck;
use App\Services\SiluarWorkflowService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class SiluarSubmissionResource extends Resource
{
    protected static ?string $model = SiluarSubmission::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengajuan Luaran';

    protected static ?string $modelLabel = 'Pengajuan';

    protected static ?string $pluralModelLabel = 'Pengajuan Luaran';

    public static function getNavigationBadge(): ?string
    {
        $count = SiluarSubmission::whereIn('status', [
            SiluarSubmission::STATUS_REVIEW,
            SiluarSubmission::STATUS_VERIFIED,
        ])->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->canViewSiluar() ?? false;
    }

    public static function canView(Model $record): bool
    {
        return static::canViewAny();
    }

    public static function canCreate(): bool
    {
        return false; // Pengajuan dibuat oleh dosen melalui portal /siluar
    }

    public static function canEdit(Model $record): bool
    {
        return false; // Perubahan status dilakukan lewat aksi Verifikasi / Penetapan Nominal / Pembayaran
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['period', 'category', 'files', 'checks', 'payments']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        $rp = fn ($v): string => 'Rp '.number_format((float) $v, 0, ',', '.');

        return $infolist->schema([
            Infolists\Components\Section::make('Ringkasan Pengajuan')
                ->columns(3)
                ->schema([
                    Infolists\Components\TextEntry::make('ticket_code')
                        ->label('Kode Tiket')
                        ->fontFamily('mono'),
                    Infolists\Components\TextEntry::make('period.name')
                        ->label('Periode'),
                    Infolists\Components\TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn (SiluarSubmission $record): string => $record->statusLabel())
                        ->color(fn (?string $state): string => SiluarSubmission::statusColor($state)),
                    Infolists\Components\TextEntry::make('judul')
                        ->label('Judul Publikasi')
                        ->columnSpanFull()
                        ->weight('bold'),
                    Infolists\Components\TextEntry::make('nama_jurnal')
                        ->label('Jurnal / Prosiding'),
                    Infolists\Components\TextEntry::make('category.name')
                        ->label('Kategori')
                        ->badge(),
                    Infolists\Components\TextEntry::make('jenis_luaran')
                        ->label('Jenis Luaran'),
                    Infolists\Components\TextEntry::make('catatan')
                        ->label('Catatan Pemeriksa')
                        ->columnSpanFull()
                        ->visible(fn (SiluarSubmission $record): bool => filled($record->catatan)),
                ]),

            Infolists\Components\Section::make('Identitas Dosen & Nilai Keuangan')
                ->columns(4)
                ->schema([
                    Infolists\Components\TextEntry::make('nama')->label('Dosen Pengusul'),
                    Infolists\Components\TextEntry::make('nidn')->label('NIDN'),
                    Infolists\Components\TextEntry::make('fakultas')->label('Fakultas')->placeholder('-'),
                    Infolists\Components\TextEntry::make('prodi')->label('Program Studi')->placeholder('-'),
                    Infolists\Components\TextEntry::make('biaya_aktual')
                        ->label('Biaya Aktual')
                        ->formatStateUsing($rp),
                    Infolists\Components\TextEntry::make('nominal_dimohon')
                        ->label('Dimohon')
                        ->formatStateUsing($rp),
                    Infolists\Components\TextEntry::make('nominal_disetujui')
                        ->label('Disetujui')
                        ->formatStateUsing($rp)
                        ->color('success')
                        ->weight('bold'),
                    Infolists\Components\TextEntry::make('dibayar_calc')
                        ->label('Dibayarkan')
                        ->state(fn (SiluarSubmission $record): string => $rp($record->paidAmount()))
                        ->color('info')
                        ->weight('bold'),
                ]),

            Infolists\Components\Section::make('Rincian Publikasi')
                ->columns(3)
                ->collapsible()
                ->schema([
                    Infolists\Components\TextEntry::make('tanggal_terbit')->label('Tanggal Terbit')->date('d/m/Y')->placeholder('-'),
                    Infolists\Components\TextEntry::make('penulis')->label('Penulis')->placeholder('-'),
                    Infolists\Components\TextEntry::make('no_invoice')->label('Nomor Invoice')->placeholder('-'),
                    Infolists\Components\TextEntry::make('doi')->label('DOI')->placeholder('-'),
                    Infolists\Components\TextEntry::make('url_publikasi')
                        ->label('Tautan Publikasi')
                        ->url(fn (?string $state): ?string => $state ?: null, shouldOpenInNewTab: true)
                        ->placeholder('-')
                        ->columnSpan(2),
                ]),

            Infolists\Components\Section::make('Lampiran Bukti (Privat)')
                ->schema([
                    Infolists\Components\RepeatableEntry::make('files')
                        ->label('')
                        ->columns(3)
                        ->schema([
                            Infolists\Components\TextEntry::make('kind')
                                ->label('Jenis Bukti')
                                ->formatStateUsing(fn ($record): string => $record->kindLabel())
                                ->weight('semibold'),
                            Infolists\Components\TextEntry::make('original_name')
                                ->label('Nama File'),
                            Infolists\Components\TextEntry::make('id')
                                ->label('Akses')
                                ->formatStateUsing(fn () => 'Buka Berkas')
                                ->url(fn ($record): string => route('siluar.file.download', $record), shouldOpenInNewTab: true)
                                ->color('primary')
                                ->weight('semibold'),
                        ]),
                ]),

            Infolists\Components\Section::make('Hasil Verifikasi 10 Aspek')
                ->visible(fn (SiluarSubmission $record): bool => $record->checks->isNotEmpty())
                ->collapsible()
                ->schema([
                    Infolists\Components\RepeatableEntry::make('checks')
                        ->label('')
                        ->columns(4)
                        ->schema([
                            Infolists\Components\TextEntry::make('aspect_number')
                                ->label('#')
                                ->columnSpan(1),
                            Infolists\Components\TextEntry::make('aspect_label')
                                ->label('Aspek'),
                            Infolists\Components\TextEntry::make('result')
                                ->label('Hasil')
                                ->badge()
                                ->color(fn (?string $state): string => match ($state) {
                                    'Lolos' => 'success',
                                    'Perbaikan' => 'warning',
                                    'Tolak' => 'danger',
                                    default => 'gray',
                                }),
                            Infolists\Components\TextEntry::make('note')
                                ->label('Catatan')
                                ->placeholder('-'),
                        ]),
                ]),

            Infolists\Components\Section::make('Riwayat Pembayaran')
                ->visible(fn (SiluarSubmission $record): bool => $record->payments->isNotEmpty())
                ->schema([
                    Infolists\Components\RepeatableEntry::make('payments')
                        ->label('')
                        ->columns(5)
                        ->schema([
                            Infolists\Components\TextEntry::make('reference_no')->label('Referensi')->fontFamily('mono'),
                            Infolists\Components\TextEntry::make('payment_date')->label('Tanggal')->date('d/m/Y'),
                            Infolists\Components\TextEntry::make('method')->label('Metode'),
                            Infolists\Components\TextEntry::make('amount')->label('Nominal')->formatStateUsing($rp)->weight('bold'),
                            Infolists\Components\TextEntry::make('proof_path')
                                ->label('Bukti')
                                ->formatStateUsing(fn (?string $state): string => filled($state) ? 'Buka Bukti' : '-')
                                ->url(fn (SiluarPayment $record): ?string => filled($record->proof_path) ? route('siluar.payment.proof', $record) : null, shouldOpenInNewTab: true)
                                ->color('primary'),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $rp = fn ($v): string => 'Rp '.number_format((float) $v, 0, ',', '.');

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('ticket_code')
                    ->label('Tiket')
                    ->fontFamily('mono')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Dosen Pengusul')
                    ->description(fn (SiluarSubmission $record): string => $record->nidn.' · '.($record->prodi ?: '-'))
                    ->searchable(['nama', 'nidn', 'prodi'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul Publikasi')
                    ->description(fn (SiluarSubmission $record): string => $record->nama_jurnal ?: '-')
                    ->limit(48)
                    ->searchable(['judul', 'nama_jurnal', 'doi']),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (?string $state): string => str_contains((string) $state, 'Scopus') ? 'info' : 'gray')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nominal_dimohon')
                    ->label('Dimohon')
                    ->formatStateUsing($rp)
                    ->alignEnd()
                    ->sortable(),

                Tables\Columns\TextColumn::make('nominal_disetujui')
                    ->label('Disetujui')
                    ->formatStateUsing($rp)
                    ->alignEnd()
                    ->color('success')
                    ->weight('semibold')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (SiluarSubmission $record): string => $record->statusLabel())
                    ->color(fn (?string $state): string => SiluarSubmission::statusColor($state))
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('period_id')
                    ->label('Periode')
                    ->options(fn () => SiluarPeriod::orderByDesc('start_date')->pluck('name', 'id')->all()),
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(SiluarSubmission::STATUS_OPTIONS),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Detail'),

                // AKSI 1: VERIFIKASI 10 ASPEK (khusus Admin SILUAR)
                static::makeVerifyAction(),

                // AKSI 2: PENETAPAN NOMINAL (khusus Admin SILUAR)
                static::makeApproveAction(),

                // AKSI 3: CATAT PEMBAYARAN (khusus Admin SILUAR)
                static::makePaymentAction(),
            ])
            ->bulkActions([]);
    }

    public static function makeVerifyAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('verify_10_aspects')
            ->label('Verifikasi 10 Aspek')
            ->icon('heroicon-o-clipboard-document-check')
            ->color('primary')
            ->visible(fn (SiluarSubmission $record): bool => (auth()->user()?->canManageSiluar() ?? false)
                && $record->status === SiluarSubmission::STATUS_REVIEW
                && ! ($record->period?->is_locked ?? false))
            ->modalWidth('4xl')
            ->modalHeading(fn (SiluarSubmission $record): string => 'Verifikasi 10 Aspek · '.$record->ticket_code)
            ->modalDescription(fn (SiluarSubmission $record): string => $record->nama.' — '.$record->judul)
            ->form(function (): array {
                $fields = [];
                foreach (SiluarSubmission::VERIFICATION_ASPECTS as $number => $label) {
                    $fields[] = Forms\Components\Grid::make(12)
                        ->schema([
                            Forms\Components\Select::make("aspect_{$number}_result")
                                ->label("{$number}. {$label}")
                                ->options(array_combine(
                                    SiluarSubmissionCheck::RESULT_OPTIONS,
                                    SiluarSubmissionCheck::RESULT_OPTIONS,
                                ))
                                ->default(SiluarSubmissionCheck::RESULT_PASS)
                                ->required()
                                ->columnSpan(5),
                            Forms\Components\TextInput::make("aspect_{$number}_note")
                                ->label('Catatan (wajib jika bukan Lolos)')
                                ->placeholder('Tulis catatan pemeriksa...')
                                ->columnSpan(7),
                        ]);
                }

                return $fields;
            })
            ->action(function (SiluarSubmission $record, array $data): void {
                $checks = [];
                foreach (SiluarSubmission::VERIFICATION_ASPECTS as $number => $label) {
                    $checks[$number] = [
                        'result' => $data["aspect_{$number}_result"] ?? '',
                        'note' => $data["aspect_{$number}_note"] ?? '',
                    ];
                }

                try {
                    $updated = app(SiluarWorkflowService::class)->saveVerificationChecks($record, auth()->user(), $checks);

                    Notification::make()
                        ->title('Hasil pemeriksaan tersimpan')
                        ->body('Status pengajuan: '.$updated->statusLabel())
                        ->success()
                        ->send();
                } catch (InvalidArgumentException $e) {
                    Notification::make()
                        ->title('Verifikasi belum dapat disimpan')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function makeApproveAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('approve_amount')
            ->label('Tetapkan Nominal')
            ->icon('heroicon-o-wallet')
            ->color('success')
            ->visible(fn (SiluarSubmission $record): bool => (auth()->user()?->canManageSiluar() ?? false)
                && in_array($record->status, [SiluarSubmission::STATUS_VERIFIED, SiluarSubmission::STATUS_APPROVED], true)
                && ! ($record->period?->is_locked ?? false))
            ->modalHeading(fn (SiluarSubmission $record): string => 'Penetapan Nominal · '.$record->ticket_code)
            ->fillForm(function (SiluarSubmission $record): array {
                $max = app(SiluarWorkflowService::class)->maxAllowedAmount($record);

                return [
                    'amount' => (int) ($record->nominal_disetujui > 0 ? $record->nominal_disetujui : $max),
                    'note' => $record->catatan,
                ];
            })
            ->form(function (SiluarSubmission $record): array {
                $wf = app(SiluarWorkflowService::class);
                $max = $wf->maxAllowedAmount($record);
                $cap = (float) ($record->category?->default_cap ?? 0);
                $rp = fn ($v): string => 'Rp '.number_format((float) $v, 0, ',', '.');

                return [
                    Forms\Components\Placeholder::make('summary')
                        ->label('Ringkasan Batas Plafon')
                        ->content(
                            "Dimohon: {$rp($record->nominal_dimohon)} · Biaya Aktual: {$rp($record->biaya_aktual)} · "
                            .'Plafon Kategori: '.($cap > 0 ? $rp($cap) : 'Belum diatur')
                            ." · Maksimal Disetujui: {$rp($max)}"
                        ),
                    Forms\Components\TextInput::make('amount')
                        ->label('Nominal Disetujui (Rp)')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue((int) $max)
                        ->required(),
                    Forms\Components\Textarea::make('note')
                        ->label('Catatan (opsional)')
                        ->rows(2),
                ];
            })
            ->action(function (SiluarSubmission $record, array $data): void {
                try {
                    app(SiluarWorkflowService::class)->approveAmount(
                        $record,
                        auth()->user(),
                        (float) $data['amount'],
                        $data['note'] ?? null,
                    );

                    Notification::make()
                        ->title('Nominal disetujui tersimpan')
                        ->body('Rp '.number_format((float) $data['amount'], 0, ',', '.'))
                        ->success()
                        ->send();
                } catch (InvalidArgumentException $e) {
                    Notification::make()
                        ->title('Gagal menetapkan nominal')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function makePaymentAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('record_payment')
            ->label('Catat Pembayaran')
            ->icon('heroicon-o-banknotes')
            ->color('info')
            ->visible(fn (SiluarSubmission $record): bool => (auth()->user()?->canManageSiluar() ?? false)
                && in_array($record->status, [SiluarSubmission::STATUS_APPROVED, SiluarSubmission::STATUS_PART], true)
                && ($record->period?->is_locked ?? false))
            ->modalHeading(fn (SiluarSubmission $record): string => 'Catat Pembayaran · '.$record->ticket_code)
            ->fillForm(function (SiluarSubmission $record): array {
                $wf = app(SiluarWorkflowService::class);
                $left = $record->remainingAmount();
                $balance = $wf->calculatePeriodTotals($record->period)['balance'];

                return [
                    'amount' => (int) max(0, min($left, $balance)),
                    'payment_date' => now()->toDateString(),
                    'reference_no' => 'BAYAR-'.$record->id.'-'.($record->payments()->count() + 1),
                    'method' => SiluarPayment::METHOD_TRANSFER,
                ];
            })
            ->form(function (SiluarSubmission $record): array {
                $wf = app(SiluarWorkflowService::class);
                $left = $record->remainingAmount();
                $balance = $wf->calculatePeriodTotals($record->period)['balance'];
                $rp = fn ($v): string => 'Rp '.number_format((float) $v, 0, ',', '.');

                return [
                    Forms\Components\Placeholder::make('info')
                        ->label('Sisa Tagihan & Saldo Kas')
                        ->content("Belum dibayar: {$rp($left)} · Saldo kas periode: {$rp($balance)}"),
                    Forms\Components\TextInput::make('amount')
                        ->label('Nominal Pembayaran (Rp)')
                        ->numeric()
                        ->minValue(1)
                        ->required(),
                    Forms\Components\DatePicker::make('payment_date')
                        ->label('Tanggal Pembayaran')
                        ->required(),
                    Forms\Components\TextInput::make('reference_no')
                        ->label('Nomor Referensi Transaksi')
                        ->required()
                        ->maxLength(100),
                    Forms\Components\Select::make('method')
                        ->label('Metode Pembayaran')
                        ->options(array_combine(SiluarPayment::METHOD_OPTIONS, SiluarPayment::METHOD_OPTIONS))
                        ->required(),
                    Forms\Components\FileUpload::make('proof_path')
                        ->label('Bukti Transfer (Privat, opsional)')
                        ->disk('siluar_private')
                        ->directory("payments/{$record->id}")
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                        ->maxSize(10240),
                    Forms\Components\Textarea::make('note')
                        ->label('Catatan (opsional)')
                        ->rows(2),
                ];
            })
            ->action(function (SiluarSubmission $record, array $data): void {
                try {
                    app(SiluarWorkflowService::class)->recordPayment($record, auth()->user(), [
                        'amount' => $data['amount'],
                        'payment_date' => $data['payment_date'],
                        'reference_no' => $data['reference_no'],
                        'method' => $data['method'],
                        'proof_disk' => filled($data['proof_path'] ?? null) ? 'siluar_private' : null,
                        'proof_path' => $data['proof_path'] ?? null,
                        'note' => $data['note'] ?? null,
                    ]);

                    Notification::make()
                        ->title('Pembayaran berhasil dicatat')
                        ->success()
                        ->send();
                } catch (InvalidArgumentException $e) {
                    Notification::make()
                        ->title('Pembayaran gagal dicatat')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiluarSubmissions::route('/'),
            'view' => Pages\ViewSiluarSubmission::route('/{record}'),
        ];
    }
}
