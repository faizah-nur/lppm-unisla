<?php

namespace App\Support;

use App\Exports\GrantsExport;
use App\Models\Grant;
use Filament\Actions\Action as PageAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Components\Tab;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Shared Filament form, table, tabs, and export action builder for Data Riset and Data Pengabdian.
 */
class GrantResourceSchema
{
    public static function form(Form $form, string $kategoriKegiatan): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('kategori_kegiatan')
                    ->default($kategoriKegiatan)
                    ->dehydrateStateUsing(fn () => $kategoriKegiatan),

                Forms\Components\Section::make('Klasifikasi & Identitas Utama')
                    ->description('Pilih kategori sumber dana agar data otomatis tampil pada menu website yang sesuai (Hibah Internal, Eksternal Dalam Negeri, atau Internasional).')
                    ->schema([
                        Forms\Components\Select::make('kategori_sumber')
                            ->label('Kategori Sumber Dana')
                            ->options(Grant::kategoriSumberOptions())
                            ->default('internal')
                            ->required()
                            ->native(false)
                            ->helperText('Menentukan lokasi tampil di halaman user & filter export Excel.'),

                        Forms\Components\Select::make('status_usulan')
                            ->label('Status Usulan')
                            ->options(Grant::statusOptions())
                            ->default('Didanai')
                            ->required()
                            ->native(false),

                        Forms\Components\Textarea::make('judul')
                            ->label("Judul {$kategoriKegiatan}")
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Identitas Ketua')
                    ->schema([
                        Forms\Components\TextInput::make('nama_ketua')
                            ->label('Nama Ketua')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nidn_ketua')
                            ->label('NIDN Ketua')
                            ->required()
                            ->maxLength(100)
                            ->default('-'),

                        Forms\Components\TextInput::make('sinta_id_ketua')
                            ->label('SINTA ID Ketua')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('afiliasi_ketua')
                            ->label('Afiliasi Ketua')
                            ->maxLength(255)
                            ->default('Universitas Islam Lamongan'),

                        Forms\Components\TextInput::make('fakultas_ketua')
                            ->label('Fakultas Ketua')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('prodi_ketua')
                            ->label('Program Studi Ketua')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Anggota Tim Peneliti / Pengabdian')
                    ->description('Tidak dibatasi 5 orang seperti import Excel — Anda dapat menambah, mengubah, atau menghapus anggota sesuai kebutuhan.')
                    ->collapsible()
                    ->schema([
                        Forms\Components\Repeater::make('members')
                            ->relationship('members')
                            ->label('Daftar Anggota')
                            ->addActionLabel('Tambah Anggota')
                            ->reorderableWithButtons()
                            ->orderColumn('urutan')
                            ->collapsible()
                            ->defaultItems(0)
                            ->itemLabel(fn (array $state): ?string => filled($state['nama'] ?? null) ? $state['nama'] : 'Anggota Baru')
                            ->schema([
                                Forms\Components\TextInput::make('nama')
                                    ->label('Nama Anggota')
                                    ->required()
                                    ->maxLength(255),

                                Forms\Components\TextInput::make('nidn')
                                    ->label('NIDN / NIP')
                                    ->required()
                                    ->default('-')
                                    ->maxLength(100),

                                Forms\Components\TextInput::make('sinta_id')
                                    ->label('SINTA ID (Opsional)')
                                    ->maxLength(100),
                            ])
                            ->columns(3),
                    ]),

                Forms\Components\Section::make('Skema, Tahun & Pendanaan')
                    ->schema([
                        Forms\Components\TextInput::make('nama_skema')
                            ->label('Nama Skema')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nama_singkat_skema')
                            ->label('Nama Singkat Skema')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('bidang_fokus')
                            ->label('Bidang Fokus')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nama_program_hibah')
                            ->label('Nama Program Hibah')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('thn_pertama_usulan')
                            ->label('Tahun Pertama Usulan')
                            ->numeric()
                            ->minValue(1990)
                            ->maxValue((int) date('Y') + 5),

                        Forms\Components\TextInput::make('thn_usulan_kegiatan')
                            ->label('Tahun Usulan Kegiatan')
                            ->numeric()
                            ->required()
                            ->default((int) date('Y'))
                            ->minValue(1990)
                            ->maxValue((int) date('Y') + 5),

                        Forms\Components\TextInput::make('thn_pelaksanaan_kegiatan')
                            ->label('Tahun Pelaksanaan')
                            ->numeric()
                            ->required()
                            ->default((int) date('Y'))
                            ->minValue(1990)
                            ->maxValue((int) date('Y') + 5),

                        Forms\Components\TextInput::make('lama_kegiatan_tahun')
                            ->label('Lama Kegiatan (Tahun)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),

                        Forms\Components\TextInput::make('sumber_dana')
                            ->label('Sumber Dana')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: DRTPM, BIMA, LPPM Unisla'),

                        Forms\Components\TextInput::make('negara_sumber_dana')
                            ->label('Negara Sumber Dana')
                            ->maxLength(100)
                            ->placeholder('Contoh: Indonesia'),

                        Forms\Components\TextInput::make('dana_disetujui')
                            ->label('Dana Disetujui (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),

                        Forms\Components\TextInput::make('target_tkt')
                            ->label('Target TKT')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('nama_institusi_penerima_dana')
                            ->label('Institusi Penerima Dana')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('link_kontrak')
                            ->label('Link Kontrak (URL)')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Data Mahasiswa Terlibat (Opsional)')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        Forms\Components\TextInput::make('nama_mahasiswa')
                            ->label('Nama Mahasiswa')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('nim_mahasiswa')
                            ->label('NIM')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('prodi_mahasiswa')
                            ->label('Program Studi Mahasiswa')
                            ->maxLength(255),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table, string $kategoriKegiatan): Table
    {
        return $table
            ->deferLoading()
            ->defaultPaginationPageOption(10)
            ->paginationPageOptions([10, 25, 50])
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->limit(45)
                    ->tooltip(fn (Grant $record): string => (string) $record->judul)
                    ->wrap(false),

                Tables\Columns\TextColumn::make('nama_ketua')
                    ->label('Ketua')
                    ->description(fn (Grant $record): string => 'NIDN: '.($record->nidn_ketua ?: '-'))
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn (Grant $record): string => (string) $record->nama_ketua),

                Tables\Columns\TextColumn::make('kategori_sumber')
                    ->label('Kategori Sumber')
                    ->badge()
                    ->color(fn (?string $state): string => Grant::kategoriSumberColor($state))
                    ->formatStateUsing(fn (?string $state): string => Grant::kategoriSumberLabel($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('thn_pelaksanaan_kegiatan')
                    ->label('Tahun')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('dana_disetujui')
                    ->label('Dana Disetujui')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status_usulan')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => Grant::statusColor($state))
                    ->formatStateUsing(fn (?string $state): string => Grant::normalizeStatusUsulan($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('members_count')
                    ->label('Anggota')
                    ->counts('members')
                    ->badge()
                    ->color('gray')
                    ->alignCenter()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('sumber_dana')
                    ->label('Sumber Dana')
                    ->limit(25)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('thn_pelaksanaan_kegiatan', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('kategori_sumber')
                    ->label('Kategori Sumber Dana')
                    ->options(Grant::kategoriSumberOptions()),

                Tables\Filters\SelectFilter::make('thn_pelaksanaan_kegiatan')
                    ->label('Tahun Pelaksanaan')
                    ->options(fn (): array => Grant::query()
                        ->where('kategori_kegiatan', $kategoriKegiatan)
                        ->whereNotNull('thn_pelaksanaan_kegiatan')
                        ->distinct()
                        ->orderByDesc('thn_pelaksanaan_kegiatan')
                        ->pluck('thn_pelaksanaan_kegiatan', 'thn_pelaksanaan_kegiatan')
                        ->toArray()),

                Tables\Filters\SelectFilter::make('status_usulan')
                    ->label('Status Usulan')
                    ->options(Grant::statusOptions()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('ubah_kategori_sumber')
                        ->label('Pindahkan Kategori Sumber')
                        ->icon('heroicon-o-arrows-right-left')
                        ->color('info')
                        ->form([
                            Forms\Components\Select::make('kategori_sumber')
                                ->label('Kategori Sumber Tujuan')
                                ->options(Grant::kategoriSumberOptions())
                                ->required()
                                ->native(false),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $target = (string) $data['kategori_sumber'];
                            $count = $records->count();
                            Grant::whereIn('id', $records->pluck('id'))->update(['kategori_sumber' => $target]);

                            Notification::make()
                                ->title('Kategori Diperbarui')
                                ->body("{$count} data berhasil dipindahkan ke ".Grant::kategoriSumberLabel($target).'.')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Tab filter langsung di atas tabel agar pemisahan Internal / Eksternal DN / Internasional terlihat jelas.
     *
     * @return array<string, Tab>
     */
    public static function tabs(string $kategoriKegiatan): array
    {
        $counts = Grant::query()
            ->where('kategori_kegiatan', $kategoriKegiatan)
            ->selectRaw('kategori_sumber, count(*) as total')
            ->groupBy('kategori_sumber')
            ->pluck('total', 'kategori_sumber');

        $totalAll = (int) $counts->sum();

        $tabs = [
            'all' => Tab::make('Semua')
                ->badge($totalAll),
        ];

        foreach (Grant::kategoriSumberOptions() as $key => $label) {
            $tabs[$key] = Tab::make($label)
                ->badge((int) ($counts[$key] ?? 0))
                ->badgeColor(Grant::kategoriSumberColor($key))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('kategori_sumber', $key));
        }

        return $tabs;
    }

    /**
     * Tombol Download Excel dengan modal pemilihan kategori sumber agar tidak membingungkan.
     */
    public static function makeExportAction(string $kategoriKegiatan): PageAction
    {
        $slug = Str::slug($kategoriKegiatan);

        return PageAction::make('export_grants')
            ->label('Download Excel')
            ->icon('heroicon-o-arrow-down-tray')
            ->color('success')
            ->modalHeading("Export Data {$kategoriKegiatan} (Excel)")
            ->modalDescription('Pilih kategori sumber dana yang ingin diunduh agar file Excel sesuai kebutuhan.')
            ->modalSubmitActionLabel('Unduh Excel')
            ->form([
                Forms\Components\Select::make('kategori_sumber')
                    ->label('Kategori Sumber Dana')
                    ->options([
                        'all' => 'Semua Kategori (Gabungan)',
                        ...Grant::kategoriSumberOptions(),
                    ])
                    ->default('all')
                    ->required()
                    ->native(false),
            ])
            ->action(function (array $data) use ($kategoriKegiatan, $slug) {
                $kategoriSumber = (string) ($data['kategori_sumber'] ?? 'all');
                $suffix = $kategoriSumber === 'all' ? 'semua' : Str::slug(Grant::kategoriSumberLabel($kategoriSumber));
                $fileName = "rekap-{$slug}-{$suffix}-".now()->format('Y-m-d').'.xlsx';

                return Excel::download(
                    new GrantsExport($kategoriKegiatan, $kategoriSumber),
                    $fileName
                );
            });
    }
}
