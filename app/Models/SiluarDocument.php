<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiluarDocument extends Model
{
    use HasFactory;

    public const KIND_LETTER = 'letter';

    public const KIND_PROPOSAL = 'proposal';

    public const KIND_LPJ = 'lpj';

    public const KIND_RECEIPT = 'receipt';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_FIX = 'fix';

    public const STATUS_DONE = 'done';

    /** @var array<string, string> */
    public const KIND_OPTIONS = [
        self::KIND_LETTER => 'Surat permohonan RKAT',
        self::KIND_PROPOSAL => 'Proposal kegiatan',
        self::KIND_LPJ => 'Laporan pertanggungjawaban',
        self::KIND_RECEIPT => 'Bukti penerimaan',
    ];

    /** @var array<string, string> */
    public const STATUS_OPTIONS = [
        self::STATUS_DRAFT => 'Draf',
        self::STATUS_VERIFIED => 'Ditinjau dan disetujui',
        self::STATUS_FIX => 'Perlu revisi',
        self::STATUS_DONE => 'Arsip final',
    ];

    protected $fillable = [
        'period_id',
        'submission_id',
        'kind',
        'version',
        'status',
        'snapshot_json',
        'reviewer_note',
        'reviewed_by',
        'archived_at',
        'created_by',
    ];

    protected $casts = [
        'version' => 'integer',
        'snapshot_json' => 'array',
        'archived_at' => 'datetime',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(SiluarPeriod::class, 'period_id');
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(SiluarSubmission::class, 'submission_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function kindLabel(): string
    {
        return self::KIND_OPTIONS[$this->kind] ?? $this->kind;
    }

    public function statusLabel(): string
    {
        return self::STATUS_OPTIONS[$this->status] ?? $this->status;
    }
}
