<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthdayMember extends Model
{
    protected $fillable = [
        'name',
        'birth_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}
