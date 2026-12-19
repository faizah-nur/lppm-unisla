<?php

namespace App\Filament\Resources\ProfileResource\Pages;

use App\Exports\ProfilesExport;
use App\Filament\Resources\ProfileResource;
use App\Models\Profile;
use App\Support\ExportExcelAction;
use Filament\Resources\Pages\ManageRecords;

class ManageProfiles extends ManageRecords
{
    protected static string $resource = ProfileResource::class;

    // 1. Sembunyikan tombol "Create" karena kita hanya butuh 1 data
    protected function getHeaderActions(): array
    {
        return [
            ExportExcelAction::make(ProfilesExport::class, 'rekap-profil-lembaga'),
        ];
    }

    // 2. Otomatiskan pengisian data pertama (jika database kosong)
    public function mount(): void
    {
        if (Profile::count() === 0) {
            Profile::create([
                'vision' => 'Visi belum diatur.',
                'mission' => 'Misi belum diatur.',
                'history' => 'Sejarah belum diatur.',
            ]);
        }
    }
}
