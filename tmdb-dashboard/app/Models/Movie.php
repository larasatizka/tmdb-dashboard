<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_id',
        'title',
        'release_date',
        'genre',
        'rating'
    ];

    protected $casts = [
        'genre' => 'array',
        'release_date' => 'date:Y-m-d',
    ];
}
