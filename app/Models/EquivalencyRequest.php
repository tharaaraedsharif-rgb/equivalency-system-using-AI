<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquivalencyRequest extends Model
{
    protected $fillable = [

        'editor_id',

        'student_name',
        'national_id',
        'previous_student_number',

        'previous_university',
        'previous_college',
        'previous_major',

        'target_college_id',
        'target_major_id',

        'transcript',

        'status'
    ];


    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_id');
    }

    public function targetCollege()
    {
        return $this->belongsTo(College::class, 'target_college_id');
    }

    public function targetMajor()
    {
        return $this->belongsTo(Major::class, 'target_major_id');
    }

    public function extractedCourses()
    {
        return $this->hasMany(
            ExtractedCourse::class
        );
    }

    public function comparisons()
    {
        return $this->hasMany(
            CourseComparison::class
        );
    }

}
