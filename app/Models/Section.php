<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'order',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the course that owns the section
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get the lessons for the section
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'section_id')->orderBy('order');
    }
}
