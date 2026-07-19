<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    public function college()
    {
        return $this->belongsTo(College::class);
    }


    public function studyPlanCourses()
    {
        return $this->hasMany(StudyPlanCourse::class);
    }
}
