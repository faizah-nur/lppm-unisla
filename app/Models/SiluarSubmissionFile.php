<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiluarSubmissionFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'kind',
        'disk',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SiluarSubmission::class, 'submission_id');
    }

    public function kindLabel(): string
    {
        return SiluarSubmission::REQUIRED_FILE_KINDS[$this->kind] ?? $this->kind;
    }
}
