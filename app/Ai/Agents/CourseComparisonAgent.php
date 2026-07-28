<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;

use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

// #[Provider(Lab::Groq)]
class CourseComparisonAgent implements Agent, Conversational, HasTools, HasStructuredOutput
{

    use Promptable;

    public function instructions(): Stringable|string
    {
        return '

        You are an academic course equivalency expert.

        Compare the extracted student course with the provided study plan courses.

        Choose ONLY the best matching course.

        Consider:
        - course name similarity
        - course content similarity
        - academic level
        - credit hours

        Do not decide acceptance.
        Only suggest the best match.

        Return only JSON.

        ';
    }


   public function schema(JsonSchema $schema): array
    {
        return [
            'results' => $schema->array(
                $schema->object(function () use ($schema) {
                    return [
                        'extracted_course_id' => $schema->integer(),
                        'matched_course_id' => $schema->integer(),
                        'similarity_percentage' => $schema->integer(),
                        'reason' => $schema->string(),
                    ];
                })
            ),
        ];
    }


    public function messages(): iterable
    {
        return [];
    }

    public function tools(): iterable
    {
        return [];
    }
}
