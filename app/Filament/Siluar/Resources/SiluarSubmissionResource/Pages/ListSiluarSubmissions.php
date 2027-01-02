<?php

namespace App\Filament\Siluar\Resources\SiluarSubmissionResource\Pages;

use App\Filament\Siluar\Resources\SiluarSubmissionResource;
use App\Models\SiluarSubmission;
use App\Services\SiluarWorkflowService;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListSiluarSubmissions extends ListRecords
{
    protected static string $resource = SiluarSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_csv')
                ->label('Unduh Rekap CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->action(fn (): StreamedResponse => $this->exportCsv()),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua'),
            'queue' => Tab::make('Perlu Ditinjau')
                ->modifyQueryUsing(fn (Builder $q) => $q->whereIn('status', [
                    SiluarSubmission::STATUS_REVIEW,
                    SiluarSubmission::STATUS_VERIFIED,
                ]))
                ->badge(fn () => SiluarSubmission::whereIn('status', [
                    SiluarSubmission::STATUS_REVIEW,
                    SiluarSubmission::STATUS_VERIFIED,
                ])->count()),
            'fix' => Tab::make('Perlu Perbaikan')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', SiluarSubmission::STATUS_FIX)),
            'approved' => Tab::make('Disetujui')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', SiluarSubmission::STATUS_APPROVED)),
            'paying' => Tab::make('Proses Bayar')
                ->modifyQueryUsing(fn (Builder $q) => $q->whereIn('status', [
                    SiluarSubmission::STATUS_PART,
                    SiluarSubmission::STATUS_PAID,
                ])),
            'done' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', SiluarSubmission::STATUS_DONE)),
            'rejected' => Tab::make('Ditolak')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', SiluarSubmission::STATUS_REJECTED)),
            'draft' => Tab::make('Draf')
                ->modifyQueryUsing(fn (Builder $q) => $q->where('status', SiluarSubmission::STATUS_DRAFT)),
        ];
    }

    protected function exportCsv(): StreamedResponse
    {
        $rows = SiluarSubmission::with(['category', 'payments', 'period'])
            ->where('status', '!=', SiluarSubmission::STATUS_DRAFT)
            ->orderByDesc('id')
            ->get();

        $filename = 'SILUAR-Rekap-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            $header = ['Tiket', 'Periode', 'Nama', 'NIDN', 'Judul', 'Kategori', 'Dimohon', 'Disetujui', 'Dibayar', 'Status', 'Catatan'];
            fwrite($handle, implode(';', array_map([SiluarWorkflowService::class, 'escapeCsvCell'], $header))."\r\n");

            foreach ($rows as $row) {
                $line = [
                    $row->ticket_code,
                    $row->period?->name ?? '',
                    $row->nama,
                    $row->nidn,
                    $row->judul,
                    $row->category?->name ?? '',
                    (int) $row->nominal_dimohon,
                    (int) $row->nominal_disetujui,
                    (int) $row->paidAmount(),
                    $row->statusLabel(),
                    $row->catatan ?? '',
                ];
                fwrite($handle, implode(';', array_map([SiluarWorkflowService::class, 'escapeCsvCell'], $line))."\r\n");
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
        ]);
    }
}
