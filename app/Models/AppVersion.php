<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppVersion extends BaseModel
{
    protected $table = 'app_version';

    protected $fillable = [
        'ios_force_update',
        'ios_pay_version',
        'android_force_update',
        'android_pay_version',
        'version',
    ];
}
