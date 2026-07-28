<?php

namespace App\Services;

use App\Ai\Agents\CourseComparisonAgent;
use App\Models\CourseComparison;
use Laravel\Ai\Enums\Lab;

class CourseComparisonService
{


    // public function compare($request)
    // {
    //     CourseComparison::where('equivalency_request_id',$request->id)->delete();

    //     $planCourses = $request
    //         ->targetMajor
    //         ->studyPlanCourses;

    //     foreach ($request->extractedCourses as $extracted) {
    //         /*
    //          * أي مادة علامة الطالب فيها أقل من 70
    //          * لا تدخل في المقارنة
    //          */

    //         if ((int)$extracted->grade < 70) {
    //             CourseComparison::create([
    //                 'equivalency_request_id' => $request->id,
    //                 'extracted_course_id'=> $extracted->id,
    //                 'decision'=> 'rejected',
    //                 'reason'=> 'Student grade is below 70'
    //             ]);
    //             continue;
    //         }

    //         /*
    //          * فلترة مساقات الخطة حسب عدد الساعات
    //          *
    //          * المساق المستخرج يجب أن يكون وزنه
    //          * أقل أو يساوي مساق الخطة
    //          */

    //         $candidates = $planCourses->filter(function ($course) use ($extracted) {
    //             return $extracted->credit_hours<=$course->credit_hours;
    //         });

    //         /*
    //          * لا يوجد مساقات مناسبة من ناحية الساعات
    //          */

    //         if ($candidates->isEmpty()) {
    //             CourseComparison::create([
    //                 'equivalency_request_id'=> $request->id,
    //                 'extracted_course_id'=> $extracted->id,
    //                 'decision'=> 'manual_review',
    //                 'reason'=> 'No courses available with suitable credit hours'
    //             ]);
    //             continue;
    //         }

    //         /*
    //          * إرسال المساق والخيارات إلى AI
    //          */

    //         $result = $this->askAI(
    //             $extracted,
    //             $candidates
    //         );
    //         /*
    //          * إذا AI لم يجد تطابق
    //          */

    //         if (!$result ||empty($result['matched_course_id'])) {
    //             CourseComparison::create([
    //                 'equivalency_request_id'=> $request->id,
    //                 'extracted_course_id'=> $extracted->id,
    //                 'decision' => 'manual_review',
    //                 'reason'=> 'No suitable match found by AI'
    //             ]);
    //             continue;
    //         }
    //         /*
    //          * حفظ اقتراح AI
    //          */

    //         CourseComparison::create([
    //             'equivalency_request_id'=> $request->id,
    //             'extracted_course_id'=> $extracted->id,
    //             'matched_course_id'=>$result['matched_course_id'],
    //             'similarity_percentage'=>$result['similarity_percentage'],
    //             'reason'=>$result['reason'],

    //             /*
    //              * لا نقبل تلقائياً
    //              * القرار يبقى للادمن
    //              */
    //             'decision' => 'manual_review',
    //         ]);
    //     }
    // }
    public function compare($request)
    {
        CourseComparison::where(
            'equivalency_request_id',
            $request->id
        )->delete();

        $planCourses = $request
            ->targetMajor
            ->studyPlanCourses;

        $validCourses = collect();

        foreach ($request->extractedCourses as $extracted) {

            if ((int)$extracted->grade < 70) {
                CourseComparison::create([
                    'equivalency_request_id' => $request->id,
                    'extracted_course_id' => $extracted->id,
                    'decision' => 'rejected',
                    'reason' => 'Student grade is below 70'
                ]);

                continue;
            }

            $candidates = $planCourses->filter(function ($course) use ($extracted) {
                return $extracted->credit_hours <= $course->credit_hours;
            });

            if ($candidates->isEmpty()) {
                CourseComparison::create([
                    'equivalency_request_id' => $request->id,
                    'extracted_course_id' => $extracted->id,
                    'decision' => 'manual_review',
                    'reason' => 'No courses available'
                ]);

                continue;
            }

            $validCourses->push([
                'extracted' => $extracted,
                'candidates' => $candidates->values()
            ]);
        }

        /*
        إرسال Batch واحد للذكاء الاصطناعي
        */
        if ($validCourses->isEmpty()) {
            return;
        }

        $results = $this->askAIBatch(
            $validCourses
        );

        // foreach ($results as $result) {
        //     CourseComparison::create([
        //         'equivalency_request_id' => $request->id,
        //         'extracted_course_id' => $result['extracted_course_id'],
        //         'matched_course_id' => $result['matched_course_id'] ?? null,
        //         'similarity_percentage' => $result['similarity_percentage'] ?? 0,
        //         'reason' => $result['reason'] ?? 'AI suggestion',
        //         'decision' => 'manual_review'
        //     ]);
        // }
        $usedMatchedCourses = [];

        foreach ($results as $result) {

            $matchedId = $result['matched_course_id'] ?? null;


            // منع استخدام نفس مساق الخطة لأكثر من مساق مستخرج
            if (
                $matchedId &&
                in_array($matchedId, $usedMatchedCourses)
            ) {
                continue;
            }


            CourseComparison::create([
                'equivalency_request_id' => $request->id,
                'extracted_course_id' => $result['extracted_course_id'],
                'matched_course_id' => $matchedId,
                'similarity_percentage' => $result['similarity_percentage'] ?? 0,
                'reason' => $result['reason'] ?? 'AI suggestion',
                'decision' => 'manual_review'
            ]);


            if ($matchedId) {
                $usedMatchedCourses[] = $matchedId;
            }
        }
    }

    // private function askAI($extracted, $candidates)
    // {
    //     $agent = new CourseComparisonAgent();
    //     $data = [
    //         'extracted_course' => [
    //             'code' => $extracted->course_code,
    //             'name' => $extracted->course_name,
    //             'hours' => $extracted->credit_hours,
    //         ],

    //         'possible_courses' => $candidates->map(function ($course) {
    //             return [

    //                 'id' => $course->id,
    //                 'code' => $course->course_code,
    //                 'name' => $course->course_name,
    //                 'hours' => $course->credit_hours,
    //             ];
    //         })
    //             ->values()
    //             ->toArray()
    //     ];

    //     $response = $agent->prompt(
    //         json_encode(
    //             $data,
    //             JSON_PRETTY_PRINT
    //         )
    //     );

    //     return $response->structured
    //         ??
    //         json_decode(
    //             $response->text,
    //             true
    //         );
    // }

    private function askAIBatch($courses)
    {
        $payload = [];
        foreach ($courses as $item) {
            $payload[] = [
                "extracted_course" => [
                    "id" => $item['extracted']->id,
                    "name" => $item['extracted']->course_name,
                    "code" => $item['extracted']->course_code,
                    "hours" => $item['extracted']->credit_hours,
                    // "description" => $item['extracted']->description,
                ],

                "possible_courses" => $item['candidates']->map(function ($course) {

                    return [
                        "id" => $course->id,
                        "name" => $course->course_name,
                        "code" => $course->course_code,
                        "hours" => $course->credit_hours,
                        // "description" => $course->description
                    ];
                })

            ];
        }



        // $prompt = "return '
        //     You are an academic course equivalency expert.

        //     You will receive multiple extracted courses.
        //     For each extracted course choose the single best matching study plan course.

        //     Rules:
        //     - A study plan course can only be matched once.
        //     - Return one result for each extracted course.
        //     - Return JSON only.
        //     ';

        //     Return format:
        //     {
        //     \"results\": [
        //     {
        //     \"extracted_course_id\":1,
        //     \"matched_course_id\":10,
        //     \"similarity_percentage\":90,
        //     \"reason\":\"similar content\"
        //     }
        //     ]
        //     }

        //     Courses:

        //     " . json_encode($payload);
        $prompt = <<<PROMPT
            You are an academic course equivalency expert.

            You will receive multiple extracted courses.

            For each extracted course choose the single best matching study plan course.

            Rules:
            - A study plan course can only be matched once.
            - Return one result for each extracted course.
            - Return ONLY valid JSON.

            Format:

            {
            "results":[
                {
                "extracted_course_id":1,
                "matched_course_id":10,
                "similarity_percentage":90,
                "reason":"..."
                }
            ]
            }

            Courses:

            PROMPT;

            $prompt .= json_encode($payload, JSON_UNESCAPED_UNICODE);
        $agent = new CourseComparisonAgent();
        // dump(strlen($prompt));
        // dump(substr($prompt, 0, 500));
        $response = $agent->prompt(
            prompt: $prompt,

            provider: Lab::Gemini,
            // model: 'openai/gpt-oss-120b'
            // model: 'llama-3.3-70b-versatile'
        );
        return $response->structured['results'] ?? [];
    }
}
