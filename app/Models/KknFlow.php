<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KknFlow extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'images' => 'array',
        'documents' => 'array',
        'is_active' => 'boolean',
        'year' => 'integer',
    ];

    /**
     * Ambil daftar alur KKN untuk widget Status Pendaftaran pada tahun yang sedang aktif.
     */
    public static function getActiveRegistrationSummary(): array
    {
        $activeFlows = static::where('is_active', true)
            ->orderBy('year', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $availableYears = $activeFlows->pluck('year')->filter()->unique()->sortDesc()->values();
        $openYear = $activeFlows->where('registration_status', 'Buka')->max('year');
        $currentYear = (int) date('Y');
        $activeYear = $openYear
            ?? ($availableYears->contains($currentYear) ? $currentYear : $availableYears->first());

        $statusFlows = $activeYear
            ? $activeFlows->where('year', (int) $activeYear)->values()
            : collect();

        return [
            'activeYear' => $activeYear,
            'statusFlows' => $statusFlows,
        ];
    }
}
