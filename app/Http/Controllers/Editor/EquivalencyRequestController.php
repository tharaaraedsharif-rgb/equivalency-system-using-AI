<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\College;
use Illuminate\Http\Request;
use App\Models\EquivalencyRequest;
use Illuminate\Support\Facades\Auth;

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

        $data['status'] = 'pending';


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
            'editor'
        ]);


        return view('admin.requests.show', [
            'request' => $equivalencyRequest
        ]);
    }

    public function analyze(EquivalencyRequest $request)
    {

        // تغيير الحالة أثناء المعالجة

        $request->update([
            'status' => 'processing'
        ]);


        /*
            هنا لاحقًا:
            - إرسال الملف إلى OpenAI
            - استقبال JSON
            - تخزين المواد في extracted_courses
        */


        // مؤقتًا للتجربة

        $request->update([
            'status' => 'completed'
        ]);


        return back()
            ->with('success', 'Certificate analyzed successfully');

    }
}
