<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN_LPPM = 'admin_lppm';

    public const ROLE_ADMIN_SILUAR = 'admin_siluar';

    public const ROLE_DOSEN = 'dosen';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'email_verified_at',
        'password',
        'role',
        'nidn',
        'faculty',
        'study_program',
        'is_active',
        'identity_checked',
        'must_setup_account',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'identity_checked' => 'boolean',
            'must_setup_account' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function roleOptions(): array
    {
        return [
            self::ROLE_ADMIN_LPPM => 'Admin LPPM',
            self::ROLE_ADMIN_SILUAR => 'Admin SILUAR',
            self::ROLE_DOSEN => 'Dosen',
        ];
    }

    public static function roleColor(?string $role): string
    {
        return match ($role) {
            self::ROLE_ADMIN_LPPM => 'success',
            self::ROLE_ADMIN_SILUAR => 'warning',
            self::ROLE_DOSEN => 'info',
            default => 'gray',
        };
    }

    public function roleLabel(): string
    {
        return self::roleOptions()[$this->role] ?? ucfirst((string) $this->role);
    }

    public function isAdminLppm(): bool
    {
        return $this->role === self::ROLE_ADMIN_LPPM;
    }

    public function isAdminSiluar(): bool
    {
        return $this->role === self::ROLE_ADMIN_SILUAR;
    }

    public function isDosen(): bool
    {
        return $this->role === self::ROLE_DOSEN;
    }

    public function canManageSiluar(): bool
    {
        return $this->is_active && $this->isAdminSiluar();
    }

    public function canViewSiluar(): bool
    {
        return $this->is_active && ($this->isAdminSiluar() || $this->isAdminLppm());
    }

    /**
     * Menentukan otorisasi akses ke masing-masing panel Filament.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return match ($panel->getId()) {
            'admin' => $this->isAdminLppm(),
            'siluar' => $this->isAdminSiluar() || $this->isAdminLppm(),
            default => false,
        };
    }

    public function siluarSubmissions(): HasMany
    {
        return $this->hasMany(SiluarSubmission::class, 'user_id');
    }

    public function siluarLoginTokens(): HasMany
    {
        return $this->hasMany(SiluarLoginToken::class, 'user_id');
    }
}
