<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'duration',
        'level',
        'lessons_count'
    ];

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');;
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
