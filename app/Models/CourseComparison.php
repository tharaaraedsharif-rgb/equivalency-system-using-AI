<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class CourseComparison extends Model
{

    protected $fillable = [

        'equivalency_request_id',
        'extracted_course_id',
        'matched_course_id',
        'similarity_percentage',
        'decision',
        'reason'

    ];


    public function extractedCourse()
    {
        return $this->belongsTo(
            ExtractedCourse::class
        );
    }


    public function matchedCourse()
    {
        return $this->belongsTo(
            StudyPlanCourse::class,
            'matched_course_id'
        );
    }


    public function equivalencyRequest()
    {
        return $this->belongsTo(
            EquivalencyRequest::class,
            'equivalency_request_id'
        );
    }
}
