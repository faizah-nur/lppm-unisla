<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KknGallery extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'year' => 'integer',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (KknGallery $gallery): void {
            if (filled($gallery->kkn_gallery_category_id)) {
                $categoryName = KknGalleryCategory::query()
                    ->whereKey($gallery->kkn_gallery_category_id)
                    ->value('name');

                if (filled($categoryName)) {
                    $gallery->category = $categoryName;
                }
            }

            if (blank($gallery->year)) {
                if (filled($gallery->category) && preg_match('/\b(19\d{2}|20\d{2})\b/', (string) $gallery->category, $matches)) {
                    $gallery->year = (int) $matches[1];
                } else {
                    $gallery->year = (int) date('Y');
                }
            }
        });
    }

    public function galleryCategory(): BelongsTo
    {
        return $this->belongsTo(KknGalleryCategory::class, 'kkn_gallery_category_id');
    }
}
