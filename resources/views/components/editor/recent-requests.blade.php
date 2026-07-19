{{-- <div class="col-span-12 lg:col-span-8 bg-white border border-outline-variant rounded-xl overflow-hidden flex flex-col shadow-sm"> --}}

<div class="p-6 border-b border-outline-variant flex justify-between items-center">

    <h2 class="font-headline-md text-headline-md text-primary">
        Recent Requests
    </h2>

    <button class="text-primary font-label-md flex items-center hover:underline">
        View all
        <span class="material-symbols-outlined ml-1 text-sm">
            arrow_forward
        </span>
    </button>

</div>


<div class="overflow-x-auto">

    <table class="w-full text-left border-collapse">

        <thead>

            <tr class="bg-surface-container-low text-on-surface-variant font-label-sm uppercase tracking-wider">

                <th class="px-6 py-4">
                    Applicant
                </th>

                <th class="px-6 py-4">
                    University
                </th>

                <th class="px-6 py-4">
                    Status
                </th>

                <th class="px-6 py-4 text-right">
                    Date
                </th>
                @if ($role === 'admin')
                    <th class="px-6 py-4 text-right">Request Details</th>
                    <th class="px-6 py-4 text-right">
                        Action
                    </th>
                @endif

            </tr>

        </thead>


        <tbody class="divide-y divide-outline-variant">


            @forelse($requests as $request)
                <tr class="hover:bg-surface-container-low/50 transition-colors">


                    <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                            <div
                                class="w-8 h-8 rounded-full bg-primary-container/30 text-primary flex items-center justify-center font-bold text-xs">

                                {{ strtoupper(substr($request->student_name, 0, 2)) }}

                            </div>


                            <span class="font-bold">
                                {{ $request->student_name }}
                            </span>

                        </div>

                    </td>



                    <td class="px-6 py-4 text-on-surface-variant">

                        {{ $request->previous_university }}

                    </td>



                    <td class="px-6 py-4">

                        @if ($request->status == 'pending')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        @elseif($request->status == 'processing')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                Processing
                            </span>
                        @elseif($request->status == 'completed')
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                Completed
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-800">
                                Rejected
                            </span>
                        @endif


                    </td>



                    <td class="px-6 py-4 text-right text-on-surface-variant">

                        {{ $request->created_at->format('M d, Y') }}

                    </td>
                    @if ($role === 'admin')
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.requests.show', $request->id) }}"
                                class="text-primary hover:underline flex items-center gap-1">

                                View Details

                                <span class="material-symbols-outlined text-sm">
                                    arrow_forward
                                </span>

                            </a>
                        </td>
                        <td class="px-6 py-4 text-right">

                            <form action="{{ route('admin.requests.analyze', $request->id) }}" method="POST">

                                @csrf

                                <button type="submit"
                                    class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md shadow-md hover:opacity-90 transition-all active:scale-95">

                                    Analyze Certificate

                                </button>

                            </form>

                        </td>
                    @endif

                </tr>


            @empty


                <tr>

                    <td colspan="4" class="px-6 py-8 text-center text-on-surface-variant">

                        No requests found

                    </td>

                </tr>
            @endforelse


        </tbody>

    </table>
    <div class="p-6 border-t border-outline-variant">

        {{ $requests->links() }}

    </div>
</div>

{{-- </div> --}}
