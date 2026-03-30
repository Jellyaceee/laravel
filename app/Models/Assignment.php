<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'lesson_id',
        'title',
        'instructions',
        'deadline'
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }
}