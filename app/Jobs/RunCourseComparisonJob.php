<?php

namespace App\Jobs;

use App\Models\EquivalencyRequest;
use App\Services\CourseComparisonService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Laravel\Ai\Exceptions\RateLimitedException;


class RunCourseComparisonJob implements ShouldQueue
{
    use Queueable;
    public $requestId;
    public $tries = 3;
    public $backoff = 60;

    public function __construct($requestId)
    {
        $this->requestId = $requestId;
    }

    public function handle(CourseComparisonService $service) {
        $request = EquivalencyRequest::findOrFail(
            $this->requestId
        );

        try {
            $request->update([
                'status' => 'processing'
            ]);
            $service->compare($request);
            $request->update([
                'status' => 'processing'
            ]);

        } catch (RateLimitedException $e) {
            /*
             * Gemini limit reached
             * لا نفشل الطلب
             * نخليه ينتظر إعادة المحاولة
             */
            $request->update([
                'status' => 'processing'
            ]);
            throw $e;
        } catch (\Exception $e) {
            $request->update([
                'status' => 'processing',
                'error_message' => 'AI service is currently busy. Please try again later.'
            ]);
            throw $e;
        }

    }



    public function failed(\Throwable $exception)
    {
        $request = EquivalencyRequest::find($this->requestId);

        if ($request) {
            $request->update([
                'status' => 'rejected',
                'error_message' => $exception->getMessage(),
            ]);
        }
    }
}
