<?php

namespace App\Services;

use App\Helpers\SintaHelper;
use App\Models\SintaResearcher;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Alignment;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

/**
 * Synchronous and chunk-friendly SINTA researcher synchronization service (no queue worker required).
 */
class SintaSyncService
{
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

    private const AVATAR_SIZE = 200;

    private const AVATAR_QUALITY = 72;

    private const MAX_RAW_FALLBACK_BYTES = 512000;

    /**
     * Ambil daftar peneliti dari 1 halaman afiliasi SINTA.
     *
     * @return list<array{sinta_id: string, name: string, profile_url: string}>
     */
    public function fetchPageAuthors(string $affiliationId, int $page): array
    {
        $url = "https://sinta.kemdiktisaintek.go.id/affiliations/authors/{$affiliationId}?page={$page}";

        $response = Http::withHeaders([
            'User-Agent' => self::USER_AGENT,
        ])->timeout(30)->get($url);

        if (! $response->successful()) {
            throw new \RuntimeException('Gagal mengakses SINTA (HTTP '.$response->status().') pada halaman '.$page.'.');
        }

        $dom = new \DOMDocument;
        @$dom->loadHTML($response->body());
        $xpath = new \DOMXPath($dom);

        $authorNodes = $xpath->query("//div[contains(@class, 'content')]//a");
        if (! $authorNodes || $authorNodes->length === 0) {
            return [];
        }

        $authors = [];
        $seen = [];

        foreach ($authorNodes as $node) {
            $profileUrl = $node->getAttribute('href');
            $name = SintaHelper::cleanString($node->textContent);

            if (preg_match('/profile\/(\d+)/', $profileUrl, $matches)) {
                $sintaId = $matches[1];
                if (! isset($seen[$sintaId])) {
                    $seen[$sintaId] = true;
                    $authors[] = [
                        'sinta_id' => $sintaId,
                        'name' => $name,
                        'profile_url' => $profileUrl,
                    ];
                }
            }
        }

        return $authors;
    }

    /**
     * Sinkronkan 1 profil peneliti SINTA berdasarkan SINTA ID.
     */
    public function syncResearcher(string $sintaId, string $fallbackName = '', string $affiliationName = 'Universitas Islam Lamongan'): bool
    {
        $profileUrl = "https://sinta.kemdiktisaintek.go.id/authors/profile/{$sintaId}";

        try {
            $response = Http::withHeaders([
                'User-Agent' => self::USER_AGENT,
            ])->timeout(30)->get($profileUrl);

            if (! $response->successful()) {
                return false;
            }

            $dom = new \DOMDocument;
            @$dom->loadHTML($response->body());
            $xpath = new \DOMXPath($dom);

            $nameNode = $xpath->query("//div[contains(@class, 'nama')]")->item(0);
            $name = $nameNode ? SintaHelper::cleanString($nameNode->textContent) : $fallbackName;

            $prodi = null;
            $prodiNode = $xpath->query("//div[contains(@class, 'meta-profile')]")->item(0);
            if ($prodiNode) {
                $metaText = SintaHelper::cleanString($prodiNode->textContent);
                if (preg_match('/(S\d\s*-\s*[a-zA-Z\s]+)/i', $metaText, $matches)) {
                    $prodi = trim($matches[1]);
                    $prodi = str_ireplace('SINTA ID', '', $prodi);
                    $prodi = SintaHelper::cleanString($prodi);
                }
            }

            $imageUrl = $this->resolveProfileImage($xpath, $sintaId, $name);

            $sintaScore3Yr = 0;
            $sintaScoreOverall = 0;
            $scopusHindex = 0;
            $gsHindex = 0;
            $sintaHindex = 0;

            $statsNodes = $xpath->query("//div[contains(@class, 'pr-num')]");
            foreach ($statsNodes as $statNode) {
                $parent = $statNode->parentNode;
                $label = strtolower($parent->textContent);
                $number = SintaHelper::parseNumber($statNode->textContent);

                if (str_contains($label, 'sinta score overall')) {
                    $sintaScoreOverall = $number;
                }
                if (str_contains($label, 'sinta score 3yr')) {
                    $sintaScore3Yr = $number;
                }
            }

            $rows = $xpath->query('//table//tr');
            foreach ($rows as $row) {
                $cells = $xpath->query('td', $row);
                if ($cells->length >= 3) {
                    $label = strtolower(SintaHelper::cleanString($cells->item(0)->textContent));
                    if ($label === 'h-index') {
                        $scopusHindex = SintaHelper::parseNumber($cells->item(1)->textContent);
                        $gsHindex = SintaHelper::parseNumber($cells->item(2)->textContent);
                    }
                }
            }

            SintaResearcher::updateOrCreate(
                ['sinta_id' => $sintaId],
                [
                    'name' => $name,
                    'study_program' => $prodi,
                    'affiliation' => $affiliationName,
                    'sinta_score_overall' => $sintaScoreOverall,
                    'sinta_score_3yr' => $sintaScore3Yr,
                    'scopus_hindex' => $scopusHindex,
                    'gs_hindex' => $gsHindex,
                    'sinta_hindex' => $sintaHindex,
                    'image_url' => $imageUrl,
                    'profile_url' => $profileUrl,
                    'last_synced_at' => now(),
                ]
            );

            return true;
        } catch (\Throwable $e) {
            Log::error("Gagal mengambil profil SINTA {$sintaId}: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Sinkronisasi penuh untuk dijalankan lewat CLI Artisan / Cron tanpa queue worker.
     */
    public function syncAll(string $affiliationId = '2093', ?callable $onProgress = null): array
    {
        $page = 1;
        $totalProcessed = 0;
        $totalSaved = 0;

        while (true) {
            try {
                $authors = $this->fetchPageAuthors($affiliationId, $page);
            } catch (\Throwable $e) {
                Log::error("Error SINTA halaman {$page}: ".$e->getMessage());
                break;
            }

            if (empty($authors)) {
                break;
            }

            foreach ($authors as $author) {
                $totalProcessed++;
                if ($this->syncResearcher($author['sinta_id'], $author['name'])) {
                    $totalSaved++;
                }

                if ($onProgress) {
                    $onProgress($page, $author['name'], $totalSaved);
                }
            }

            $page++;
        }

        return [
            'pages' => $page - 1,
            'processed' => $totalProcessed,
            'saved' => $totalSaved,
        ];
    }

    protected function resolveProfileImage(\DOMXPath $xpath, string $sintaId, string $name): ?string
    {
        $imageUrl = null;
        $imageNode = $xpath->query(
            "//img[contains(@class, 'img-thumbnail') and @alt='avatar']"
            ." | //img[contains(@class, 'round-corner') and contains(@src, 'scholar.googleusercontent.com')]"
            ." | //div[contains(@class, 'profile-picture')]//img"
            ." | //div[contains(@class, 'img-profile')]//img"
            ." | //img[@alt='avatar']"
        )->item(0);

        if ($imageNode) {
            $rawImageUrl = trim($imageNode->getAttribute('src'));

            if ($rawImageUrl && str_starts_with($rawImageUrl, '/')) {
                $rawImageUrl = 'https://sinta.kemdiktisaintek.go.id'.$rawImageUrl;
            }

            if ($rawImageUrl && ! $this->isPlaceholderAvatarUrl($rawImageUrl)) {
                $imageUrl = $this->downloadAndCompressAvatar($rawImageUrl, $sintaId);
            }
        }

        if (! $imageUrl && $name) {
            $initials = urlencode(collect(explode(' ', $name))->map(fn ($segment) => mb_substr($segment, 0, 1))->take(2)->implode(''));
            $imageUrl = "https://ui-avatars.com/api/?name={$initials}&background=10b981&color=fff&size=256&bold=true";
        }

        return $imageUrl;
    }

    protected function isPlaceholderAvatarUrl(string $url): bool
    {
        $lower = strtolower($url);

        return str_contains($lower, 'author-small.png')
            || str_contains($lower, 'default-avatar')
            || str_contains($lower, 'no-image');
    }

    protected function downloadAndCompressAvatar(string $rawImageUrl, string $sintaId): ?string
    {
        try {
            $imgResponse = Http::withHeaders([
                'User-Agent' => self::USER_AGENT,
                'Referer' => 'https://sinta.kemdiktisaintek.go.id/',
            ])->timeout(15)->get($rawImageUrl);

            $contentType = strtolower((string) $imgResponse->header('Content-Type'));
            $rawBytes = $imgResponse->body();

            if (! $imgResponse->successful() || $rawBytes === '' || ! str_starts_with($contentType, 'image/')) {
                return null;
            }

            $disk = Storage::disk('public');
            $safeId = preg_replace('/[^a-zA-Z0-9_-]/', '', $sintaId) ?: $sintaId;

            if (extension_loaded('gd')) {
                try {
                    $manager = new ImageManager(new Driver);
                    $image = $manager->decode($rawBytes);
                    $image->coverDown(self::AVATAR_SIZE, self::AVATAR_SIZE, Alignment::CENTER);

                    if (function_exists('imagewebp')) {
                        $encoded = $image->encode(new WebpEncoder(quality: self::AVATAR_QUALITY, strip: true));
                        $filename = "researchers/{$safeId}.webp";
                        $altFilename = "researchers/{$safeId}.jpg";
                    } else {
                        $encoded = $image->encode(new JpegEncoder(quality: self::AVATAR_QUALITY, strip: true));
                        $filename = "researchers/{$safeId}.jpg";
                        $altFilename = "researchers/{$safeId}.webp";
                    }

                    $disk->put($filename, (string) $encoded);
                    if ($disk->exists($altFilename)) {
                        $disk->delete($altFilename);
                    }

                    return $filename;
                } catch (\Throwable $e) {
                    Log::warning("Gagal mengompres foto SINTA ID {$sintaId}: ".$e->getMessage());
                }
            }

            // Fallback aman jika ekstensi GD tidak tersedia (batasi ukuran file mentah)
            if (strlen($rawBytes) <= self::MAX_RAW_FALLBACK_BYTES) {
                $ext = match (true) {
                    str_contains($contentType, 'webp') => 'webp',
                    str_contains($contentType, 'png') => 'png',
                    default => 'jpg',
                };
                $filename = "researchers/{$safeId}.{$ext}";
                $disk->put($filename, $rawBytes);

                return $filename;
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning("Error saat mengunduh foto ID {$sintaId}: ".$e->getMessage());

            return null;
        }
    }
}
