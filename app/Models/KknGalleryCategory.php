<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KknGalleryCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cover_image',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (KknGalleryCategory $category): void {
            if ($category->order === null) {
                $category->order = ((int) static::max('order')) + 1;
            }
        });

        static::updated(function (KknGalleryCategory $category): void {
            if ($category->wasChanged('name')) {
                $category->galleries()->update(['category' => $category->name]);
            }
        });
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(KknGallery::class, 'kkn_gallery_category_id');
    }

    public function activeGalleries(): HasMany
    {
        return $this->hasMany(KknGallery::class, 'kkn_gallery_category_id')
            ->where('is_active', true);
    }
}
