<?php

namespace Database\Seeders;

use App\Models\Major;
use App\Models\StudyPlanCourse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudyPlanCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $major = Major::where('name', 'Computer Science')->first();

        $courses = [

            // Level 1 - Semester 1

            ['ITCS1311', 'Computer Programming', 3],
            ['ITCS1312', 'Computer Skills', 3],
            ['ITCS1313', 'English Language and Applications', 3],
            ['ITNM1312', 'Discrete Mathematics', 3],
            ['ITCS1201', 'College Requirement (Sports)', 2],
            ['ITCS2322', 'Data Structures', 2],

            // Level 1 - Semester 2

            ['ITCS2315', 'Programming II', 3],
            ['ITCS2314', 'Assembly Language', 3],
            ['ITCS2323', 'Systems Analysis and Design', 3],
            ['ITCS2330', 'Database Management', 3],

            // Level 2 - Semester 1

            ['ITCS3312', 'Web Programming I', 3],
            ['ITNM3315', 'Introduction to Artificial Intelligence', 3],
            ['ITCS3317', 'Computer Ethics', 3],
            ['ITCS3318', 'Project Management', 3],

            // Level 2 - Semester 2

            ['ITCS4316', 'Information Technology', 3],
            ['ITCS4320', 'Graduation Project', 3],

        ];

        foreach ($courses as $course) {

            StudyPlanCourse::create([
                'major_id'      => $major->id,
                'course_code'   => $course[0],
                'course_name'   => $course[1],
                'credit_hours'  => $course[2],
                'description'   => null,
            ]);
        }

        foreach ($courses as $course) {

            StudyPlanCourse::create([

                'major_id' => $major->id,

                'course_code' => $course[0],

                'course_name' => $course[1],

                'credit_hours' => $course[2],

                'description' => null,

            ]);
        }
    }
}
