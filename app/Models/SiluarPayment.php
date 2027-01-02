<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiluarPayment extends Model
{
    use HasFactory;

    public const METHOD_TRANSFER = 'Transfer';

    public const METHOD_CASH = 'Tunai';

    /** @var list<string> */
    public const METHOD_OPTIONS = [
        self::METHOD_TRANSFER,
        self::METHOD_CASH,
    ];

    protected $fillable = [
        'submission_id',
        'amount',
        'payment_date',
        'reference_no',
        'method',
        'proof_disk',
        'proof_path',
        'note',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SiluarSubmission::class, 'submission_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
