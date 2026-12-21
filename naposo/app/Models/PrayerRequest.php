<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerRequest extends Model
{
    protected $fillable = [
        'body',
        'name',
        'is_anonymous',
        'is_approved',
        'prayed_count',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'is_approved' => 'boolean',
        'prayed_count' => 'integer',
    ];
}
