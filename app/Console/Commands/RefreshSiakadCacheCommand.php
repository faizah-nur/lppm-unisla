<?php

namespace App\Console\Commands;

use App\Services\SiakadService;
use Illuminate\Console\Command;

class RefreshSiakadCacheCommand extends Command
{
    protected $signature = 'siakad:refresh-cache {--clear : Hanya hapus cache tanpa mengambil ulang data}';

    protected $description = 'Perbarui cache gabungan seluruh dosen lintas prodi dari API SIAKAD UNISLA.';

    public function handle(SiakadService $siakad): int
    {
        if ($this->option('clear')) {
            $siakad->clearCache();
            $this->info('Cache dosen SIAKAD berhasil dihapus.');

            return self::SUCCESS;
        }

        $this->info('Mengambil data dosen dari seluruh prodi UNISLA secara paralel...');

        try {
            $summary = $siakad->refreshCache();
        } catch (\Throwable $e) {
            $this->error('Gagal memperbarui cache SIAKAD: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Selesai! Prodi berhasil: {$summary['success_prodi']}/{$summary['total_prodi']}");
        $this->info("Total dosen unik terindeks (memiliki NIDN): {$summary['total_dosen']}");

        if ($summary['failed_prodi'] > 0) {
            $this->warn('Kode prodi yang gagal: '.implode(', ', $summary['failed_codes']));
        }

        return self::SUCCESS;
    }
}
