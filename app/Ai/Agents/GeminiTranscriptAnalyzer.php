<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;


class GeminiTranscriptAnalyzer implements
    Agent,
    Conversational,
    HasTools,
    HasStructuredOutput
{

    use Promptable;


    public function instructions(): Stringable|string
    {
        return '
        You are an academic transcript analyzer.

        Extract all courses from the transcript.

        Return only JSON.
        ';
    }



    public function schema(JsonSchema $schema): array
    {
        return [

            'courses' => $schema->array()
                ->items(

                    $schema->object([

                        'course_code' =>
                            $schema->string(),

                        'course_name' =>
                            $schema->string(),

                        'credit_hours' =>
                            $schema->integer(),

                        'grade' =>
                            $schema->string(),

                        'semester' =>
                            $schema->string(),

                    ])

                )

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
