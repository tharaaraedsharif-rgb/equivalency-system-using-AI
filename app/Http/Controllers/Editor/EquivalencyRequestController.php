<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\College;
use Illuminate\Http\Request;
use App\Models\EquivalencyRequest;
use App\Services\CourseComparisonService;
use Illuminate\Support\Facades\Auth;
use App\Models\CourseComparison;
// use App\Jobs\RunCourseComparisonJob;

use App\Services\TranscriptAnalyzerService;

class EquivalencyRequestController extends Controller
{
    public function create()
    {

        $colleges = College::orderBy('name')->get();
        return view('editor.requests.create', compact('colleges'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_name' => 'required|string|max:255',
            'national_id' => 'required|string|max:50',
            'previous_student_number' => 'nullable|string|max:50',
            'previous_university' => 'required|string|max:255',
            'previous_college' => 'required|string|max:255',
            'previous_major' => 'required|string|max:255',
            'target_college_id' => 'required|exists:colleges,id',
            'target_major_id' => 'required|exists:majors,id',
            'transcript' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);


        if ($request->hasFile('transcript')) {
            $data['transcript'] =
                $request->file('transcript')
                ->store('transcripts', 'public');
        }


        $data['editor_id'] = Auth::id();
        $data['decision'] = 'pending';
        EquivalencyRequest::create($data);
        return redirect()
            ->route('editor.dashboard')
            ->with('success', 'تم إرسال طلب المعادلة بنجاح');
    }

    public function show(EquivalencyRequest $equivalencyRequest)
    {
        $equivalencyRequest->load([
            'targetCollege',
            'targetMajor',
            'extractedCourses',
        ]);

        return view('admin.requests.show', [
            'requestModel' => $equivalencyRequest,
        ]);
    }


    public function analyze(EquivalencyRequest $request, TranscriptAnalyzerService $analyzer)
    {

        set_time_limit(1200);
        $result = $analyzer->analyze(
            $request->transcript
        );

        $request->update([
            'decision' => 'processing'
        ]);
        // $result = $service->analyze($path);

        if (!empty($result['error'])) {
            return back()->with(
                'error',
                $result['error']
            );
        }
        foreach ($result['courses'] as $course) {
            $request->extractedCourses()->create([
                'course_code' => $course['course_code'] ?? null,
                'course_name' => $course['course_name'],
                'credit_hours' => $course['credit_hours'] ?? null,
                'grade' => $course['grade'] ?? null,
                'semester' => $course['semester'] ?? null,
            ]);
        }

        return back()
            ->with('success', 'Certificate analyzed');
    }


    public function compare(EquivalencyRequest $request)
    {

        $request->load([
            'extractedCourses',
            'targetMajor.studyPlanCourses',
            'comparisons.extractedCourse',
            'comparisons.matchedCourse',
        ]);

        return view('admin.requests.compare', compact('request'));
    }

    public function runComparison(EquivalencyRequest $request, CourseComparisonService $service)
    {

        set_time_limit(600);

        try {

            $request->update([
                'status' => 'processing'
            ]);


            $service->compare($request);


            $request->update([
                'status' => 'completed'
            ]);


            return back()->with(
                'success',
                'Comparison completed successfully.'
            );
        } catch (\Laravel\Ai\Exceptions\RateLimitedException $e) {


            $request->update([
                'status' => 'pending'
            ]);


            return back()->with(
                'error',
                'AI service is currently busy. Please try again later.'
            );
        } catch (\Throwable $e) {

            $request->update([
                'status' => 'pending'
            ]);

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }


    public function acceptComparison(CourseComparison $comparison)
    {
        $comparison->update([
            'decision' => 'accepted'
        ]);


        return response()->json([
            'success' => true,
            'decision' => 'Accepted'
        ]);
    }

    public function rejectComparison(CourseComparison $comparison)
    {

        $comparison->update([
            'decision' => 'rejected'
        ]);


        return response()->json([
            'success' => true,
            'decision' => 'Rejected'
        ]);
    }

    public function comparisonResults(EquivalencyRequest $request)
    {
        $request->load([
            'comparisons.extractedCourse',
            'comparisons.matchedCourse',
        ]);

        return view(
            'admin.requests.comparison-results',
            compact('request')
        );
    }
}
