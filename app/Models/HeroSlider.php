<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class HeroSlider extends Model
{
    use HasFactory;

    public const PLACEMENT_HOME = 'home';

    public const PLACEMENT_PROFILE = 'profile';

    protected $fillable = [
        'placement',
        'tagline',
        'title',
        'description',
        'image',
        'btn_text',
        'btn_link',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public static function placementOptions(): array
    {
        return [
            self::PLACEMENT_HOME => 'Halaman Beranda',
            self::PLACEMENT_PROFILE => 'Halaman Profil litbangpemas',
        ];
    }

    public function scopeForPlacement($query, string $placement)
    {
        if (! Schema::hasColumn($this->getTable(), 'placement')) {
            return $placement === self::PLACEMENT_HOME ? $query : $query->whereRaw('1 = 0');
        }

        return $query->where('placement', $placement);
    }

    /**
     * Scope: hanya slider yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: urutkan berdasarkan order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('id', 'asc');
    }
}
