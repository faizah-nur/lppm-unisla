<?php

namespace App\Filament\Resources\EventRegistrationResource\Pages;

use App\Exports\EventRegistrationsExport;
use App\Filament\Resources\EventRegistrationResource;
use App\Models\Event;
use App\Models\EventRegistration;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ListEventRegistrations extends ListRecords
{
    protected static string $resource = EventRegistrationResource::class;

    public function getDefaultActiveTab(): string|int|null
    {
        $latestEventId = Event::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->value('id');

        return $latestEventId ? 'event_'.$latestEventId : 'all';
    }

    public function getActiveEventId(): ?int
    {
        $tab = (string) ($this->activeTab ?? '');
        if (str_starts_with($tab, 'event_')) {
            $id = (int) substr($tab, 6);

            return $id > 0 ? $id : null;
        }

        return null;
    }

    /**
     * Pisahkan pendaftar berdasarkan masing-masing event (event terbaru tampil paling depan).
     *
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $counts = EventRegistration::query()
            ->selectRaw('event_id, count(*) as total')
            ->groupBy('event_id')
            ->pluck('total', 'event_id');

        $events = Event::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get(['id', 'title']);

        $tabs = [];
        foreach ($events as $event) {
            $tabs['event_'.$event->id] = Tab::make(Str::limit($event->title, 28))
                ->badge((int) ($counts[$event->id] ?? 0))
                ->badgeColor(($counts[$event->id] ?? 0) > 0 ? 'success' : 'gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('event_id', $event->id));
        }

        $tabs['all'] = Tab::make('Semua Event')
            ->badge((int) $counts->sum())
            ->badgeColor('gray');

        return $tabs;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_event_registrations')
                ->label('Download Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->modalHeading('Export Pendaftar Event (Excel)')
                ->modalDescription('File Excel akan berisi pendaftar sesuai event yang dipilih (otomatis mengikuti tab event yang sedang aktif).')
                ->modalSubmitActionLabel('Unduh Excel')
                ->form([
                    Forms\Components\Select::make('event_id')
                        ->label('Pilih Event')
                        ->options(function (): array {
                            $options = Event::query()
                                ->orderByDesc('updated_at')
                                ->orderByDesc('id')
                                ->pluck('title', 'id')
                                ->toArray();

                            return ['all' => 'Semua Event (Gabungan)'] + $options;
                        })
                        ->default(fn (): string => $this->getActiveEventId() !== null
                            ? (string) $this->getActiveEventId()
                            : 'all')
                        ->required()
                        ->native(false),
                ])
                ->action(function (array $data) {
                    $selected = (string) ($data['event_id'] ?? 'all');
                    $eventId = $selected !== 'all' ? (int) $selected : null;

                    if ($eventId) {
                        $eventTitle = Event::whereKey($eventId)->value('title') ?: 'event-'.$eventId;
                        $fileName = 'pendaftar-'.Str::slug(Str::limit($eventTitle, 50, ''), '-').'-'.now()->format('Y-m-d').'.xlsx';
                    } else {
                        $fileName = 'rekap-pendaftar-semua-event-'.now()->format('Y-m-d').'.xlsx';
                    }

                    return Excel::download(new EventRegistrationsExport($eventId), $fileName);
                }),
            Actions\CreateAction::make(),
        ];
    }
}
