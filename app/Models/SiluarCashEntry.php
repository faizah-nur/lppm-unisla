<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiluarCashEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'period_id',
        'amount',
        'source',
        'entry_date',
        'reference_no',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'entry_date' => 'date',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(SiluarPeriod::class, 'period_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
