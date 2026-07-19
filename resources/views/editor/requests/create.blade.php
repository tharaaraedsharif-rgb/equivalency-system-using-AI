@extends('layouts.app')

@section('title', 'Submit New Equivalency Request | UniVerify')

@section('content')
    <!-- Page Title & Header -->
    <div class="mb-10">
        <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Submit New Equivalency Request</h1>
        <p class="text-body-lg text-on-surface-variant max-w-2xl">Start your qualification verification process. Our
            AI-powered system will analyze your documents to determine equivalence with national standards.</p>
    </div>


    @if ($errors->any())
        <div class="mb-6 p-4 bg-error-container/40 border border-error rounded-xl text-error flex items-start gap-3">
            <!-- أيقونة تحذيرية -->
            <span class="material-symbols-outlined shrink-0 mt-0.5">warning</span>

            <div>
                <h4 class="font-bold text-label-md mb-1">Please correct the following errors:</h4>
                <ul class="list-disc list-inside space-y-1 text-sm opacity-90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    <form action="{{ route('editor.requests.store') }}" method="POST" id="equivalency-form" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Left Column: Form Details -->
            <div class="lg:col-span-7 space-y-gutter">
                <div class="space-y-gutter">

                    <!-- Student Information Section -->
                    <section class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm">
                        <h2 class="text-headline-md font-headline-md text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined">person</span> Student Information
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="flex flex-col gap-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Student Name</label>
                                <input name="student_name" value="{{ old('student_name') }}"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    placeholder="As shown on ID" type="text" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">National ID</label>
                                <input name="national_id" value="{{ old('national_id') }}"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    placeholder="1XXXXXXXXX" type="text" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Previous Student
                                    Number</label>
                                <input name="previous_student_number" value="{{ old('previous_student_number') }}"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    placeholder="00000000" type="text" />
                            </div>
                        </div>
                    </section>

                    <!-- Previous Academic Record Section -->
                    <section class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm">
                        <h2 class="text-headline-md font-headline-md text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined">school</span> Previous Academic Record
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Previous University
                                    Name</label>
                                <input name="previous_university" value="{{ old('previous_university') }}"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    placeholder="Search for university" type="text" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Previous College</label>
                                <input name="previous_college" value="{{ old('previous_college') }}"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    type="text" />
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Previous Major</label>
                                <input name="previous_major" value="{{ old('previous_major') }}"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    type="text" />
                            </div>
                        </div>
                    </section>

                    <!-- Target Enrollment Section -->
                    <section class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm">
                        <h2 class="text-headline-md font-headline-md text-primary mb-6 flex items-center gap-2">
                            <span class="material-symbols-outlined">history_edu</span> Target Enrollment
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
                            <div class="flex flex-col gap-2">

                                <label class="text-label-md font-label-md text-on-surface-variant">
                                    Target College
                                </label>
                                <select id="college" name="target_college_id" class="rounded-lg border-outline-variant">

                                    <option value="">Select College</option>

                                    @foreach ($colleges as $college)
                                        <option value="{{ $college->id }}"
                                            >

                                            {{ $college->name }}

                                        </option>
                                    @endforeach

                                </select>
                                {{-- <select name="target_college"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all appearance-none">

                                    <option value="College of Engineering"
                                        {{ old('target_college') == 'College of Engineering' ? 'selected' : '' }}>
                                        College of Engineering
                                    </option>

                                    <option value="College of Computer Science"
                                        {{ old('target_college') == 'College of Computer Science' ? 'selected' : '' }}>
                                        College of Computer Science
                                    </option>

                                    <option value="College of Business Administration"
                                        {{ old('target_college') == 'College of Business Administration' ? 'selected' : '' }}>
                                        College of Business Administration
                                    </option>

                                </select> --}}

                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Target Major</label>
                                {{-- <input name="target_major"
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary py-3 px-4 bg-surface-bright transition-all"
                                    type="text" /> --}}
                                <select id="major" name="target_major_id" class="rounded-lg border-outline-variant">

                                    <option value="">Select Major</option>

                                </select>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Document Upload Section -->
                <section class="bg-white p-8 rounded-xl border border-outline-variant shadow-sm">

                    <h2 class="text-headline-md font-headline-md text-primary mb-6 flex items-center gap-2">
                        <span class="material-symbols-outlined">description</span>
                        Academic Transcript
                    </h2>


                    <div class="border-2 border-dashed border-outline-variant rounded-xl p-12 text-center hover:border-primary transition-all cursor-pointer bg-surface-bright group"
                        id="drop-zone">

                        <span
                            class="material-symbols-outlined text-outline-variant group-hover:text-primary transition-colors mb-4 block"
                            style="font-size: 48px;">
                            upload_file
                        </span>


                        <p class="font-headline-md text-on-surface mb-2">
                            Upload transcript
                        </p>


                        <p class="text-body-md text-on-surface-variant mb-6">
                            Supports PDF, JPG, PNG (Max 10 MB)
                        </p>


                        <button type="button"
                            class="bg-primary text-on-primary px-8 py-3 rounded-lg font-bold hover:opacity-90 active:scale-95 transition-all">
                            Browse Files
                        </button>


                        <input type="file" name="transcript" id="file-input" class="hidden"
                            accept=".pdf,.jpg,.jpeg,.png">

                    </div>



                    <div class="mt-6 flex flex-col gap-3 hidden" id="file-preview">

                        <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200">

                            <div class="flex items-center gap-3">

                                <span class="material-symbols-outlined text-green-600">
                                    check_circle
                                </span>


                                <div>

                                    <p class="text-label-md font-label-md text-green-700">
                                        File selected successfully
                                    </p>


                                    <span class="text-sm text-on-surface" id="file-name-display">
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </section>


                <script>
                    const dropZone = document.getElementById('drop-zone');
                    const fileInput = document.getElementById('file-input');
                    const filePreview = document.getElementById('file-preview');
                    const fileNameDisplay = document.getElementById('file-name-display');


                    dropZone.addEventListener('click', () => {

                        fileInput.click();

                    });


                    fileInput.addEventListener('change', function() {

                        if (this.files.length > 0) {

                            fileNameDisplay.textContent = this.files[0].name;

                            filePreview.classList.remove('hidden');

                        }

                    });
                </script>

            </div>

            <!-- Right Column: AI Analysis Visualization -->
            <div class="lg:col-span-5">
                <aside class="space-y-gutter">
                    <section class="bg-primary text-on-primary p-8 rounded-xl shadow-xl overflow-hidden relative">
                        <div class="absolute -top-12 -right-12 w-48 h-48 bg-secondary rounded-full opacity-20 blur-3xl">
                        </div>
                        <div
                            class="absolute -bottom-12 -left-12 w-48 h-48 bg-primary-container rounded-full opacity-20 blur-3xl">
                        </div>
                        <div class="relative z-10">
                            <h3 class="text-headline-md font-headline-md mb-4 flex items-center gap-2">
                                <span class="material-symbols-outlined">verified_user</span> Application Stages
                            </h3>
                            <p class="text-body-md text-on-primary-container mb-8">Your request will be processed and
                                securely stored in the national equivalency database.</p>
                            <div class="space-y-6">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="mt-1 w-8 h-8 rounded-full border-2 border-on-primary-container flex items-center justify-center text-label-sm shrink-0">
                                        1</div>
                                    <div>
                                        <p class="font-bold text-label-md">Data Encryption</p>
                                        <p class="text-label-sm text-on-primary-container opacity-80">All documents are
                                            encrypted using AES-256 standards.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div
                                        class="mt-1 w-8 h-8 rounded-full border-2 border-on-primary-container flex items-center justify-center text-label-sm shrink-0">
                                        2</div>
                                    <div>
                                        <p class="font-bold text-label-md">Registrar Review</p>
                                        <p class="text-label-sm text-on-primary-container opacity-80">Manual verification
                                            by certified university registrars.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div
                                        class="mt-1 w-8 h-8 rounded-full border-2 border-on-primary-container flex items-center justify-center text-label-sm shrink-0">
                                        3</div>
                                    <div>
                                        <p class="font-bold text-label-md">Final Certificate</p>
                                        <p class="text-label-sm text-on-primary-container opacity-80">Issuance of the
                                            digital equivalency certificate.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Analysis Ready Card -->
                    <div class="bg-surface-container-high p-8 rounded-xl border border-primary border-dashed opacity-95">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="p-3 bg-primary text-on-primary rounded-full">
                                <span class="material-symbols-outlined">cloud_done</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-primary">Ready to Submit</h4>
                                <p class="text-label-sm text-on-surface-variant">Your documents are ready for secure
                                    storage</p>
                            </div>
                        </div>
                        <button type="submit"
                            class="w-full bg-primary text-on-primary py-4 rounded-xl font-bold text-headline-md hover:scale-[1.02] active:scale-95 transition-all shadow-lg flex items-center justify-center gap-3"
                            id="submit-btn">
                            Submit Request <span class="material-symbols-outlined">send</span>
                        </button>
                        <p class="text-center text-label-sm text-on-surface-variant mt-4">By clicking submit, you agree to
                            our verification terms.</p>
                    </div>
                </aside>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const college = document.getElementById('college');
        const major = document.getElementById('major');

        college.addEventListener('change', async function() {

            major.innerHTML = '<option value="">Loading...</option>';

            if (!this.value) {

                major.innerHTML = '<option value="">Select Major</option>';
                return;
            }

            // const response = await fetch(`/majors/${this.value}`);
            const response = await fetch(`/editor/majors/${this.value}`);
            const majors = await response.json();

            major.innerHTML = '<option value="">Select Major</option>';

            majors.forEach(item => {

                major.innerHTML += `
            <option value="${item.id}">
                ${item.name}
            </option>
        `;

            });

        });
    </script>
    <script>
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const fileNameDisplay = document.getElementById('file-name-display');
        const filePreview = document.getElementById('file-preview');


        dropZone.addEventListener('click', () => {
            fileInput.click();
        });


        fileInput.addEventListener('change', function() {

            if (this.files.length > 0) {

                fileNameDisplay.innerText = this.files[0].name;

                filePreview.style.display = 'block';

            }

        });
    </script>
@endpush
