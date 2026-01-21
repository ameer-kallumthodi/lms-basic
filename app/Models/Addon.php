<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addon extends BaseModel
{
    protected $fillable = [
        'name',
        'title',
        'description',
        'version',
        'status',
        'settings',
    ];

    protected $casts = [
        'status' => 'boolean',
        'settings' => 'array',
    ];
}
