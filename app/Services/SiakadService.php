<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Validates UNISLA lecturers across all study programs using a single indexed cache populated via Http::pool().
 */
class SiakadService
{
    protected string $baseUrl;

    protected ?string $apiKey;

    protected int $timeout;

    protected int $cacheTtlHours;

    protected int $partialCacheTtlMinutes;

    protected string $cacheKey;

    /** @var array<string, array{prodi: string, fakultas: string}> */
    protected array $prodiMap;

    public function __construct()
    {
        $this->baseUrl = (string) (config('siakad.url') ?: config('services.siakad.url') ?: 'https://api.unisla.ac.id/open/daftardosen');
        $this->apiKey = config('siakad.key') ?: config('services.siakad.key');
        $this->timeout = max(5, (int) config('siakad.timeout', 12));
        $this->cacheTtlHours = max(1, (int) config('siakad.cache_ttl_hours', 12));
        $this->partialCacheTtlMinutes = max(5, (int) config('siakad.partial_cache_ttl_minutes', 30));
        $this->cacheKey = (string) config('siakad.cache_key', 'siakad_all_dosen_index_v1');

        $configuredProdi = config('siakad.prodi', []);
        $this->prodiMap = is_array($configuredProdi) ? $configuredProdi : [];
    }

    /**
     * Validasi NIDN dosen pada seluruh prodi UNISLA (atau prodi tertentu jika diberikan).
     *
     * @return array{status: bool|string, nidn?: string, nama: ?string, fakultas?: string, prodi?: string, kode_prodi?: string, message: string}
     */
    public function validateDosen(string $nidn, ?string $kodeProdi = null): array
    {
        $cleanNidn = trim($nidn);
        if ($cleanNidn === '') {
            return [
                'status' => false,
                'nama' => null,
                'message' => 'Masukkan NIDN atau ID resmi terlebih dahulu.',
            ];
        }

        try {
            $index = $this->getAllDosenIndex();
        } catch (\Throwable $e) {
            Log::error('Siakad API Error: '.$e->getMessage());

            return [
                'status' => 'error',
                'nama' => null,
                'message' => 'Gagal memverifikasi NIDN. Pastikan koneksi internet stabil atau coba beberapa saat lagi.',
            ];
        }

        $dosen = $index[$cleanNidn] ?? null;

        if ($dosen !== null && ($kodeProdi === null || $kodeProdi === '' || ($dosen['kode_prodi'] ?? null) === $kodeProdi)) {
            return [
                'status' => true,
                'nidn' => $dosen['nidn'],
                'nama' => $dosen['nama'],
                'fakultas' => $dosen['fakultas'] ?? '',
                'prodi' => $dosen['prodi'] ?? '',
                'kode_prodi' => $dosen['kode_prodi'] ?? '',
                'message' => 'Dosen ditemukan.',
            ];
        }

        return [
            'status' => false,
            'nama' => null,
            'message' => 'NIDN tidak terdaftar di SIAKAD Unisla.',
        ];
    }

    /**
     * Ambil seluruh dosen lintas prodi dari cache terindeks (by NIDN).
     *
     * @return array<string, array{nidn: string, nama: string, fakultas: string, prodi: string, kode_prodi: string}>
     */
    public function getAllDosenIndex(bool $forceRefresh = false): array
    {
        if (! $forceRefresh) {
            $cached = Cache::get($this->cacheKey);
            if (is_array($cached) && ! empty($cached)) {
                return $cached;
            }
        }

        $fetched = $this->fetchAllProdiPool();

        if ($fetched['success_prodi'] === 0 || empty($fetched['index'])) {
            throw new \RuntimeException('Tidak ada data dosen yang berhasil diambil dari API SIAKAD.');
        }

        $ttl = $fetched['failed_prodi'] === 0
            ? now()->addHours($this->cacheTtlHours)
            : now()->addMinutes($this->partialCacheTtlMinutes);

        Cache::put($this->cacheKey, $fetched['index'], $ttl);

        return $fetched['index'];
    }

    /**
     * Paksa perbarui cache gabungan seluruh prodi dan kembalikan ringkasan hasilnya.
     *
     * @return array{total_prodi: int, success_prodi: int, failed_prodi: int, failed_codes: list<string>, total_dosen: int}
     */
    public function refreshCache(): array
    {
        $fetched = $this->fetchAllProdiPool();

        if ($fetched['success_prodi'] === 0 || empty($fetched['index'])) {
            throw new \RuntimeException('Gagal memperbarui cache SIAKAD: seluruh request prodi gagal.');
        }

        $ttl = $fetched['failed_prodi'] === 0
            ? now()->addHours($this->cacheTtlHours)
            : now()->addMinutes($this->partialCacheTtlMinutes);

        Cache::put($this->cacheKey, $fetched['index'], $ttl);

        return [
            'total_prodi' => count($this->prodiMap),
            'success_prodi' => $fetched['success_prodi'],
            'failed_prodi' => $fetched['failed_prodi'],
            'failed_codes' => $fetched['failed_codes'],
            'total_dosen' => count($fetched['index']),
        ];
    }

    public function clearCache(): void
    {
        Cache::forget($this->cacheKey);
    }

    /**
     * Tembak API daftardosen untuk seluruh kode prodi secara paralel menggunakan Http::pool()
     * dengan metode GET + JSON body {"kodeprodi": "..."}.
     *
     * @return array{index: array<string, array{nidn: string, nama: string, fakultas: string, prodi: string, kode_prodi: string}>, success_prodi: int, failed_prodi: int, failed_codes: list<string>}
     */
    protected function fetchAllProdiPool(): array
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if (! empty($this->apiKey)) {
            $headers['x-api-key'] = $this->apiKey;
        }

        $codes = array_keys($this->prodiMap);
        if (empty($codes)) {
            return [
                'index' => [],
                'success_prodi' => 0,
                'failed_prodi' => 0,
                'failed_codes' => [],
            ];
        }

        $responses = Http::pool(function (Pool $pool) use ($codes, $headers) {
            $requests = [];
            foreach ($codes as $kodeProdi) {
                $payload = json_encode(['kodeprodi' => (string) $kodeProdi]);
                $requests[$kodeProdi] = $pool->as((string) $kodeProdi)
                    ->timeout($this->timeout)
                    ->withoutVerifying()
                    ->withHeaders($headers)
                    ->withBody((string) $payload, 'application/json')
                    ->get($this->baseUrl);
            }

            return $requests;
        });

        $index = [];
        $successProdi = 0;
        $failedProdi = 0;
        $failedCodes = [];

        foreach ($codes as $kodeProdi) {
            $kodeStr = (string) $kodeProdi;
            $response = $responses[$kodeStr] ?? null;

            if (! $response instanceof Response || ! $response->successful()) {
                $failedProdi++;
                $failedCodes[] = $kodeStr;
                Log::warning("Siakad API gagal untuk kodeprodi {$kodeStr}", [
                    'status' => $response instanceof Response ? $response->status() : 'exception',
                    'error' => $response instanceof \Throwable ? $response->getMessage() : null,
                ]);
                continue;
            }

            $data = $response->json();
            if (! is_array($data)) {
                $failedProdi++;
                $failedCodes[] = $kodeStr;
                Log::warning("Siakad API mengembalikan JSON tidak valid untuk kodeprodi {$kodeStr}");
                continue;
            }

            $statusVal = $data['status'] ?? null;
            if (is_numeric($statusVal) && (int) $statusVal >= 400) {
                $failedProdi++;
                $failedCodes[] = $kodeStr;
                Log::warning("Siakad API status {$statusVal} untuk kodeprodi {$kodeStr}: ".($data['message'] ?? ''));
                continue;
            }

            $dosenList = $data['data'] ?? null;
            if (! is_array($dosenList)) {
                $failedProdi++;
                $failedCodes[] = $kodeStr;
                Log::warning("Siakad API field data bukan array untuk kodeprodi {$kodeStr}");
                continue;
            }

            $successProdi++;
            $meta = $this->prodiMap[$kodeProdi] ?? ['prodi' => '', 'fakultas' => ''];

            foreach ($dosenList as $dosen) {
                if (! is_array($dosen)) {
                    continue;
                }

                $dosenNidn = trim((string) ($dosen['NIDN'] ?? $dosen['nidn'] ?? ''));
                if ($dosenNidn === '') {
                    continue;
                }

                // Jangan timpa jika NIDN sudah terindeks pada prodi utama sebelumnya
                if (isset($index[$dosenNidn])) {
                    continue;
                }

                $gelarDepan = trim((string) ($dosen['GELAR_DEPAN'] ?? $dosen['gelar_depan'] ?? ''));
                $gelarBelakang = trim((string) ($dosen['GELAR_BELAKANG'] ?? $dosen['gelar_belakang'] ?? ''));
                $rawName = trim((string) preg_replace('/\s+/', ' ', (string) ($dosen['NAMA'] ?? $dosen['nama'] ?? '')));

                if ($rawName === '') {
                    continue;
                }

                $fullName = trim(
                    ($gelarDepan !== '' ? $gelarDepan.' ' : '')
                    .$rawName
                    .($gelarBelakang !== '' ? ', '.$gelarBelakang : '')
                );

                $fakultas = trim((string) ($dosen['FAKULTAS'] ?? $dosen['NAMA_FAKULTAS'] ?? $dosen['fakultas'] ?? '')) ?: ($meta['fakultas'] ?? '');
                $prodi = trim((string) ($dosen['PRODI'] ?? $dosen['NAMA_PRODI'] ?? $dosen['PROGRAM_STUDI'] ?? $dosen['prodi'] ?? '')) ?: ($meta['prodi'] ?? '');

                $index[$dosenNidn] = [
                    'nidn' => $dosenNidn,
                    'nama' => $fullName,
                    'fakultas' => $fakultas,
                    'prodi' => $prodi,
                    'kode_prodi' => $kodeStr,
                ];
            }
        }

        return [
            'index' => $index,
            'success_prodi' => $successProdi,
            'failed_prodi' => $failedProdi,
            'failed_codes' => $failedCodes,
        ];
    }
}
