<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCourseAccess extends BaseModel
{
    protected $table = 'user_course_access';

    protected $fillable = [
        'user_id',
        'course_id',
        'expiry_date',
        'status',
        'created_by',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the course
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}
