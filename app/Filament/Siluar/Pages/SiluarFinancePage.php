<?php

namespace App\Filament\Siluar\Pages;

use App\Models\SiluarDocument;
use App\Models\SiluarPayment;
use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use App\Services\SiluarWorkflowService;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use InvalidArgumentException;

class SiluarFinancePage extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    protected static ?string $navigationGroup = 'Menu Utama';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pengelolaan Dana';

    protected static ?string $title = 'Pengelolaan Dana (Buku Kas)';

    protected static string $view = 'filament.siluar.pages.finance';

    public ?int $selectedPeriodId = null;

    // Form Kas Masuk
    public bool $showCashModal = false;

    public string $cashAmount = '';

    public string $cashSource = 'Universitas Islam Lamongan';

    public string $cashDate = '';

    public string $cashRef = '';

    // Form Pembayaran
    public bool $showPaymentModal = false;

    public ?int $payingSubmissionId = null;

    public string $payAmount = '';

    public string $payDate = '';

    public string $payRef = '';

    public string $payMethod = SiluarPayment::METHOD_TRANSFER;

    public string $payNote = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->canViewSiluar() ?? false;
    }

    public function mount(): void
    {
        $period = SiluarPeriod::where('is_locked', true)->orderByDesc('start_date')->first()
            ?? SiluarPeriod::orderByDesc('start_date')->first();

        $this->selectedPeriodId = $period?->id;
    }

    public function openCashModal(): void
    {
        if (! (auth()->user()?->canManageSiluar() ?? false)) {
            return;
        }

        $period = $this->currentPeriod();
        if (! $period) {
            return;
        }

        $totals = app(SiluarWorkflowService::class)->calculatePeriodTotals($period);
        $this->cashAmount = (string) max(0, (int) ($totals['approved'] - $totals['cash']));
        $this->cashSource = 'Universitas Islam Lamongan';
        $this->cashDate = $period->end_date->toDateString();
        $this->cashRef = 'KAS-'.($period->cashEntries()->count() + 1).'-'.$period->id;
        $this->showCashModal = true;
    }

    public function saveCashEntry(SiluarWorkflowService $workflow): void
    {
        if (! (auth()->user()?->canManageSiluar() ?? false)) {
            abort(403);
        }

        $period = $this->currentPeriod();
        if (! $period) {
            return;
        }

        try {
            $workflow->recordCashEntry($period, auth()->user(), [
                'amount' => (float) $this->cashAmount,
                'source' => $this->cashSource,
                'entry_date' => $this->cashDate,
                'reference_no' => $this->cashRef,
            ]);

            $this->showCashModal = false;
            Notification::make()->title('Kas masuk berhasil dicatat')->success()->send();
        } catch (InvalidArgumentException $e) {
            Notification::make()->title('Gagal mencatat kas masuk')->body($e->getMessage())->danger()->send();
        }
    }

    public function openPaymentModal(int $submissionId): void
    {
        if (! (auth()->user()?->canManageSiluar() ?? false)) {
            return;
        }

        $period = $this->currentPeriod();
        $submission = SiluarSubmission::with('payments')->find($submissionId);
        if (! $period || ! $submission) {
            return;
        }

        $wf = app(SiluarWorkflowService::class);
        $left = $submission->remainingAmount();
        $balance = $wf->calculatePeriodTotals($period)['balance'];

        $this->payingSubmissionId = $submission->id;
        $this->payAmount = (string) max(0, (int) min($left, $balance));
        $this->payDate = now()->toDateString();
        $this->payRef = 'BAYAR-'.$submission->id.'-'.($submission->payments->count() + 1);
        $this->payMethod = SiluarPayment::METHOD_TRANSFER;
        $this->payNote = '';
        $this->showPaymentModal = true;
    }

    public function savePayment(SiluarWorkflowService $workflow): void
    {
        if (! (auth()->user()?->canManageSiluar() ?? false)) {
            abort(403);
        }

        $submission = $this->payingSubmissionId ? SiluarSubmission::with(['period', 'payments'])->find($this->payingSubmissionId) : null;
        if (! $submission) {
            return;
        }

        try {
            $workflow->recordPayment($submission, auth()->user(), [
                'amount' => (float) $this->payAmount,
                'payment_date' => $this->payDate,
                'reference_no' => $this->payRef,
                'method' => $this->payMethod,
                'note' => $this->payNote,
            ]);

            $this->showPaymentModal = false;
            Notification::make()->title('Pembayaran berhasil dicatat')->success()->send();
        } catch (InvalidArgumentException $e) {
            Notification::make()->title('Gagal mencatat pembayaran')->body($e->getMessage())->danger()->send();
        }
    }

    protected function currentPeriod(): ?SiluarPeriod
    {
        return $this->selectedPeriodId ? SiluarPeriod::find($this->selectedPeriodId) : null;
    }

    protected function getViewData(): array
    {
        $periods = SiluarPeriod::orderByDesc('start_date')->get();
        $period = $this->selectedPeriodId ? $periods->firstWhere('id', $this->selectedPeriodId) : null;
        $wf = app(SiluarWorkflowService::class);

        if (! $period) {
            return [
                'periods' => $periods,
                'period' => null,
                'totals' => ['approved' => 0, 'cash' => 0, 'spent' => 0, 'balance' => 0, 'left' => 0],
                'readyToPay' => false,
                'hasLpj' => false,
                'recipients' => collect(),
                'ledger' => [],
                'canManage' => auth()->user()?->canManageSiluar() ?? false,
            ];
        }

        $totals = $wf->calculatePeriodTotals($period);
        $recipients = $period->submissions()
            ->with(['category', 'payments'])
            ->where('nominal_disetujui', '>', 0)
            ->orderByDesc('id')
            ->get();

        // Bangun buku kas kronologis dengan saldo berjalan
        $entries = [];
        foreach ($period->cashEntries as $cash) {
            $entries[] = [
                'date' => $cash->entry_date?->toDateString() ?? '',
                'label' => $cash->source,
                'ref' => $cash->reference_no,
                'amount' => (float) $cash->amount,
                'type' => 'in',
            ];
        }
        foreach ($recipients as $sub) {
            foreach ($sub->payments as $pay) {
                $entries[] = [
                    'date' => $pay->payment_date?->toDateString() ?? '',
                    'label' => $sub->nama.' ('.$sub->ticket_code.')',
                    'ref' => $pay->reference_no,
                    'amount' => -((float) $pay->amount),
                    'type' => 'out',
                ];
            }
        }
        usort($entries, fn ($a, $b) => strcmp($a['date'], $b['date']));

        $running = 0;
        foreach ($entries as &$entry) {
            $running += $entry['amount'];
            $entry['balance'] = $running;
        }
        unset($entry);

        return [
            'periods' => $periods,
            'period' => $period,
            'totals' => $totals,
            'readyToPay' => $wf->isReadyToPay($period),
            'hasLpj' => $period->hasFinalDocument(SiluarDocument::KIND_LPJ),
            'recipients' => $recipients,
            'ledger' => $entries,
            'canManage' => auth()->user()?->canManageSiluar() ?? false,
        ];
    }
}
