<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventRegistrationResource\Pages;
use App\Models\EventRegistration;
use App\Services\CertificateService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class EventRegistrationResource extends Resource
{
    protected static ?string $model = EventRegistration::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Kegiatan & Agenda';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Data Pendaftar Event';

    protected static ?string $modelLabel = 'Pendaftar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas Peserta')
                    ->schema([
                        Forms\Components\Select::make('event_id')
                            ->label('Event')
                            ->relationship('event', 'title')
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Lengkap')
                            ->disabled(),
                        Forms\Components\TextInput::make('nip_nidn')
                            ->label('NIP / NIDN')
                            ->disabled(),
                        Forms\Components\TextInput::make('faculty')
                            ->label('Fakultas / Unit')
                            ->disabled(),
                        Forms\Components\TextInput::make('study_program')
                            ->label('Program Studi')
                            ->disabled(),
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->disabled(),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Jawaban & Berkas Tambahan')
                    ->visible(fn (?EventRegistration $record) => is_array($record?->custom_answers) && count($record->custom_answers) > 0)
                    ->schema(function (?EventRegistration $record): array {
                        if (! $record || ! is_array($record->custom_answers)) {
                            return [];
                        }

                        $fields = [];
                        foreach ($record->custom_answers as $key => $item) {
                            $label = (string) ($item['label'] ?? $key);
                            $type = (string) ($item['type'] ?? 'text');
                            $value = $item['value'] ?? null;

                            if ($type === 'file') {
                                $fileUrl = filled($value) ? Storage::url($value) : null;
                                $fileName = (string) ($item['original_name'] ?? basename((string) $value));

                                $fields[] = Forms\Components\Placeholder::make('custom_'.$key)
                                    ->label($label)
                                    ->content(fn () => $fileUrl
                                        ? new HtmlString('<a href="'.e($fileUrl).'" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-emerald-700 font-semibold underline hover:text-emerald-900">Unduh / Buka: '.e($fileName).'</a>')
                                        : '-')
                                    ->columnSpanFull();
                                continue;
                            }

                            $fields[] = Forms\Components\Placeholder::make('custom_'.$key)
                                ->label($label)
                                ->content(filled($value) ? (string) $value : '-')
                                ->columnSpan($type === 'textarea' ? 'full' : 1);
                        }

                        return $fields;
                    })
                    ->columns(2),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('event');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event.title')
                    ->label('Nama Event')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn (EventRegistration $record): ?string => $record->event?->title)
                    ->visible(fn ($livewire): bool => ($livewire->activeTab ?? 'all') === 'all'),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->limit(35)
                    ->sortable(),

                Tables\Columns\TextColumn::make('nip_nidn')
                    ->label('NIP / NIDN')
                    ->placeholder('-')
                    ->searchable(),

                Tables\Columns\TextColumn::make('faculty')
                    ->label('Fakultas')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('study_program')
                    ->label('Program Studi')
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->placeholder('-')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('custom_answers')
                    ->label('Isian Tambahan')
                    ->getStateUsing(function ($record): string {
                        $answers = $record->custom_answers;
                        if (! is_array($answers) || empty($answers)) {
                            return '-';
                        }

                        $filledCount = collect($answers)
                            ->filter(fn ($entry) => is_array($entry) && filled($entry['value'] ?? null))
                            ->count();

                        return $filledCount > 0 ? "{$filledCount} isian" : '-';
                    })
                    ->badge()
                    ->alignCenter()
                    ->color(function ($record): string {
                        $answers = $record->custom_answers;
                        if (! is_array($answers) || empty($answers)) {
                            return 'gray';
                        }

                        $hasFilled = collect($answers)
                            ->contains(fn ($entry) => is_array($entry) && filled($entry['value'] ?? null));

                        return $hasFilled ? 'info' : 'gray';
                    })
                    ->tooltip(function ($record): ?string {
                        $answers = $record->custom_answers;
                        if (! is_array($answers) || empty($answers)) {
                            return null;
                        }

                        $labels = collect($answers)
                            ->filter(fn ($entry) => is_array($entry) && filled($entry['value'] ?? null))
                            ->pluck('label')
                            ->filter()
                            ->values();

                        return $labels->isNotEmpty()
                            ? 'Klik Detail untuk melihat: '.$labels->implode(', ')
                            : null;
                    }),

                Tables\Columns\IconColumn::make('is_certified')
                    ->label('Sertifikat Terkirim')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Daftar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('registration_closed')
                    ->label('Pendaftaran Sudah Berakhir')
                    ->query(fn (Builder $query): Builder => $query->whereHas('event', fn ($q) => $q->where('registration_end', '<', now()))),

                Tables\Filters\TernaryFilter::make('is_certified')
                    ->label('Status Sertifikat')
                    ->placeholder('Semua')
                    ->trueLabel('Sudah Dikirim')
                    ->falseLabel('Belum Dikirim'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Detail'),
                Tables\Actions\Action::make('download_certificate')
                    ->label('Unduh Sertifikat')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('info')
                    ->action(function (EventRegistration $record, CertificateService $certificateService) {
                        try {
                            $fileName = $certificateService->generateImage($record);
                            $downloadName = 'Sertifikat_'.Str::slug($record->full_name, '_').'.jpg';

                            return response()->download(
                                Storage::disk('public')->path($fileName),
                                $downloadName,
                                ['Content-Type' => 'image/jpeg']
                            );
                        } catch (\Throwable $e) {
                            Log::error('Gagal membuat sertifikat unduhan: '.$e->getMessage());

                            Notification::make()
                                ->title('Gagal Membuat Sertifikat')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
                Tables\Actions\Action::make('send_certificate')
                    ->label('Kirim Sertifikat')
                    ->icon('heroicon-o-envelope')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Terbitkan & Kirim Sertifikat?')
                    ->modalDescription(fn ($record) => 'Sistem akan langsung membuat sertifikat dan mengirimkannya ke email '.$record->email.'.')
                    ->action(function (EventRegistration $record, CertificateService $certificateService) {
                        try {
                            $certificateService->sendToRegistration($record);

                            Notification::make()
                                ->title('Sertifikat Terkirim')
                                ->body('Sertifikat untuk '.$record->full_name.' berhasil dibuat dan dikirim ke '.$record->email.'.')
                                ->success()
                                ->send();
                        } catch (\Throwable $e) {
                            Log::error('Gagal mengirim sertifikat: '.$e->getMessage());

                            Notification::make()
                                ->title('Gagal Mengirim Sertifikat')
                                ->body('Terjadi kesalahan: '.$e->getMessage())
                                ->danger()
                                ->persistent()
                                ->send();
                        }
                    })
                    ->visible(fn ($record) => ! $record->is_certified),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                    Tables\Actions\BulkAction::make('generate_certificate')
                        ->label('Terbitkan & Kirim Sertifikat')
                        ->icon('heroicon-o-envelope')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Terbitkan & Kirim Sertifikat Terpilih?')
                        ->modalDescription('Sistem akan membuat sertifikat dan mengirimkannya langsung ke email masing-masing pendaftar yang dipilih tanpa antrean background.')
                        ->action(function (Collection $records, CertificateService $certificateService) {
                            if (function_exists('set_time_limit')) {
                                @set_time_limit(0);
                            }

                            $sentCount = 0;
                            $failed = [];

                            foreach ($records as $record) {
                                if ($record->is_certified) {
                                    continue;
                                }

                                try {
                                    $certificateService->sendToRegistration($record);
                                    $sentCount++;
                                } catch (\Throwable $e) {
                                    Log::error('Gagal kirim sertifikat massal ID '.$record->id.': '.$e->getMessage());
                                    $failed[] = ($record->full_name ?: 'ID '.$record->id).': '.$e->getMessage();
                                }
                            }

                            if ($sentCount > 0 && empty($failed)) {
                                Notification::make()
                                    ->title('Sertifikat Berhasil Dikirim')
                                    ->body("{$sentCount} sertifikat berhasil dibuat dan langsung dikirim ke email pendaftar.")
                                    ->success()
                                    ->send();
                            } elseif ($sentCount > 0) {
                                $detail = implode("\n- ", array_slice($failed, 0, 5));
                                Notification::make()
                                    ->title('Sebagian Sertifikat Berhasil Dikirim')
                                    ->body("{$sentCount} terkirim, ".count($failed)." gagal:\n- {$detail}")
                                    ->warning()
                                    ->persistent()
                                    ->send();
                            } elseif (! empty($failed)) {
                                $detail = implode("\n- ", array_slice($failed, 0, 5));
                                Notification::make()
                                    ->title('Gagal Mengirim Sertifikat')
                                    ->body("Semua sertifikat gagal diproses:\n- {$detail}")
                                    ->danger()
                                    ->persistent()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title('Tidak Ada Data Diproses')
                                    ->body('Seluruh pendaftar yang dipilih sudah memiliki status sertifikat terkirim.')
                                    ->info()
                                    ->send();
                            }
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEventRegistrations::route('/'),
            'create' => Pages\CreateEventRegistration::route('/create'),
            'edit' => Pages\EditEventRegistration::route('/{record}/edit'),
        ];
    }
}
