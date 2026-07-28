<?php

// namespace App\Services;

// use App\Ai\Agents\TranscriptAnalyzer;
// use Laravel\Ai\Files\StoredImage;
// use Laravel\Ai\Files\StoredDocument;
// use Laravel\Ai\Exceptions\RateLimitedException;

// class TranscriptAnalyzerService
// {

//     public function analyze($path)
//     {

//         $agent = new TranscriptAnalyzer();
//         $extension = pathinfo($path, PATHINFO_EXTENSION);


//         if (in_array(strtolower($extension), [
//             'jpg',
//             'jpeg',
//             'png'
//         ])) {

//             $file = new StoredImage(
//                 $path,
//                 'public'
//             );
//         } else {

//             $file = new StoredDocument(
//                 $path,
//                 'public'
//             );
//         }

//         try {
//             $response = $agent->prompt(
//                 'Analyze this academic transcript and extract courses.',
//                 attachments: [
//                     $file
//                 ]
//             );


//             $result = $response->structured ?? json_decode(
//                 $response->text,
//                 true
//             );

//             return [
//                 'courses' => $result['courses'] ?? []
//             ];
//         } catch (RateLimitedException $e) {

//             return [
//                 'error' => 'AI limit reached. Please try again later.'
//             ];
//         }
//     }
// }
// <?php

namespace App\Services;


use App\Ai\Agents\TranscriptAnalyzer;
use App\Ai\Agents\GeminiTranscriptAnalyzer;

use Laravel\Ai\Files\StoredImage;
use Laravel\Ai\Files\StoredDocument;

use Laravel\Ai\Exceptions\RateLimitedException;


class TranscriptAnalyzerService
{


    public function analyze($path)
    {

        try {

            return $this->analyzeWithOpenAI($path);


        } catch (\Exception $e)
        {
            return $this->analyzeWithGemini($path);
        }

    }



    private function analyzeWithOpenAI($path)
    {

        $agent = new TranscriptAnalyzer();


        $file = $this->prepareFile($path);



        $response = $agent->prompt(

            'Analyze this academic transcript and extract courses.',

            attachments:[
                $file
            ]

        );
        // dd($response);


        $result = $response->structured ?? json_decode(
            $response->text,
            true
        );



        return [

            'courses'=>$result['courses'] ?? []

        ];

    }





    private function analyzeWithGemini($path)
    {


        $agent = new GeminiTranscriptAnalyzer();



        $file = $this->prepareFile($path);



        $response = $agent->prompt(

            'Analyze this academic transcript and extract courses.',

            attachments:[
                $file
            ]

        );



        $result = $response->structured ?? json_decode(
            $response->text,
            true
        );



        return [

            'courses'=>$result['courses'] ?? []

        ];

    }





    private function prepareFile($path)
    {


        $extension = strtolower(
            pathinfo($path, PATHINFO_EXTENSION)
        );



        if(in_array($extension,[

            'jpg',
            'jpeg',
            'png'

        ])) {


            return new StoredImage(
                $path,
                'public'
            );

        }



        return new StoredDocument(
            $path,
            'public'
        );

    }



}
