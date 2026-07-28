<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyPlanCourse extends Model
{
    protected $fillable = [
        'major_id',
        'course_code',
        'course_name',
        'credit_hours',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }
}
