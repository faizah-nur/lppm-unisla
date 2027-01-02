<?php

namespace App\Services;

use App\Models\SiluarActivityLog;
use App\Models\SiluarCashEntry;
use App\Models\SiluarDocument;
use App\Models\SiluarPayment;
use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use App\Models\SiluarSubmissionCheck;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Pusat aturan bisnis SILUAR (mengikuti guardrail dari SILUAR UNISLA).
 */
class SiluarWorkflowService
{
    public function normalizeText(?string $value): string
    {
        return preg_replace('/\s+/', '', mb_strtolower(trim((string) $value))) ?? '';
    }

    public function normalizeDoi(?string $value): string
    {
        $clean = mb_strtolower(trim((string) $value));
        $clean = preg_replace('#^https?://(dx\.)?doi\.org/#', '', $clean) ?? $clean;

        return preg_replace('/\s+/', '', $clean) ?? '';
    }

    /**
     * Cek potensi klaim ganda berdasarkan DOI atau kombinasi Judul + Nama Jurnal
     * pada pengajuan lain selain status draft & rejected.
     */
    public function hasDuplicateClaim(
        string $judul,
        ?string $namaJurnal = null,
        ?string $doi = null,
        ?int $ignoreSubmissionId = null,
    ): bool {
        $normDoi = $this->normalizeDoi($doi);
        $normTitle = $this->normalizeText($judul);
        $normJournal = $this->normalizeText($namaJurnal);

        $candidates = SiluarSubmission::query()
            ->whereNotIn('status', [SiluarSubmission::STATUS_DRAFT, SiluarSubmission::STATUS_REJECTED])
            ->when($ignoreSubmissionId !== null, fn ($q) => $q->whereKeyNot($ignoreSubmissionId))
            ->get(['id', 'judul', 'nama_jurnal', 'doi']);

        foreach ($candidates as $candidate) {
            if ($normDoi !== '' && $this->normalizeDoi($candidate->doi) === $normDoi) {
                return true;
            }

            if (
                $normTitle !== ''
                && $normJournal !== ''
                && $this->normalizeText($candidate->judul) === $normTitle
                && $this->normalizeText($candidate->nama_jurnal) === $normJournal
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Hitung ringkasan keuangan & status pengajuan pada satu periode.
     *
     * @return array{approved: float, cash: float, spent: float, balance: float, left: float, pending: int, approved_count: int}
     */
    public function calculatePeriodTotals(SiluarPeriod $period): array
    {
        $submissions = $period->submissions()->with('payments')->get();
        $approved = (float) $submissions->sum('nominal_disetujui');
        $spent = (float) $submissions->sum(fn (SiluarSubmission $row) => $row->paidAmount());
        $cash = (float) $period->cashEntries()->sum('amount');
        $pending = $submissions->filter(fn (SiluarSubmission $row) => $row->isPendingDecision())->count();
        $approvedCount = $submissions->filter(fn (SiluarSubmission $row) => (float) $row->nominal_disetujui > 0)->count();

        return [
            'approved' => $approved,
            'cash' => $cash,
            'spent' => $spent,
            'balance' => $cash - $spent,
            'left' => (float) $period->budget_limit - $approved,
            'pending' => $pending,
            'approved_count' => $approvedCount,
        ];
    }

    /**
     * Formula batas maksimum nominal disetujui:
     * min(nominal_dimohon, biaya_aktual, plafon_kategori, sisa_pagu + nominal_disetujui_sebelumnya).
     */
    public function maxAllowedAmount(SiluarSubmission $submission): float
    {
        $period = $submission->period;
        $totals = $this->calculatePeriodTotals($period);
        $categoryCap = (float) ($submission->category?->default_cap ?? 0);

        $limits = [
            (float) $submission->nominal_dimohon,
            (float) $submission->biaya_aktual,
            max(0, $totals['left'] + (float) $submission->nominal_disetujui),
        ];

        if ($categoryCap > 0) {
            $limits[] = $categoryCap;
        }

        return max(0, min($limits));
    }

    public function isReadyToPay(SiluarPeriod $period): bool
    {
        return $period->hasFinalDocument(SiluarDocument::KIND_LETTER)
            && $period->hasFinalDocument(SiluarDocument::KIND_PROPOSAL);
    }

    public function isReadyForLpj(SiluarPeriod $period): bool
    {
        if (! $this->isReadyToPay($period)) {
            return false;
        }

        $approvedRows = $period->submissions()
            ->where('nominal_disetujui', '>', 0)
            ->with('payments')
            ->get();

        if ($approvedRows->isEmpty()) {
            return false;
        }

        $allConfirmed = $approvedRows->every(fn (SiluarSubmission $row) => $row->confirmed_at !== null);
        $totals = $this->calculatePeriodTotals($period);

        return $allConfirmed && abs($totals['spent'] - $totals['approved']) < 0.01;
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function canLockPeriod(SiluarPeriod $period): array
    {
        if ($period->is_locked) {
            return ['ok' => false, 'message' => 'Periode sudah terkunci.'];
        }

        $totals = $this->calculatePeriodTotals($period);

        if ($totals['pending'] > 0) {
            return [
                'ok' => false,
                'message' => "Selesaikan {$totals['pending']} pengajuan yang belum memiliki keputusan akhir.",
            ];
        }

        if ($totals['approved_count'] === 0) {
            return [
                'ok' => false,
                'message' => 'Setujui sekurangnya satu pengajuan sebelum menutup seleksi.',
            ];
        }

        return ['ok' => true, 'message' => 'Periode siap ditutup.'];
    }

    public function lockPeriod(SiluarPeriod $period, User $actor): void
    {
        $check = $this->canLockPeriod($period);
        if (! $check['ok']) {
            throw new InvalidArgumentException($check['message']);
        }

        $period->update([
            'is_locked' => true,
            'locked_at' => now(),
        ]);

        $this->logActivity($actor, 'lock_period', 'Seleksi ditutup untuk periode '.$period->name, $period);
    }

    public function reopenPeriod(SiluarPeriod $period, User $actor, string $reason): void
    {
        if (trim($reason) === '') {
            throw new InvalidArgumentException('Alasan pembukaan kembali wajib diisi.');
        }

        $totals = $this->calculatePeriodTotals($period);
        if ($period->hasAnyFinalDocument() || $totals['spent'] > 0) {
            throw new InvalidArgumentException('Arsip final atau pencairan sudah tercatat. Periode tidak dapat dibuka kembali.');
        }

        DB::transaction(function () use ($period, $actor, $reason): void {
            $period->update([
                'is_locked' => false,
                'locked_at' => null,
            ]);

            $period->documents()
                ->where('status', '!=', SiluarDocument::STATUS_DONE)
                ->update(['status' => SiluarDocument::STATUS_FIX, 'reviewer_note' => trim($reason)]);

            $this->logActivity($actor, 'reopen_period', 'Seleksi dibuka kembali: '.trim($reason), $period);
        });
    }

    /**
     * Simpan hasil pemeriksaan 10 aspek dan tentukan status pengajuan otomatis.
     *
     * @param  array<int, array{result: string, note?: ?string}>  $checks  Index 1..10
     */
    public function saveVerificationChecks(SiluarSubmission $submission, User $checker, array $checks): SiluarSubmission
    {
        $hasReject = false;
        $hasFix = false;
        $notes = [];

        foreach (SiluarSubmission::VERIFICATION_ASPECTS as $number => $label) {
            $entry = $checks[$number] ?? null;
            $result = (string) ($entry['result'] ?? '');
            $note = trim((string) ($entry['note'] ?? ''));

            if (! in_array($result, SiluarSubmissionCheck::RESULT_OPTIONS, true)) {
                throw new InvalidArgumentException("Pilih hasil untuk aspek {$number}. {$label}.");
            }

            if ($result !== SiluarSubmissionCheck::RESULT_PASS && $note === '') {
                throw new InvalidArgumentException("Catatan wajib diisi untuk aspek {$number}. {$label}.");
            }

            if ($result === SiluarSubmissionCheck::RESULT_REJECT) {
                $hasReject = true;
            } elseif ($result === SiluarSubmissionCheck::RESULT_FIX) {
                $hasFix = true;
            }

            if ($note !== '') {
                $notes[] = "{$label} — {$note}";
            }
        }

        $newStatus = $hasReject
            ? SiluarSubmission::STATUS_REJECTED
            : ($hasFix ? SiluarSubmission::STATUS_FIX : SiluarSubmission::STATUS_VERIFIED);

        if ($newStatus === SiluarSubmission::STATUS_VERIFIED) {
            $uploadedKinds = $submission->files()->pluck('kind')->unique()->all();
            $requiredKinds = array_keys(SiluarSubmission::REQUIRED_FILE_KINDS);
            if (count(array_diff($requiredKinds, $uploadedKinds)) > 0) {
                throw new InvalidArgumentException('Keempat berkas bukti wajib lengkap untuk status Terverifikasi. Kembalikan untuk perbaikan.');
            }
        }

        return DB::transaction(function () use ($submission, $checker, $checks, $newStatus, $notes): SiluarSubmission {
            foreach (SiluarSubmission::VERIFICATION_ASPECTS as $number => $label) {
                SiluarSubmissionCheck::updateOrCreate(
                    [
                        'submission_id' => $submission->id,
                        'aspect_number' => $number,
                    ],
                    [
                        'checked_by' => $checker->id,
                        'aspect_label' => $label,
                        'result' => (string) $checks[$number]['result'],
                        'note' => trim((string) ($checks[$number]['note'] ?? '')) ?: null,
                    ],
                );
            }

            $submission->update([
                'status' => $newStatus,
                'catatan' => ! empty($notes) ? implode(' · ', $notes) : null,
            ]);

            if ($newStatus === SiluarSubmission::STATUS_VERIFIED && $submission->user) {
                $submission->user->update(['identity_checked' => true]);
            }

            $this->logActivity(
                $checker,
                'verify_submission',
                "Hasil pemeriksaan {$submission->ticket_code}: {$submission->statusLabel()}",
                $submission->period,
                ['submission_id' => $submission->id, 'status' => $newStatus],
            );

            return $submission->fresh(['checks', 'files']);
        });
    }

    public function approveAmount(SiluarSubmission $submission, User $actor, float $amount, ?string $note = null): SiluarSubmission
    {
        if ($submission->period->is_locked) {
            throw new InvalidArgumentException('Periode sudah terkunci. Nominal tidak dapat diubah.');
        }

        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal disetujui harus lebih besar dari Rp 0.');
        }

        $max = $this->maxAllowedAmount($submission);
        if ($amount > $max) {
            throw new InvalidArgumentException('Nominal melampaui batas maksimal Rp '.number_format($max, 0, ',', '.').'.');
        }

        $submission->update([
            'nominal_disetujui' => $amount,
            'status' => SiluarSubmission::STATUS_APPROVED,
            'catatan' => filled($note) ? trim($note) : $submission->catatan,
            'approved_at' => now(),
        ]);

        $this->logActivity(
            $actor,
            'approve_amount',
            "Penetapan nominal {$submission->ticket_code}: Rp ".number_format($amount, 0, ',', '.'),
            $submission->period,
            ['submission_id' => $submission->id, 'approved' => $amount],
        );

        return $submission->fresh();
    }

    public function recordCashEntry(SiluarPeriod $period, User $actor, array $data): SiluarCashEntry
    {
        if ($period->hasFinalDocument(SiluarDocument::KIND_LPJ)) {
            throw new InvalidArgumentException('LPJ sudah diarsipkan final. Kas masuk tidak dapat ditambah.');
        }

        $amount = (float) ($data['amount'] ?? 0);
        $ref = trim((string) ($data['reference_no'] ?? ''));

        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal kas masuk harus lebih besar dari Rp 0.');
        }

        if ($ref === '' || $period->cashEntries()->where('reference_no', $ref)->exists()) {
            throw new InvalidArgumentException('Nomor referensi kas harus diisi dan unik dalam periode ini.');
        }

        $entry = SiluarCashEntry::create([
            'period_id' => $period->id,
            'amount' => $amount,
            'source' => trim((string) ($data['source'] ?? 'Universitas Islam Lamongan')),
            'entry_date' => $data['entry_date'],
            'reference_no' => $ref,
            'created_by' => $actor->id,
        ]);

        $this->logActivity(
            $actor,
            'cash_entry',
            "Kas masuk {$ref}: Rp ".number_format($amount, 0, ',', '.'),
            $period,
            ['cash_entry_id' => $entry->id],
        );

        return $entry;
    }

    public function recordPayment(SiluarSubmission $submission, User $actor, array $data): SiluarPayment
    {
        $period = $submission->period;
        if (! $period->is_locked || ! $this->isReadyToPay($period)) {
            throw new InvalidArgumentException('Arsipkan Surat Permohonan RKAT dan Proposal Kegiatan terlebih dahulu.');
        }

        $amount = (float) ($data['amount'] ?? 0);
        $ref = trim((string) ($data['reference_no'] ?? ''));
        $remaining = $submission->remainingAmount();
        $balance = $this->calculatePeriodTotals($period)['balance'];

        if ($amount <= 0) {
            throw new InvalidArgumentException('Nominal pembayaran harus lebih besar dari Rp 0.');
        }

        if ($amount > $remaining) {
            throw new InvalidArgumentException('Nominal melampaui sisa yang belum dibayar (Rp '.number_format($remaining, 0, ',', '.').').');
        }

        if ($amount > $balance) {
            throw new InvalidArgumentException('Nominal melampaui saldo kas (Rp '.number_format($balance, 0, ',', '.').').');
        }

        if ($ref === '' || SiluarPayment::where('reference_no', $ref)->exists()) {
            throw new InvalidArgumentException('Nomor referensi pembayaran harus diisi dan unik.');
        }

        return DB::transaction(function () use ($submission, $period, $actor, $data, $amount, $ref, $remaining): SiluarPayment {
            $payment = SiluarPayment::create([
                'submission_id' => $submission->id,
                'amount' => $amount,
                'payment_date' => $data['payment_date'],
                'reference_no' => $ref,
                'method' => $data['method'] ?? SiluarPayment::METHOD_TRANSFER,
                'proof_disk' => $data['proof_disk'] ?? null,
                'proof_path' => $data['proof_path'] ?? null,
                'note' => filled($data['note'] ?? null) ? trim((string) $data['note']) : null,
                'created_by' => $actor->id,
            ]);

            $isFull = abs($amount - $remaining) < 0.01;
            $submission->update([
                'status' => $isFull ? SiluarSubmission::STATUS_PAID : SiluarSubmission::STATUS_PART,
            ]);

            $this->logActivity(
                $actor,
                'record_payment',
                "Pembayaran {$submission->ticket_code} ({$ref}): Rp ".number_format($amount, 0, ',', '.'),
                $period,
                ['payment_id' => $payment->id, 'submission_id' => $submission->id],
            );

            return $payment;
        });
    }

    public function confirmReceipt(SiluarSubmission $submission, User $dosen): SiluarSubmission
    {
        if ((int) $submission->user_id !== (int) $dosen->id) {
            throw new InvalidArgumentException('Anda tidak berhak mengonfirmasi pengajuan ini.');
        }

        if ($submission->status !== SiluarSubmission::STATUS_PAID) {
            throw new InvalidArgumentException('Hanya pengajuan berstatus Dibayarkan yang dapat dikonfirmasi.');
        }

        $submission->update([
            'status' => SiluarSubmission::STATUS_DONE,
            'confirmed_at' => now(),
        ]);

        $this->logActivity(
            $dosen,
            'confirm_receipt',
            "Konfirmasi penerimaan dana {$submission->ticket_code}",
            $submission->period,
            ['submission_id' => $submission->id],
        );

        return $submission->fresh();
    }

    /**
     * Snapshot data periode/pengajuan untuk dokumen resmi berversi.
     */
    public function buildDocumentSnapshot(SiluarPeriod $period, string $kind, ?SiluarSubmission $submission = null): array
    {
        $query = $period->submissions()
            ->with(['category', 'files', 'payments'])
            ->where('nominal_disetujui', '>', 0)
            ->orderBy('id');

        if ($submission !== null) {
            $query->whereKey($submission->id);
        }

        $items = $query->get()->map(fn (SiluarSubmission $row) => [
            'id' => $row->id,
            'ticket_code' => $row->ticket_code,
            'title' => $row->judul,
            'name' => $row->nama,
            'cat' => $row->category?->name ?? '-',
            'nidn' => $row->nidn,
            'sum' => (float) $row->nominal_disetujui,
            'paid' => $row->paidAmount(),
            'confirmed' => $row->confirmed_at?->toDateString() ?? '',
            'files' => $row->files->map(fn ($f) => $f->kindLabel())->values()->all(),
        ])->values()->all();

        return [
            'name' => $period->name,
            'code' => $period->rkat_code,
            'head' => $period->head_name,
            'coordinator' => $period->coordinator_name,
            'note' => (string) ($period->narrative_note ?? ''),
            'budget' => (float) $period->budget_limit,
            'cash' => (float) $period->cashEntries()->sum('amount'),
            'locked' => (bool) $period->is_locked,
            'items' => $items,
        ];
    }

    public function logActivity(
        ?User $actor,
        string $action,
        string $description,
        ?SiluarPeriod $period = null,
        array $meta = [],
    ): SiluarActivityLog {
        return SiluarActivityLog::create([
            'period_id' => $period?->id,
            'user_id' => $actor?->id,
            'actor_label' => $actor ? ($actor->name.' ('.$actor->roleLabel().')') : 'Sistem',
            'action' => $action,
            'description' => $description,
            'meta_json' => ! empty($meta) ? $meta : null,
            'created_at' => now(),
        ]);
    }

    /**
     * Proteksi formula injection saat export CSV.
     */
    public static function escapeCsvCell(mixed $value): string
    {
        $text = (string) ($value ?? '');
        if (preg_match('/^\s*[=+\-@]/', $text) === 1) {
            $text = "'".$text;
        }

        return '"'.str_replace('"', '""', $text).'"';
    }
}
