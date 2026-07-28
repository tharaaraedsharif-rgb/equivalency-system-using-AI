<meta name="csrf-token" content="{{ csrf_token() }}">
<h2>AI Comparison Results</h2>

<a href="{{ route('admin.requests.compare', $request->id) }}">← Back to Comparison</a>

<div class="bg-white rounded-xl shadow p-6 mt-5">
    <table class="w-full border">
        <thead>
            <tr class="border-b">
                <th class="p-3">Student Course</th>
                <th class="p-3">Suggested Course</th>
                <th class="p-3">Similarity</th>
                <th class="p-3">Reason</th>
                <th class="p-3">Decision</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($request->comparisons as $comparison)
                <tr id="comparison-{{ $comparison->id }}" class="border-b">
                    <td class="p-3">{{ $comparison->extractedCourse->course_name }} <br>
                        <small>{{ $comparison->extractedCourse->course_code }}</small>
                    </td>
                    <td class="p-3">
                        @if ($comparison->matchedCourse)
                            {{ $comparison->matchedCourse->course_name }}
                            <br>
                            <small>{{ $comparison->matchedCourse->course_code }}</small>
                        @else
                            <span class="text-gray-500">No Match</span>
                        @endif
                    </td>
                    <td class="p-3">
                        @if ($comparison->similarity_percentage)
                            {{ $comparison->similarity_percentage }}%
                        @else
                            -
                        @endif
                    </td>
                    <td class="p-3">{{ $comparison->reason }}</td>
                    <td id="decision-{{ $comparison->id }}" class="p-3">
                        @if ($comparison->decision == 'manual_review')
                            <button onclick="updateDecision({{ $comparison->id }}, 'accept')"
                                class="bg-green-600 text-white px-3 py-1 rounded">Accept</button>
                            <button onclick="updateDecision({{ $comparison->id }}, 'reject')"
                                class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
                        @else
                            <span class="font-semibold">{{ ucfirst($comparison->decision) }} </span>
                        @endif
                    </td>
                    {{-- <td id="decision-{{ $comparison->id }}" class="p-3">
                    @if ($comparison->decision == 'manual_review')
                        <form method="POST" action="{{ route('admin.comparisons.accept',$comparison->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded"> Accept </button>
                        </form>
                        <form method="POST" action="{{ route('admin.comparisons.reject',$comparison->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Reject</button>
                        </form>
                    @else
                        <span class="font-semibold">{{ ucfirst($comparison->decision) }}</span>
                    @endif
                </td> --}}
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<script>
    function updateDecision(id, action) {
        fetch(`/admin/comparisons/${id}/${action}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .content,
                    'Accept': 'application/json'
                }
            })

            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    let cell =
                        document.getElementById(
                            `decision-${id}`
                        );
                    cell.innerHTML =
                        `
                <span class="font-semibold">
                    ${data.decision}
                </span>
            `;
                }
            })

            .catch(error => {
                console.error(error);
            });
    }
</script>
