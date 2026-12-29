<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

/**
 * Compresses and resizes uploaded and existing images using Intervention Image v4 to keep storage and page loads fast.
 */
class ImageOptimizerService
{
    /**
     * Aturan ukuran maksimal dan kualitas per folder penyimpanan.
     *
     * @return array<string, array{maxWidth: int, quality: int, toWebp: bool}>
     */
    public static function directoryRules(): array
    {
        return [
            'hero-sliders' => ['maxWidth' => 1600, 'quality' => 78, 'toWebp' => true],
            'informations' => ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true],
            'kkn-news-images' => ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true],
            'kkn-galleries' => ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true],
            'kkn-flow-images' => ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true],
            'event-posters' => ['maxWidth' => 1200, 'quality' => 80, 'toWebp' => true],
            'product-images' => ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true],
            'research-focuses' => ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true],
            'organization-members' => ['maxWidth' => 600, 'quality' => 78, 'toWebp' => true],
            'book-covers' => ['maxWidth' => 600, 'quality' => 78, 'toWebp' => true],
            'journal-covers' => ['maxWidth' => 600, 'quality' => 78, 'toWebp' => true],
            'partner-logos' => ['maxWidth' => 500, 'quality' => 82, 'toWebp' => true],
            'kkn-gallery-categories' => ['maxWidth' => 600, 'quality' => 80, 'toWebp' => true],
            'researchers' => ['maxWidth' => 240, 'quality' => 75, 'toWebp' => true],
            // Template sertifikat dipertahankan JPEG/PNG agar tetap tajam saat dicetak
            'certificate-templates' => ['maxWidth' => 2000, 'quality' => 85, 'toWebp' => false],
        ];
    }

    /**
     * Closure siap pakai untuk Filament FileUpload::saveUploadedFileUsing().
     */
    public static function filamentSaver(string $directory, ?int $maxWidth = null, ?int $quality = null, ?bool $toWebp = null, string $disk = 'public'): \Closure
    {
        $defaults = self::directoryRules()[$directory] ?? ['maxWidth' => 1200, 'quality' => 78, 'toWebp' => true];
        $resolvedWidth = $maxWidth ?? $defaults['maxWidth'];
        $resolvedQuality = $quality ?? $defaults['quality'];
        $resolvedWebp = $toWebp ?? $defaults['toWebp'];

        return static function (TemporaryUploadedFile $file) use ($directory, $resolvedWidth, $resolvedQuality, $resolvedWebp, $disk): string {
            return app(self::class)->storeUploaded(
                $file,
                $directory,
                $resolvedWidth,
                $resolvedQuality,
                $resolvedWebp,
                $disk
            );
        };
    }

    /**
     * Simpan file upload baru dalam versi yang sudah di-resize dan dikompres.
     */
    public function storeUploaded(
        TemporaryUploadedFile $file,
        string $directory,
        int $maxWidth = 1200,
        int $quality = 78,
        bool $toWebp = true,
        string $diskName = 'public'
    ): string {
        $directory = trim($directory, '/');
        $disk = Storage::disk($diskName);

        $originalExt = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');

        if (! extension_loaded('gd') || in_array($originalExt, ['svg', 'gif'], true)) {
            return $file->store($directory, $diskName);
        }

        try {
            $rawBytes = file_get_contents($file->getRealPath());
            if ($rawBytes === false || $rawBytes === '') {
                return $file->store($directory, $diskName);
            }

            $manager = new ImageManager(new Driver);
            $image = $manager->decode($rawBytes);
            $image->scaleDown(width: $maxWidth);

            $canWebp = $toWebp && function_exists('imagewebp');
            if ($canWebp) {
                $encoded = $image->encode(new WebpEncoder(quality: $quality, strip: true));
                $ext = 'webp';
            } elseif ($originalExt === 'png') {
                $encoded = $image->encode(new PngEncoder(strip: true));
                $ext = 'png';
            } else {
                $encoded = $image->encode(new JpegEncoder(quality: $quality, progressive: true, strip: true));
                $ext = 'jpg';
            }

            $filename = $directory.'/'.Str::ulid().'.'.$ext;
            $disk->put($filename, (string) $encoded);

            return $filename;
        } catch (\Throwable $e) {
            Log::warning("ImageOptimizer gagal memproses upload di {$directory}: ".$e->getMessage());

            return $file->store($directory, $diskName);
        }
    }

    /**
     * Kompres file gambar yang sudah ada di tempat (in-place) tanpa mengubah nama/ekstensi file
     * sehingga seluruh path yang tersimpan di database tetap aman dan valid.
     *
     * @return array{optimized: bool, before: int, after: int, width_before?: int, width_after?: int, reason?: string}
     */
    public function optimizeInPlace(string $fullPath, int $maxWidth = 1200, int $quality = 78, bool $dryRun = false): array
    {
        if (! is_file($fullPath)) {
            return ['optimized' => false, 'before' => 0, 'after' => 0, 'reason' => 'not_found'];
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return ['optimized' => false, 'before' => 0, 'after' => 0, 'reason' => 'unsupported_ext'];
        }

        if (! extension_loaded('gd')) {
            return ['optimized' => false, 'before' => filesize($fullPath) ?: 0, 'after' => filesize($fullPath) ?: 0, 'reason' => 'gd_missing'];
        }

        $before = filesize($fullPath) ?: 0;
        if ($before === 0) {
            return ['optimized' => false, 'before' => 0, 'after' => 0, 'reason' => 'empty'];
        }

        try {
            $rawBytes = file_get_contents($fullPath);
            if ($rawBytes === false) {
                return ['optimized' => false, 'before' => $before, 'after' => $before, 'reason' => 'read_failed'];
            }

            $manager = new ImageManager(new Driver);
            $image = $manager->decode($rawBytes);
            $widthBefore = $image->width();
            $image->scaleDown(width: $maxWidth);
            $widthAfter = $image->width();

            $encoder = match ($ext) {
                'webp' => new WebpEncoder(quality: $quality, strip: true),
                'png' => new PngEncoder(strip: true),
                default => new JpegEncoder(quality: $quality, progressive: true, strip: true),
            };

            $encodedBytes = (string) $image->encode($encoder);
            $after = strlen($encodedBytes);

            if ($after >= $before) {
                return [
                    'optimized' => false,
                    'before' => $before,
                    'after' => $before,
                    'width_before' => $widthBefore,
                    'width_after' => $widthAfter,
                    'reason' => 'already_optimal',
                ];
            }

            if (! $dryRun) {
                file_put_contents($fullPath, $encodedBytes);
            }

            return [
                'optimized' => true,
                'before' => $before,
                'after' => $after,
                'width_before' => $widthBefore,
                'width_after' => $widthAfter,
            ];
        } catch (\Throwable $e) {
            Log::warning("ImageOptimizer in-place gagal untuk {$fullPath}: ".$e->getMessage());

            return ['optimized' => false, 'before' => $before, 'after' => $before, 'reason' => $e->getMessage()];
        }
    }
}
