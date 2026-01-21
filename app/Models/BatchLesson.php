<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchLesson extends BaseModel
{
    use HasFactory;

    protected $table = 'batch_lesson';

    protected $fillable = [
        'batch_id',
        'lesson_id',
        'status',
        'created_on',
        'updated_on',
    ];

    protected $casts = [
        'status' => 'boolean',
        'created_on' => 'datetime',
        'updated_on' => 'datetime',
    ];

    /**
     * Get the batch
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Get the lesson
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
}
