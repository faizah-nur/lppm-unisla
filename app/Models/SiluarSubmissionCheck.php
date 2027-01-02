<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiluarSubmissionCheck extends Model
{
    use HasFactory;

    public const RESULT_PASS = 'Lolos';

    public const RESULT_FIX = 'Perbaikan';

    public const RESULT_REJECT = 'Tolak';

    /** @var list<string> */
    public const RESULT_OPTIONS = [
        self::RESULT_PASS,
        self::RESULT_FIX,
        self::RESULT_REJECT,
    ];

    protected $fillable = [
        'submission_id',
        'checked_by',
        'aspect_number',
        'aspect_label',
        'result',
        'note',
    ];

    protected $casts = [
        'aspect_number' => 'integer',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SiluarSubmission::class, 'submission_id');
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
