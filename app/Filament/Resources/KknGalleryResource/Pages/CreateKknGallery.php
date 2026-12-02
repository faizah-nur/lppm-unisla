<?php

namespace App\Filament\Resources\KknGalleryResource\Pages;

use App\Filament\Resources\KknGalleryResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class CreateKknGallery extends CreateRecord
{
    protected static string $resource = KknGalleryResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $items = $data['items'] ?? [];
        $firstRecord = null;

        foreach ($items as $item) {
            $images = Arr::wrap($item['images'] ?? []);

            foreach ($images as $imagePath) {
                if (blank($imagePath)) {
                    continue;
                }

                $record = static::getModel()::create([
                    'title' => $item['title'],
                    'category' => $item['category'] ?? null,
                    'description' => $item['description'] ?? null,
                    'year' => (int) ($item['year'] ?? date('Y')),
                    'image_path' => $imagePath,
                    'is_active' => (bool) ($item['is_active'] ?? true),
                ]);

                $firstRecord ??= $record;
            }
        }

        return $firstRecord ?? new (static::getModel());
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Galeri KKN berhasil ditambahkan';
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
