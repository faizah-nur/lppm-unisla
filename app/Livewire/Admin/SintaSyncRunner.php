<?php

namespace App\Livewire\Admin;

use App\Services\SintaSyncService;
use Livewire\Component;

/**
 * Interactive batch runner for syncing SINTA researchers inside Filament without Jobs/queue workers.
 */
class SintaSyncRunner extends Component
{
    public string $affiliationId = '2093';

    public bool $isRunning = false;

    public bool $isCompleted = false;

    public int $currentPage = 1;

    public int $activePage = 0;

    public int $pageTotal = 0;

    public int $totalSaved = 0;

    public int $totalFailed = 0;

    public array $pendingAuthors = [];

    public string $statusText = 'Siap memulai sinkronisasi langsung dari browser (tanpa queue worker).';

    public ?string $errorMessage = null;

    public function startSync(): void
    {
        $this->reset(['isCompleted', 'errorMessage', 'pendingAuthors', 'totalSaved', 'totalFailed', 'activePage', 'pageTotal']);
        $this->affiliationId = trim($this->affiliationId) !== '' ? trim($this->affiliationId) : '2093';
        $this->currentPage = 1;
        $this->isRunning = true;
        $this->statusText = "Mengambil daftar peneliti SINTA halaman {$this->currentPage}...";
    }

    public function stopSync(): void
    {
        $this->isRunning = false;
        $this->pendingAuthors = [];
        $this->pageTotal = 0;
        $this->statusText = "Sinkronisasi dihentikan. Total berhasil disimpan: {$this->totalSaved}.";
        $this->dispatch('sinta-sync-finished');
    }

    public function processNextStep(SintaSyncService $syncService): void
    {
        if (! $this->isRunning) {
            return;
        }

        // Jika batch peneliti pada halaman saat ini habis, ambil halaman berikutnya
        if (empty($this->pendingAuthors)) {
            try {
                $authors = $syncService->fetchPageAuthors($this->affiliationId, $this->currentPage);
            } catch (\Throwable $e) {
                $this->isRunning = false;
                $this->errorMessage = $e->getMessage();
                $this->statusText = 'Sinkronisasi terhenti karena gagal terhubung ke SINTA.';
                if ($this->totalSaved > 0) {
                    $this->dispatch('sinta-sync-finished');
                }

                return;
            }

            if (empty($authors)) {
                $this->isRunning = false;
                $this->isCompleted = true;
                $this->pageTotal = 0;
                $this->statusText = "Sinkronisasi selesai! Total {$this->totalSaved} peneliti berhasil diperbarui.";
                $this->dispatch('sinta-sync-finished');

                return;
            }

            $this->activePage = $this->currentPage;
            $this->pageTotal = count($authors);
            $this->pendingAuthors = $authors;
            $this->statusText = "Halaman {$this->activePage}: ditemukan {$this->pageTotal} peneliti, mulai memproses...";
            $this->currentPage++;

            return;
        }

        // Proses 3 peneliti per request agar tetap jauh di bawah batas timeout HTTP
        $chunk = array_splice($this->pendingAuthors, 0, 3);
        foreach ($chunk as $author) {
            $ok = $syncService->syncResearcher($author['sinta_id'], $author['name']);
            if ($ok) {
                $this->totalSaved++;
            } else {
                $this->totalFailed++;
            }
        }

        $remaining = count($this->pendingAuthors);
        $done = max(0, $this->pageTotal - $remaining);
        $lastName = end($chunk)['name'] ?? '-';

        if ($remaining > 0) {
            $this->statusText = "Memproses halaman {$this->activePage} ({$done}/{$this->pageTotal}) — terakhir: {$lastName}";
        } else {
            $this->statusText = "Halaman {$this->activePage} selesai ({$this->pageTotal}/{$this->pageTotal}) — lanjut ke halaman {$this->currentPage}...";
        }
    }

    public function render()
    {
        return view('livewire.admin.sinta-sync-runner');
    }
}
