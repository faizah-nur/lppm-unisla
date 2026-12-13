<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchCenterMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_center_id', 'name', 'role', 'order'
    ];

    // Relasi balik ke Pusat Riset
    public function researchCenter()
    {
        return $this->belongsTo(ResearchCenter::class);
    }
}