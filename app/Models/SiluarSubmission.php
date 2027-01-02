<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiluarSubmission extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_REVIEW = 'review';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_FIX = 'fix';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_PART = 'part';

    public const STATUS_PAID = 'paid';

    public const STATUS_DONE = 'done';

    /** @var array<string, string> */
    public const STATUS_OPTIONS = [
        self::STATUS_DRAFT => 'Draf',
        self::STATUS_REVIEW => 'Diajukan',
        self::STATUS_VERIFIED => 'Terverifikasi',
        self::STATUS_FIX => 'Perlu perbaikan',
        self::STATUS_APPROVED => 'Disetujui',
        self::STATUS_REJECTED => 'Ditolak',
        self::STATUS_PART => 'Dibayar sebagian',
        self::STATUS_PAID => 'Dibayarkan',
        self::STATUS_DONE => 'Selesai',
    ];

    /** @var array<int, string> */
    public const VERIFICATION_ASPECTS = [
        1 => 'Identitas dan afiliasi dosen',
        2 => 'Periode terbit artikel',
        3 => 'Kesesuaian artikel dengan jurnal',
        4 => 'Posisi dan afiliasi penulis',
        5 => 'Akreditasi atau indeks jurnal',
        6 => 'Keabsahan invoice',
        7 => 'Kesesuaian bukti pembayaran',
        8 => 'Kewajaran nominal penggantian',
        9 => 'Pemeriksaan klaim ganda',
        10 => 'Kelengkapan dokumen',
    ];

    /** @var array<string, string> */
    public const REQUIRED_FILE_KINDS = [
        'artikel_terbit' => 'Artikel terbit',
        'bukti_indeks' => 'Bukti indeks',
        'invoice' => 'Invoice',
        'bukti_pembayaran' => 'Bukti pembayaran',
    ];

    /** @var list<string> */
    public const PUBLICATION_KINDS = [
        'Jurnal Penelitian',
        'Jurnal Pengabdian',
        'Prosiding',
    ];

    protected $fillable = [
        'ticket_code',
        'period_id',
        'user_id',
        'category_id',
        'nama',
        'nidn',
        'fakultas',
        'prodi',
        'jenis_luaran',
        'judul',
        'nama_jurnal',
        'tanggal_terbit',
        'penulis',
        'no_invoice',
        'doi',
        'url_publikasi',
        'biaya_aktual',
        'nominal_dimohon',
        'nominal_disetujui',
        'status',
        'catatan',
        'submitted_at',
        'approved_at',
        'confirmed_at',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'biaya_aktual' => 'decimal:2',
        'nominal_dimohon' => 'decimal:2',
        'nominal_disetujui' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'confirmed_at' => 'datetime',
    ];

    public static function statusColor(?string $status): string
    {
        return match ($status) {
            self::STATUS_DRAFT => 'gray',
            self::STATUS_REVIEW => 'info',
            self::STATUS_VERIFIED => 'primary',
            self::STATUS_FIX => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_REJECTED => 'danger',
            self::STATUS_PART => 'warning',
            self::STATUS_PAID => 'info',
            self::STATUS_DONE => 'success',
            default => 'gray',
        };
    }

    public function statusLabel(): string
    {
        return self::STATUS_OPTIONS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(SiluarPeriod::class, 'period_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(SiluarCategory::class, 'category_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(SiluarSubmissionFile::class, 'submission_id');
    }

    public function checks(): HasMany
    {
        return $this->hasMany(SiluarSubmissionCheck::class, 'submission_id')->orderBy('aspect_number');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SiluarPayment::class, 'submission_id')->orderBy('payment_date');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(SiluarDocument::class, 'submission_id');
    }

    public function paidAmount(): float
    {
        if ($this->relationLoaded('payments')) {
            return (float) $this->payments->sum('amount');
        }

        return (float) $this->payments()->sum('amount');
    }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->nominal_disetujui - $this->paidAmount());
    }

    public function isPendingDecision(): bool
    {
        return in_array($this->status, [
            self::STATUS_REVIEW,
            self::STATUS_VERIFIED,
            self::STATUS_FIX,
        ], true);
    }

    public function isEditableByDosen(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_FIX], true)
            && ! ($this->period?->is_locked ?? false);
    }

    public static function generateTicketCode(SiluarPeriod $period): string
    {
        $year = $period->end_date?->format('Y') ?? now()->format('Y');
        $prefix = "SLR-{$year}-";

        $last = static::withTrashed()
            ->where('ticket_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('ticket_code');

        $nextNum = 1;
        if (is_string($last) && str_starts_with($last, $prefix)) {
            $nextNum = ((int) substr($last, strlen($prefix))) + 1;
        }

        return $prefix.str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
    }
}
