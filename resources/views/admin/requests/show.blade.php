@extends('layouts.app')

@section('title', 'Request Details - UniCert Equivalency')

@section('content')
    <!-- Page Header & Actions -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 text-primary hover:underline mb-2 transition-all">
                    <span class="material-symbols-outlined">arrow_back</span>
                    <span class="font-label-md">
                        Back to Requests
                    </span>
                </a>
                <div class="flex items-center gap-4">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface">Request Details</h2>
                    <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-md">
                        {{ ucfirst($requestModel->status) }}
                    </span>
                </div>
                <p class="text-on-surface-variant font-body-md mt-1">
                    Application ID: #{{ $requestModel->id }}
                </p>
            </div>
            @if ($requestModel->status === 'pending')
                <form action="{{ route('admin.requests.analyze', $requestModel->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md shadow-md hover:opacity-90 transition-all active:scale-95">
                        Analyze Certificate
                    </button>
                </form>
            @elseif($requestModel->status === 'processing')
                <div class="flex flex-wrap gap-3">
                    <button type="button"
                        class="px-6 py-2.5 border border-error text-error rounded-lg font-label-md hover:bg-error-container transition-all active:scale-95">
                        Reject
                    </button>

                    <button type="button"
                        class="px-6 py-2.5 border border-primary text-primary rounded-lg font-label-md hover:bg-surface-container-low transition-all active:scale-95">
                        Request Revision
                    </button>

                    <button type="button"
                        class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md shadow-md hover:opacity-90 transition-all active:scale-95">
                        Approve Request
                    </button>
                </div>
            @endif
        </div>

        <!-- Content Bento Grid -->
        <div class="bento-grid">
            <!-- Section: Student Identification & Academic Records -->
            <section class="col-span-12 lg:col-span-8 space-y-6">
                <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl">
                    <h3 class="font-headline-md text-headline-md text-primary border-b border-outline-variant pb-4 mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">person</span>
                        Student Identification
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
                        <div>
                            <label class="block font-label-sm text-on-surface-variant mb-1">Full Student Name</label>
                            <p class="font-body-lg text-body-lg text-on-surface font-medium">{{ $requestModel->student_name }}</p>
                        </div>
                        <div>
                            <label class="block font-label-sm text-on-surface-variant mb-1">National Identification ID</label>
                            <p class="font-body-lg text-body-lg text-on-surface font-medium">{{ $requestModel->national_id }}</p>
                        </div>
                        <div>
                            <label class="block font-label-sm text-on-surface-variant mb-1">Previous Student Number</label>
                            <p class="font-body-lg text-body-lg text-on-surface font-medium">
                                {{ $requestModel->previous_student_number ?? '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Section: Academic Records -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Previous Record -->
                    <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl">
                        <h3 class="font-headline-md text-headline-md text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined">history_edu</span>
                            Previous Academic Record
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">University</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $requestModel->previous_university }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">College</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $requestModel->previous_college }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">Major</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $requestModel->previous_major }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Target Enrollment -->
                    <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl bg-primary-container/[0.03]">
                        <h3 class="font-headline-md text-headline-md text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined">target</span>
                            Target Enrollment
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">Target College</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $requestModel->targetCollege->name }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">Target Major</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $requestModel->targetMajor->name }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Extracted Courses Table -->
                @if ($requestModel->extractedCourses->count())
                    <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl mt-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant pb-4 mb-6">
                            <h3 class="font-headline-md text-headline-md text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined">fact_check</span>
                                Extracted Courses
                            </h3>
                            <div>
                                <a href="{{route('admin.requests.compare',$requestModel->id)}}" class="inline-flex items-center justify-center px-5 py-2 bg-primary text-white font-label-md rounded-lg shadow-sm hover:opacity-90 transition-all active:scale-95">
                                    Compare With Study Plan
                                </a>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-outline-variant text-on-surface-variant font-label-md">
                                        <th class="p-3 pl-0">Code</th>
                                        <th class="p-3">Course Name</th>
                                        <th class="p-3">Credit Hours</th>
                                        <th class="p-3">Grade</th>
                                        <th class="p-3 pr-0">Semester</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant/50 font-body-md text-on-surface">
                                    @foreach ($requestModel->extractedCourses as $course)
                                        <tr>
                                            <td class="p-3 pl-0 font-medium">{{ $course->course_code }}</td>
                                            <td class="p-3">{{ $course->course_name }}</td>
                                            <td class="p-3">{{ $course->credit_hours }}</td>
                                            <td class="p-3">
                                                <span class="inline-block bg-surface-container-high px-2..5 py-0.5 rounded font-medium">
                                                    {{ $course->grade }}
                                                </span>
                                            </td>
                                            <td class="p-3 pr-0 text-on-surface-variant">{{ $course->semester }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </section>

            <!-- Section: Documentation & Info -->
            <aside class="col-span-12 lg:col-span-4 space-y-6">
                <!-- Document Preview -->
                <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl flex flex-col h-full">
                    <h3 class="font-headline-md text-headline-md text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">attachment</span>
                        Documentation
                    </h3>
                    <div class="relative group rounded-xl overflow-hidden border border-outline-variant bg-surface-container-lowest aspect-[3/4] mb-4">
                        @php
                            $fileUrl = asset('storage/' . $requestModel->transcript);
                            $extension = pathinfo($requestModel->transcript, PATHINFO_EXTENSION);
                        @endphp

                        @if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                            {{-- Image Preview --}}
                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover" alt="Academic Transcript">
                        @elseif(strtolower($extension) === 'pdf')
                            {{-- PDF Preview --}}
                            <iframe src="{{ $fileUrl }}" class="w-full h-full" frameborder="0"></iframe>
                        @else
                            <div class="flex flex-col items-center justify-center h-full">
                                <span class="material-symbols-outlined text-5xl text-outline-variant">
                                    description
                                </span>
                                <p class="mt-3 text-on-surface-variant">
                                    Unsupported file format
                                </p>
                            </div>
                        @endif
                    </div>
                    <a href="{{ asset('storage/' . $requestModel->transcript) }}" target="_blank"
                        class="text-primary hover:bg-primary-container p-2 rounded-lg transition-colors inline-flex justify-center items-center gap-2 border border-outline-variant">
                        <span class="material-symbols-outlined">download</span>
                        <span class="font-label-md">Download Transcript</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // تأثير التحويم الديناميكي للبطاقات مع المحافظة على ثبات عناصر الواجهة
            const cards = document.querySelectorAll('.bento-grid section > div, .bento-grid aside > div');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-4px)';
                    card.style.boxShadow = '0 12px 32px rgba(26, 65, 115, 0.08)';
                    card.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                    card.style.boxShadow = 'none';
                });
            });
        });
    </script>
@endpush
