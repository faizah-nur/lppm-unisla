<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiluarPeriod extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'budget_limit',
        'rkat_code',
        'head_name',
        'coordinator_name',
        'narrative_note',
        'is_locked',
        'locked_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget_limit' => 'decimal:2',
        'is_locked' => 'boolean',
        'locked_at' => 'datetime',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(SiluarSubmission::class, 'period_id');
    }

    public function cashEntries(): HasMany
    {
        return $this->hasMany(SiluarCashEntry::class, 'period_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SiluarDocument::class, 'period_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(SiluarActivityLog::class, 'period_id');
    }

    public function hasFinalDocument(string $kind): bool
    {
        return $this->documents()
            ->where('kind', $kind)
            ->where('status', SiluarDocument::STATUS_DONE)
            ->exists();
    }

    public function hasAnyFinalDocument(): bool
    {
        return $this->documents()
            ->where('status', SiluarDocument::STATUS_DONE)
            ->exists();
    }
}
