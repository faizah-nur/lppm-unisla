<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ResearchCenter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'acronym', 'slug', 'description', 'icon', 'order'
    ];

    // Relasi ke Anggota
    public function members()
    {
        return $this->hasMany(ResearchCenterMember::class)->orderBy('order', 'asc');
    }

    // Auto-generate slug saat membuat data baru
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($center) {
            if (empty($center->slug)) {
                $center->slug = Str::slug($center->name);
            }
        });
    }
}