<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiluarCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'default_cap',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'default_cap' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(SiluarSubmission::class, 'category_id');
    }

    public function hasCap(): bool
    {
        return (float) $this->default_cap > 0;
    }
}
