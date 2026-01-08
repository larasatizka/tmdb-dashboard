<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'type',
        'last_synced_at'
    ];

    protected $dates = ['last_synced_at'];
}
