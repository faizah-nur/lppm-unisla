<?php

namespace App\Livewire;

use App\Models\Journal;
use Livewire\Component;
use Livewire\WithPagination;

class JournalDirectory extends Component
{
    use WithPagination;

    public function render()
    {
        // Ambil jurnal yang aktif, urutkan dari yang paling update
        $journals = Journal::where('is_active', true)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(8); // 8 card per halaman (4x2 grid)

        return view('livewire.journal-directory', [
            'journals' => $journals
        ])->layout('layouts.app'); // Sesuaikan dengan layout utama Anda
    }
}