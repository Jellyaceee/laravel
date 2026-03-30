<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['course_name', 'description', 'teacher_id'];

    // Relationship: A course has many lessons
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // Relationship: A course belongs to a teacher
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // Relationship: Course has many enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}