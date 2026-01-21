<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZoomSettings extends BaseModel
{
    use HasFactory;

    protected $table = 'zoom_settings';

    protected $fillable = [
        'api_key',
        'api_secret',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Get live classes using these settings
     */
    public function liveClasses()
    {
        return $this->hasMany(LiveClass::class, 'zoom_settings_id');
    }
}
