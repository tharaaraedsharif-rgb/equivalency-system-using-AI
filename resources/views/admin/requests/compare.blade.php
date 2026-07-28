<h2>Compare Courses</h2>


<h3>Extracted Courses</h3>


<table>
    @foreach ($request->extractedCourses as $course)
        <tr>
            <td>{{ $course->course_code }}</td>
            <td>{{ $course->course_name }}</td>
            <td>{{ $course->credit_hours }}</td>
        </tr>
    @endforeach
</table>



<form method="POST" action="{{ route('admin.requests.runCompare', $request->id) }}" class="inline">
    @csrf
    <button class="bg-green-600 text-white px-5 py-2 rounded">Run AI Comparison</button>
</form>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@if ($request->comparisons->count())
    <a href="{{ route('admin.requests.comparisonResults', $request->id) }}"
        class="bg-blue-600 text-white px-5 py-2 rounded inline-block ml-2">
        View Comparison Results
    </a>
@endif
