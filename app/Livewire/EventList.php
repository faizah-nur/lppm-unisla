<?php

namespace App\Livewire;

use App\Models\Event;
use Livewire\Component;
use Livewire\WithPagination;

class EventList extends Component
{
    use WithPagination;

    public function render()
    {
        // Ambil event yang tanggal pelaksanaannya belum lewat, urutkan dari yang paling update
        $events = Event::where('event_date', '>=', now()->startOfDay())
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('livewire.event-list', [
            'events' => $events
        ])->layout('layouts.app'); // Layout ini bisa diabaikan saat di-include di beranda
    }
}