<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveClass extends BaseModel
{
    use HasFactory;

    protected $table = 'liveclass';

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'batch_id',
        'instructor_id',
        'meeting_type',
        'meeting_url',
        'meeting_id',
        'meeting_password',
        'start_time',
        'end_time',
        'duration',
        'status',
        'zoom_settings_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'duration' => 'integer',
        'status' => 'boolean',
    ];

    /**
     * Get the course
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the batch
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Get the instructor
     */
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get zoom settings
     */
    public function zoomSettings()
    {
        return $this->belongsTo(ZoomSettings::class, 'zoom_settings_id');
    }
}
