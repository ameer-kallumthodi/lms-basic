<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends BaseModel
{
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}
