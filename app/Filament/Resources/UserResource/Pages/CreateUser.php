<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (($data['role'] ?? null) === User::ROLE_DOSEN && blank($data['password'] ?? null)) {
            $data['password'] = Hash::make((string) ($data['nidn'] ?? str()->random(16)));
            $data['must_setup_account'] = true;
        }

        if (filled($data['email'] ?? null) && ($data['role'] ?? null) !== User::ROLE_DOSEN) {
            $data['email_verified_at'] = now();
        }

        return $data;
    }
}
