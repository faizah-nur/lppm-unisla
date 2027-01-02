<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Hash;

class SiluarLoginToken extends Model
{
    use HasFactory;

    public const PURPOSE_ACTIVATE = 'activate';

    public const PURPOSE_RESET_PASSWORD = 'reset_password';

    public const MAX_ATTEMPTS = 5;

    public const EXPIRY_MINUTES = 10;

    public const RESEND_COOLDOWN_SECONDS = 60;

    protected $fillable = [
        'user_id',
        'nidn',
        'email',
        'purpose',
        'code_hash',
        'attempts',
        'expires_at',
        'used_at',
        'ip_address',
    ];

    protected $casts = [
        'attempts' => 'integer',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Buat OTP 6 digit baru dan nonaktifkan token lama untuk NIDN & tujuan yang sama.
     *
     * @return array{token: self, code: string}
     */
    public static function issue(
        string $nidn,
        string $email,
        string $purpose,
        ?int $userId = null,
        ?string $ipAddress = null,
    ): array {
        self::where('nidn', $nidn)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $token = self::create([
            'user_id' => $userId,
            'nidn' => $nidn,
            'email' => mb_strtolower(trim($email)),
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            'ip_address' => $ipAddress,
        ]);

        return ['token' => $token, 'code' => $code];
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isUsable(): bool
    {
        return $this->used_at === null
            && ! $this->isExpired()
            && $this->attempts < self::MAX_ATTEMPTS;
    }

    public function verifyCode(string $code): bool
    {
        if (! $this->isUsable()) {
            return false;
        }

        $this->increment('attempts');

        if (Hash::check(trim($code), $this->code_hash)) {
            $this->update(['used_at' => now()]);

            return true;
        }

        return false;
    }
}
