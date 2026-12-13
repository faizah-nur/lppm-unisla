<?php

namespace App\Support;

use App\Models\Book;
use App\Models\Hki;
use App\Models\Information;
use App\Models\KknGallery;
use App\Models\KknNews;
use App\Models\Product;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoryOptionManager
{
    /**
     * Konfigurasi seluruh input kategori/jenis pada resource Filament.
     *
     * @var array<string, array{
     *     model: class-string<\Illuminate\Database\Eloquent\Model>,
     *     column: string,
     *     nullable: bool,
     *     label: string,
     *     item_label: string,
     *     placeholder: string,
     *     defaults: list<string>
     * }>
     */
    private const SCOPES = [
        'book.category' => [
            'model' => Book::class,
            'column' => 'category',
            'nullable' => true,
            'label' => 'Kategori Buku',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Buku Panduan',
            'defaults' => [
                'Buku Referensi',
                'Buku Monograf',
                'Buku Ajar',
                'Buku Umum',
            ],
        ],
        'hki.jenis_ki' => [
            'model' => Hki::class,
            'column' => 'jenis_ki',
            'nullable' => false,
            'label' => 'Jenis Kekayaan Intelektual',
            'item_label' => 'Jenis KI',
            'placeholder' => 'Contoh: Rahasia Dagang',
            'defaults' => [
                'Hak Cipta',
                'Paten',
                'Paten Sederhana',
                'Desain Industri',
                'Merek',
                'Indikasi Geografis',
                'Desain Tata Letak Sirkuit Terpadu',
            ],
        ],
        'hki.kategori' => [
            'model' => Hki::class,
            'column' => 'kategori',
            'nullable' => true,
            'label' => 'Kategori',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Karya Sinematografi',
            'defaults' => [
                'Buku / Modul Ajar',
                'Program Komputer / Aplikasi',
                'Karya Tulis / Artikel',
                'Karya Rekaman Video',
                'Alat / Teknologi Tepat Guna',
                'Desain / Karya Seni',
                'Produk Pangan / UMKM',
                'Lainnya',
            ],
        ],
        'kkn_gallery.category' => [
            'model' => KknGallery::class,
            'column' => 'category',
            'nullable' => true,
            'label' => 'Kategori',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Bakti Sosial',
            'defaults' => [
                'Penerjunan KKN',
                'Program Kerja',
                'Pengabdian Masyarakat',
                'Monitoring & Evaluasi',
                'Penarikan & Expo KKN',
                'Dokumentasi Lainnya',
            ],
        ],
        'kkn_news.category' => [
            'model' => KknNews::class,
            'column' => 'category',
            'nullable' => true,
            'label' => 'Kategori',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Pengabdian Masyarakat',
            'defaults' => [
                'Pengumuman',
                'Jadwal & Agenda',
                'Kegiatan Lapangan',
                'Panduan & Edaran',
                'Berita KKN',
            ],
        ],
        'product.category' => [
            'model' => Product::class,
            'column' => 'category',
            'nullable' => false,
            'label' => 'Kategori',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Energi Terbarukan',
            'defaults' => [
                'Teknologi Tepat Guna',
                'Pangan & Pertanian',
                'Jasa Konsultasi / Laboratorium',
                'UMKM Binaan',
                'Lainnya',
            ],
        ],
        'service.category' => [
            'model' => Service::class,
            'column' => 'category',
            'nullable' => false,
            'label' => 'Kategori',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Formulir Pengabdian',
            'defaults' => [
                'Panduan',
                'RENSTRA',
                'Surat Izin Orang Tua',
                'Layanan Lainnya',
            ],
        ],
        'information.category' => [
            'model' => Information::class,
            'column' => 'category',
            'nullable' => true,
            'label' => 'Kategori',
            'item_label' => 'Kategori',
            'placeholder' => 'Contoh: Seminar & Workshop',
            'defaults' => [
                'Kegiatan & Agenda',
                'Pengumuman',
                'Seminar & Workshop',
                'Penelitian & Pengabdian',
                'Kerjasama & Kunjungan',
            ],
        ],
    ];

    /**
     * Membuat komponen Select kategori Filament lengkap dengan aksi tambah (+) dan hapus (trash).
     */
    public static function makeSelect(string $scope, string $fieldName): Forms\Components\Select
    {
        $config = self::getConfig($scope);
        $itemLabel = $config['item_label'];
        $itemLabelLower = mb_strtolower($itemLabel);
        $isNullable = $config['nullable'];

        return Forms\Components\Select::make($fieldName)
            ->label($config['label'])
            ->options(fn (): array => self::getOptions($scope))
            ->searchable()
            ->optionsLimit(100)
            ->createOptionForm([
                Forms\Components\TextInput::make('value')
                    ->label('Nama ' . $itemLabel . ' Baru')
                    ->required()
                    ->maxLength(255)
                    ->placeholder($config['placeholder']),
            ])
            ->createOptionModalHeading('Tambah ' . $itemLabel . ' Baru')
            ->createOptionUsing(fn (array $data): string => self::add($scope, (string) ($data['value'] ?? '')))
            ->suffixAction(
                Forms\Components\Actions\Action::make('delete_' . str_replace('.', '_', $scope))
                    ->label('Hapus ' . $itemLabel)
                    ->tooltip('Hapus ' . $itemLabel)
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->modalHeading('Hapus ' . $itemLabel)
                    ->modalDescription('Pilih ' . $itemLabelLower . ' yang ingin dihapus dari daftar pilihan.')
                    ->modalSubmitActionLabel('Hapus')
                    ->form(function (Forms\Components\Select $component) use ($scope, $itemLabel, $itemLabelLower, $isNullable): array {
                        $currentValue = $component->getState();
                        $options = self::getOptions($scope);
                        $defaultTarget = (filled($currentValue) && array_key_exists((string) $currentValue, $options))
                            ? (string) $currentValue
                            : null;

                        return [
                            Forms\Components\Select::make('target_category')
                                ->label($itemLabel . ' yang Akan Dihapus')
                                ->options(fn (): array => self::getOptions($scope))
                                ->default($defaultTarget)
                                ->searchable()
                                ->required()
                                ->live(),

                            Forms\Components\Placeholder::make('usage_info')
                                ->label('Status Penggunaan')
                                ->content(function (Get $get) use ($scope, $itemLabelLower): string {
                                    $target = $get('target_category');
                                    if (blank($target)) {
                                        return 'Pilih ' . $itemLabelLower . ' terlebih dahulu untuk melihat jumlah data yang terdampak.';
                                    }

                                    $count = self::countRecords($scope, (string) $target);

                                    return $count > 0
                                        ? "Sedang digunakan oleh {$count} data."
                                        : 'Belum digunakan oleh data mana pun dan aman langsung dihapus.';
                                }),

                            Forms\Components\Select::make('replacement_category')
                                ->label($isNullable ? 'Pindahkan Data ke ' . $itemLabel . ' Lain (Opsional)' : 'Pindahkan Data ke ' . $itemLabel . ' Pengganti')
                                ->placeholder($isNullable ? 'Kosongkan ' . $itemLabelLower . ' pada data terkait' : 'Pilih ' . $itemLabelLower . ' pengganti')
                                ->options(function (Get $get) use ($scope): array {
                                    $target = $get('target_category');
                                    $options = self::getOptions($scope);
                                    if (filled($target)) {
                                        unset($options[(string) $target]);
                                    }

                                    return $options;
                                })
                                ->searchable()
                                ->visible(function (Get $get) use ($scope): bool {
                                    $target = $get('target_category');

                                    return filled($target) && self::countRecords($scope, (string) $target) > 0;
                                })
                                ->required(function (Get $get) use ($scope, $isNullable): bool {
                                    if ($isNullable) {
                                        return false;
                                    }

                                    $target = $get('target_category');

                                    return filled($target) && self::countRecords($scope, (string) $target) > 0;
                                })
                                ->helperText(
                                    $isNullable
                                        ? 'Jika dikosongkan, data yang memakai ' . $itemLabelLower . ' ini akan dibuat tanpa ' . $itemLabelLower . '.'
                                        : 'Wajib memilih pengganti agar data yang sudah ada tetap memiliki ' . $itemLabelLower . ' yang valid.'
                                ),
                        ];
                    })
                    ->action(function (Forms\Components\Actions\Action $action, Forms\Components\Select $component, array $data) use ($scope, $itemLabel, $itemLabelLower, $isNullable): void {
                        $target = trim((string) ($data['target_category'] ?? ''));
                        $replacement = filled($data['replacement_category'] ?? null)
                            ? trim((string) $data['replacement_category'])
                            : null;

                        if ($target === '') {
                            return;
                        }

                        $affected = self::countRecords($scope, $target);

                        if ($affected > 0 && ! $isNullable && blank($replacement)) {
                            Notification::make()
                                ->title('Tidak dapat menghapus ' . $itemLabelLower)
                                ->body($itemLabel . ' ini masih digunakan oleh ' . $affected . ' data dan wajib dipindahkan ke pengganti.')
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        $updatedCount = self::delete($scope, $target, $replacement);

                        if ($component->getState() === $target) {
                            $component->state($replacement);
                            $component->callAfterStateUpdated();
                        }

                        $message = $updatedCount > 0
                            ? ($replacement
                                ? "{$itemLabel} \"{$target}\" dihapus dan {$updatedCount} data dipindahkan ke \"{$replacement}\"."
                                : "{$itemLabel} \"{$target}\" dihapus dan {$updatedCount} data dikosongkan.")
                            : "{$itemLabel} \"{$target}\" berhasil dihapus dari daftar.";

                        Notification::make()
                            ->title($itemLabel . ' berhasil dihapus')
                            ->body($message)
                            ->success()
                            ->send();
                    })
            )
            ->helperText('Pilih atau cari ' . $itemLabelLower . ', klik + untuk menambah, atau ikon tempat sampah untuk menghapus.');
    }

    /**
     * Mengambil daftar opsi kategori/jenis untuk Select dan SelectFilter.
     *
     * @return array<string, string>
     */
    public static function getOptions(string $scope, ?string $current = null): array
    {
        $config = self::getConfig($scope);
        $dbValues = self::fetchDistinctDbValues($config['model'], $config['column']);

        $items = self::mutateStore(function (array $store) use ($scope, $config, $dbValues): array {
            if (! array_key_exists($scope, $store)) {
                $store[$scope] = self::normalizeList(array_merge($config['defaults'], $dbValues));

                return [$store, $store[$scope]];
            }

            $existing = self::normalizeList(is_array($store[$scope]) ? $store[$scope] : []);
            $merged = self::normalizeList(array_merge($existing, $dbValues));

            if ($merged !== $existing) {
                $store[$scope] = $merged;

                return [$store, $merged];
            }

            return [null, $existing];
        });

        if (filled($current)) {
            $items = self::normalizeList(array_merge($items, [trim($current)]));
        }

        if ($items === []) {
            return [];
        }

        return array_combine($items, $items);
    }

    /**
     * Menambahkan kategori/jenis baru ke daftar tersimpan.
     */
    public static function add(string $scope, string $value): string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return '';
        }

        $config = self::getConfig($scope);
        $dbValues = self::fetchDistinctDbValues($config['model'], $config['column']);

        self::mutateStore(function (array $store) use ($scope, $config, $dbValues, $trimmed): array {
            $base = array_key_exists($scope, $store) && is_array($store[$scope])
                ? $store[$scope]
                : array_merge($config['defaults'], $dbValues);

            $store[$scope] = self::normalizeList(array_merge($base, $dbValues, [$trimmed]));

            return [$store, $store[$scope]];
        });

        return $trimmed;
    }

    /**
     * Menghitung jumlah baris pada model yang memakai nilai kategori tertentu.
     */
    public static function countRecords(string $scope, string $category): int
    {
        $config = self::getConfig($scope);
        $model = $config['model'];
        $column = $config['column'];

        if (! Schema::hasColumn((new $model)->getTable(), $column)) {
            return 0;
        }

        return $model::query()->where($column, $category)->count();
    }

    /**
     * Menghapus kategori dari daftar tersimpan serta memperbarui data terkait di database.
     */
    public static function delete(string $scope, string $category, ?string $replacement = null): int
    {
        $config = self::getConfig($scope);
        $model = $config['model'];
        $column = $config['column'];
        $normalizedReplacement = filled($replacement) ? trim((string) $replacement) : null;
        $hasColumn = Schema::hasColumn((new $model)->getTable(), $column);

        $affected = $hasColumn
            ? DB::transaction(function () use ($model, $column, $category, $normalizedReplacement): int {
                return $model::query()
                    ->where($column, $category)
                    ->update([$column => $normalizedReplacement]);
            })
            : 0;

        $dbValues = self::fetchDistinctDbValues($model, $column);

        self::mutateStore(function (array $store) use ($scope, $config, $dbValues, $category, $normalizedReplacement): array {
            $base = array_key_exists($scope, $store) && is_array($store[$scope])
                ? $store[$scope]
                : array_merge($config['defaults'], $dbValues);

            $filtered = array_values(array_filter(
                array_merge($base, $dbValues, $normalizedReplacement ? [$normalizedReplacement] : []),
                fn ($item): bool => is_string($item) && trim($item) !== '' && trim($item) !== $category,
            ));

            $store[$scope] = self::normalizeList($filtered);

            return [$store, $store[$scope]];
        });

        return $affected;
    }

    /**
     * @return array{
     *     model: class-string<\Illuminate\Database\Eloquent\Model>,
     *     column: string,
     *     nullable: bool,
     *     label: string,
     *     item_label: string,
     *     placeholder: string,
     *     defaults: list<string>
     * }
     */
    private static function getConfig(string $scope): array
    {
        if (! isset(self::SCOPES[$scope])) {
            throw new \InvalidArgumentException("Scope kategori [{$scope}] tidak dikenali.");
        }

        return self::SCOPES[$scope];
    }

    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     * @return list<string>
     */
    private static function fetchDistinctDbValues(string $model, string $column): array
    {
        $table = (new $model)->getTable();

        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return [];
        }

        return $model::query()
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->distinct()
            ->pluck($column)
            ->map(fn ($value): string => trim((string) $value))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param  list<mixed>  $items
     * @return list<string>
     */
    private static function normalizeList(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            if (! is_string($item) && ! is_numeric($item)) {
                continue;
            }

            $value = trim((string) $item);
            if ($value !== '' && ! in_array($value, $normalized, true)) {
                $normalized[] = $value;
            }
        }

        natcasesort($normalized);

        return array_values($normalized);
    }

    /**
     * Membaca dan memperbarui file JSON penyimpanan kategori secara atomik dengan file lock.
     *
     * @template T
     * @param  callable(array<string, mixed>): array{0: array<string, mixed>|null, 1: T}  $callback
     * @return T
     */
    private static function mutateStore(callable $callback): mixed
    {
        $path = storage_path('app/filament-categories.json');
        $dir = dirname($path);

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $handle = fopen($path, 'c+');
        if ($handle === false) {
            [, $result] = $callback([]);

            return $result;
        }

        try {
            flock($handle, LOCK_EX);

            $raw = stream_get_contents($handle);
            $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
            $store = is_array($decoded) ? $decoded : [];

            [$updatedStore, $result] = $callback($store);

            if (is_array($updatedStore)) {
                rewind($handle);
                ftruncate($handle, 0);
                fwrite($handle, (string) json_encode($updatedStore, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                fflush($handle);
            }

            return $result;
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }
}
