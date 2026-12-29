<?php

namespace App\Console\Commands;

use App\Services\ImageOptimizerService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeImagesCommand extends Command
{
    protected $signature = 'images:optimize
        {--dry-run : Simulasi tanpa menimpa file asli}
        {--folder= : Batasi ke satu subfolder di storage/app/public (contoh: informations)}
        {--include-public : Ikut kompres gambar statis di public/img}';

    protected $description = 'Resize & kompres gambar lama secara in-place agar lebih ringan tanpa mengubah path di database.';

    public function handle(ImageOptimizerService $optimizer): int
    {
        if (! extension_loaded('gd')) {
            $this->error('Ekstensi PHP GD tidak aktif. Aktifkan extension=gd di php.ini terlebih dahulu.');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $onlyFolder = $this->option('folder') ? trim((string) $this->option('folder'), '/') : null;
        $includePublic = (bool) $this->option('include-public');

        if ($dryRun) {
            $this->warn('MODE SIMULASI (--dry-run): tidak ada file yang diubah.');
        }

        $rules = ImageOptimizerService::directoryRules();
        $targets = [];

        $storageRoot = storage_path('app/public');
        foreach ($rules as $folder => $rule) {
            if ($onlyFolder !== null && $folder !== $onlyFolder) {
                continue;
            }
            $dir = $storageRoot.DIRECTORY_SEPARATOR.$folder;
            if (is_dir($dir)) {
                $targets[] = [
                    'label' => "storage/app/public/{$folder}",
                    'path' => $dir,
                    'maxWidth' => $rule['maxWidth'],
                    'quality' => $rule['quality'],
                ];
            }
        }

        if ($includePublic && is_dir(public_path('img'))) {
            $targets[] = [
                'label' => 'public/img',
                'path' => public_path('img'),
                'maxWidth' => 600,
                'quality' => 82,
            ];
        }

        if (empty($targets)) {
            $this->warn('Tidak ada folder gambar yang cocok.');

            return self::SUCCESS;
        }

        $totalFiles = 0;
        $totalOptimized = 0;
        $totalBefore = 0;
        $totalAfter = 0;

        foreach ($targets as $target) {
            $files = collect(File::allFiles($target['path']))
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true))
                ->values();

            if ($files->isEmpty()) {
                continue;
            }

            $folderBefore = 0;
            $folderAfter = 0;
            $folderOptimized = 0;

            foreach ($files as $file) {
                $result = $optimizer->optimizeInPlace(
                    $file->getPathname(),
                    $target['maxWidth'],
                    $target['quality'],
                    $dryRun
                );

                $totalFiles++;
                $folderBefore += $result['before'];
                $folderAfter += $result['after'];

                if ($result['optimized']) {
                    $totalOptimized++;
                    $folderOptimized++;
                }
            }

            $totalBefore += $folderBefore;
            $totalAfter += $folderAfter;

            $savedPct = $folderBefore > 0 ? round((($folderBefore - $folderAfter) / $folderBefore) * 100, 1) : 0;
            $this->line(sprintf(
                '%-44s | %3d/%3d file | %6.2f MB -> %6.2f MB (-%s%%)',
                $target['label'],
                $folderOptimized,
                $files->count(),
                $folderBefore / 1048576,
                $folderAfter / 1048576,
                $savedPct
            ));
        }

        $totalSavedPct = $totalBefore > 0 ? round((($totalBefore - $totalAfter) / $totalBefore) * 100, 1) : 0;
        $this->newLine();
        $this->info(sprintf(
            'Total: %d/%d file %s | %.2f MB -> %.2f MB (hemat %.2f MB / %s%%)',
            $totalOptimized,
            $totalFiles,
            $dryRun ? 'dapat dikompres' : 'dikompres',
            $totalBefore / 1048576,
            $totalAfter / 1048576,
            ($totalBefore - $totalAfter) / 1048576,
            $totalSavedPct
        ));

        return self::SUCCESS;
    }
}
