<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    protected $guarded = ['id'];

    protected $casts = [
        'year' => 'integer',
        'pages' => 'integer',
        'show_gdrive_public' => 'boolean',
    ];
}
