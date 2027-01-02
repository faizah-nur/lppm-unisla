<?php

namespace App\Filament\Siluar\Widgets;

use App\Models\SiluarPeriod;
use App\Models\SiluarSubmission;
use App\Services\SiluarWorkflowService;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiluarStatsWidget extends BaseWidget
{
    protected static ?int $sort = -5;

    protected function getStats(): array
    {
        $period = SiluarPeriod::where('is_locked', false)->orderByDesc('start_date')->first()
            ?? SiluarPeriod::orderByDesc('start_date')->first();

        if (! $period) {
            return [
                Stat::make('Periode Aktif', 'Belum ada')->color('gray'),
            ];
        }

        $wf = app(SiluarWorkflowService::class);
        $totals = $wf->calculatePeriodTotals($period);
        $totalSubs = $period->submissions()->count();
        $queueCount = $period->submissions()
            ->whereIn('status', [SiluarSubmission::STATUS_REVIEW, SiluarSubmission::STATUS_VERIFIED])
            ->count();
        $pct = (float) $period->budget_limit > 0
            ? round((100 * $totals['approved']) / (float) $period->budget_limit, 1)
            : 0;

        $rp = fn (float $v): string => 'Rp '.number_format($v, 0, ',', '.');

        return [
            Stat::make('Dana Disetujui', $rp($totals['approved']))
                ->description("{$pct}% dari pagu {$rp((float) $period->budget_limit)}")
                ->descriptionIcon('heroicon-m-wallet')
                ->color('primary'),

            Stat::make('Total Pengajuan', number_format($totalSubs))
                ->description($period->name)
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Perlu Ditinjau', number_format($queueCount))
                ->description('Diajukan & menunggu nominal')
                ->descriptionIcon('heroicon-m-clock')
                ->color($queueCount > 0 ? 'warning' : 'success'),

            Stat::make('Saldo Kas Periode', $rp($totals['balance']))
                ->description('Kas masuk '.$rp($totals['cash']))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($totals['balance'] >= 0 ? 'success' : 'danger'),
        ];
    }
}
