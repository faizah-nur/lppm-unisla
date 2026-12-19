<?php

namespace App\Console\Commands;

use App\Services\SintaSyncService;
use Illuminate\Console\Command;

class SyncSintaResearchersCommand extends Command
{
    protected $signature = 'sinta:sync {affiliationId=2093 : ID Afiliasi SINTA UNISLA}';

    protected $description = 'Sinkronisasi data peneliti SINTA secara langsung tanpa queue worker';

    public function handle(SintaSyncService $syncService): int
    {
        $affiliationId = (string) $this->argument('affiliationId');
        $this->info("Memulai sinkronisasi SINTA untuk afiliasi {$affiliationId}...");

        $result = $syncService->syncAll($affiliationId, function (int $page, string $name, int $saved): void {
            $this->line("[Hal. {$page}] Tersimpan ({$saved}): {$name}");
        });

        $this->info("Sinkronisasi selesai. Halaman: {$result['pages']}, Diproses: {$result['processed']}, Tersimpan: {$result['saved']}.");

        return self::SUCCESS;
    }
}
