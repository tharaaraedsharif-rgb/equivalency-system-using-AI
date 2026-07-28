<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtractedCourse extends Model
{
    protected $fillable = [

        'equivalency_request_id',
        'course_code',
        'course_name',
        'credit_hours',
        'grade',
        'semester'

    ];


    public function request()
    {
        return $this->belongsTo(
            EquivalencyRequest::class,
            'equivalency_request_id'
        );
    }
}
