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
                        {{ ucfirst($request->status) }}
                    </span>
                    {{-- <span class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full font-label-md">Pending Review</span> --}}
                </div>
                <p class="text-on-surface-variant font-body-md mt-1">
                    Application ID: #{{ $request->id }}
                </p>
                {{-- <p class="text-on-surface-variant font-body-md mt-1">Application ID: #REQ-94281-2024</p> --}}
            </div>
            @if ($request->status === 'pending')
                <form action="{{ route('admin.requests.analyze', $request->id) }}" method="POST">

                    @csrf

                    <button type="submit"
                        class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md shadow-md hover:opacity-90 transition-all active:scale-95">

                        Analyze Certificate

                    </button>

                </form>
            @elseif($request->status === 'processing')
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
            <!-- Section: Student Identification -->
            <section class="col-span-12 lg:col-span-8 space-y-6">
                <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl">
                    <h3
                        class="font-headline-md text-headline-md text-primary border-b border-outline-variant pb-4 mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">person</span>
                        Student Identification
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
                        <div>
                            <label class="block font-label-sm text-on-surface-variant mb-1">Full Student Name</label>
                            <p class="font-body-lg text-body-lg text-on-surface font-medium">{{ $request->student_name }}
                            </p>

                        </div>
                        <div>
                            <label class="block font-label-sm text-on-surface-variant mb-1">National Identification
                                ID</label>
                            <p class="font-body-lg text-body-lg text-on-surface font-medium">{{ $request->national_id }}</p>
                        </div>
                        <div>
                            <label class="block font-label-sm text-on-surface-variant mb-1">Previous Student Number</label>
                            <p class="font-body-lg text-body-lg text-on-surface font-medium">
                                {{ $request->previous_student_number ?? '-' }}</p>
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
                                    {{ $request->previous_university }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">College</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $request->previous_college }}
                                </p>
                            </div>
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">Major</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $request->previous_major }}
                                </p>
                            </div>
                            {{-- <div class="bg-surface-container-low p-3 rounded-lg flex items-center justify-between">
                                <span class="text-on-surface-variant font-label-md">Total GPA</span>
                                <span class="font-bold text-primary">3.82 / 4.00</span>
                            </div> --}}
                        </div>
                    </div>

                    <!-- Target Enrollment -->
                    <div
                        class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl bg-primary-container/[0.03]">
                        <h3 class="font-headline-md text-headline-md text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined">target</span>
                            Target Enrollment
                        </h3>
                        <div class="space-y-4">
                            {{-- <div>
                                <label class="block font-label-sm text-on-surface-variant">Target University</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">{{ $request->targetCollege->name }}</p>
                            </div> --}}
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">Target College</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $request->targetCollege->name }}</p>
                            </div>
                            <div>
                                <label class="block font-label-sm text-on-surface-variant">Target Major</label>
                                <p class="font-body-md text-body-md text-on-surface font-medium">
                                    {{ $request->targetMajor->name }}
                                </p>
                            </div>
                            {{-- <div class="bg-secondary-container p-3 rounded-lg flex items-center justify-between">
                                <span class="text-on-secondary-container font-label-md">Entry Semester</span>
                                <span class="font-bold text-on-secondary-container">Fall 2024</span>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section: Documentation & Info -->
            <aside class="col-span-12 lg:col-span-4 space-y-6">
                <!-- Document Preview -->
                <div class="bg-white p-6 shadow-sm border border-outline-variant rounded-xl flex flex-col h-full">
                    <h3 class="font-headline-md text-headline-md text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">attachment</span>
                        Documentation
                    </h3>
                    <div
                        class="relative group rounded-xl overflow-hidden border border-outline-variant bg-surface-container-lowest aspect-[3/4] mb-4">

                        @php
                            $fileUrl = asset('storage/' . $request->transcript);
                            $extension = pathinfo($request->transcript, PATHINFO_EXTENSION);
                        @endphp


                        @if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                            {{-- Image Preview --}}
                            <img src="{{ $fileUrl }}" class="w-full h-full object-cover" alt="Academic Transcript">
                        @elseif(strtolower($extension) === 'pdf')
                            {{-- PDF Preview --}}
                            <iframe src="{{ $fileUrl }}" class="w-full h-full" frameborder="0">
                            </iframe>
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
                    <a href="{{ asset('storage/' . $request->transcript) }}" target="_blank"
                        class="text-primary hover:bg-primary-container p-2 rounded-lg transition-colors">

                        <span class="material-symbols-outlined">
                            download
                        </span>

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
