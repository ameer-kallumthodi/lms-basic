<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'title',
        'short_description',
        'description',
        'outcomes',
        'language',
        'level',
        'thumbnail',
        'video_url',
        'price',
        'discount_flag',
        'discounted_price',
        'status',
        'instructor_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'outcomes' => 'array',
        'discount_flag' => 'boolean',
        'status' => 'boolean',
    ];

    /**
     * Get the sections for the course
     */
    public function sections()
    {
        return $this->hasMany(Section::class, 'course_id');
    }

    /**
     * Get the instructor that owns the course
     */
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get the batches for the course
     */
    public function batches()
    {
        return $this->hasMany(Batch::class, 'course_id');
    }
}
