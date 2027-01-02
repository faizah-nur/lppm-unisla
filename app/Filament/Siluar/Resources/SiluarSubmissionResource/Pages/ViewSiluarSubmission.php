<?php

namespace App\Filament\Siluar\Resources\SiluarSubmissionResource\Pages;

use App\Filament\Siluar\Resources\SiluarSubmissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewSiluarSubmission extends ViewRecord
{
    protected static string $resource = SiluarSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Kembali ke Daftar')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(SiluarSubmissionResource::getUrl('index')),
        ];
    }
}
