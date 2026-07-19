<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>UniVerify | Department Head Dashboard</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&amp;family=Noto+Sans:wght@400;500&amp;display=swap"
        rel="stylesheet">
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "primary": "#002b57",
                        "on-primary": "#ffffff",
                        "primary-container": "#1a4173",
                        "on-primary-container": "#8caee7",
                        "secondary": "#2c5fa0",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#8ab8ff",
                        "on-secondary-container": "#064787",
                        "tertiary": "#252c33",
                        "tertiary-container": "#3b424a",
                        "surface": "#f8f9ff",
                        "surface-bright": "#f8f9ff",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#eff4ff",
                        "surface-container": "#e5eeff",
                        "surface-container-high": "#dce9ff",
                        "surface-container-highest": "#d3e4fe",
                        "outline": "#737780",
                        "outline-variant": "#c3c6d0",
                        "on-surface": "#0b1c30",
                        "on-surface-variant": "#43474f"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.5rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-md": "16px",
                        "gutter": "24px",
                        "unit": "8px",
                        "stack-sm": "8px",
                        "margin-desktop": "32px",
                        "container-max": "1280px",
                        "margin-mobile": "16px",
                        "stack-lg": "24px"
                    },
                    "fontFamily": {
                        "label-md": ["Noto Sans"],
                        "body-md": ["Noto Sans"],
                        "headline-lg": ["Be Vietnam Pro"],
                        "headline-md": ["Be Vietnam Pro"],
                        "display-lg": ["Be Vietnam Pro"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {
                            "lineHeight": "1.4",
                            "fontWeight": "500"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "1.4",
                            "letterSpacing": "0.01em",
                            "fontWeight": "500"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "1.4",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(26, 65, 115, 0.04);
            transition: all 0.3s ease;
        }

        .card-shadow:hover {
            box-shadow: 0 4px 12px rgba(26, 65, 115, 0.08);
            transform: translateY(-2px);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #d3e4fe;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-surface-bright font-body-md text-on-surface custom-scrollbar">
    <!-- TopNavBar -->
    <header class="bg-surface-container-lowest border-b border-outline-variant sticky top-0 z-50">
        <div class="flex justify-between items-center px-gutter py-4 w-full max-w-container-max mx-auto">
            <div class="flex items-center gap-8">
                <span class="text-headline-md font-headline-md font-bold text-primary">UniVerify</span>
                <nav class="hidden md:flex gap-6">
                    <a class="text-primary border-b-2 border-primary pb-1 font-bold text-label-md"
                        href="#">Dashboard</a>
                    <a class="text-on-surface-variant hover:text-primary transition-colors text-label-md"
                        href="#">Applications Index</a>
                    <a class="text-on-surface-variant hover:text-primary transition-colors text-label-md"
                        href="#">Equivalency Rules</a>
                    <a class="text-on-surface-variant hover:text-primary transition-colors text-label-md"
                        href="#">Settings</a>
                </nav>
            </div>
            <div class="flex items-center gap-4">
                <div
                    class="hidden lg:flex items-center bg-surface-container-low rounded-full px-4 py-2 border border-outline-variant/30">
                    <span class="material-symbols-outlined text-outline mr-2 text-[20px]">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-label-md w-48"
                        placeholder="Search applications..." type="text">
                </div>
                <div class="flex items-center gap-2">
                    <button class="p-2 hover:bg-surface-container-low rounded-lg text-on-surface-variant relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-error rounded-full"></span>
                    </button>
                    <div class="h-8 w-px bg-outline-variant mx-1"></div>
                    <div class="relative group/profile">
                        <div class="flex items-center gap-3 ml-2 cursor-pointer group">
                            <img alt="Dr. Sarah Wilson"
                                class="w-10 h-10 rounded-full border-2 border-primary/10 object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcEP5jnROPw4G-HxwQg6Z_54-5sn56pnqIElHYu6OzHCaqps3JR_Dy_m-bq3wW_yHa0N6yYsGYTmgD-GWZAQrZE8uvhqOR6F0OSrNmPqQ1u69xKdAX_TPCe2mpEkHRIRmcUDk2lFlU8BnKCw3-QeEpfmnLWrlBjAM0g9kcz0OHfjze3eayQlNAWyYK5gmd5bVjBq5rNnCYsRQQo0d9A34HVCTbWhUVsPWw9VcvxQTYAKTWNoft9K3tmjhWGEdtdj2NSLHyiWlrWao">
                            <div class="hidden sm:block">
                                <p class="font-label-md text-label-md text-on-surface leading-none">Dr. Sarah Wilson</p>
                                <p class="text-label-sm text-outline">Department Head</p>
                            </div>
                            <span
                                class="material-symbols-outlined text-outline group-hover:text-primary transition-colors">expand_more</span>
                        </div>
                        <!-- Dropdown Menu -->
                        <div
                            class="absolute right-0 mt-2 w-48 bg-surface-container-lowest border border-outline-variant rounded-xl shadow-lg opacity-0 invisible group-hover/profile:opacity-100 group-hover/profile:visible transition-all z-50 overflow-hidden">
                            <div class="py-2">
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-3 text-label-md text-on-surface hover:bg-surface-container-low transition-colors">
                                    <span class="material-symbols-outlined text-[20px] text-primary">person</span>
                                    <span class="">البيانات الشخصية</span>
                                </a>
                                <div class="h-px bg-outline-variant/30 mx-2 my-1"></div>
                                <a href="#"
                                    class="flex items-center gap-3 px-4 py-3 text-label-md text-error hover:bg-error/5 transition-colors">
                                    <span class="material-symbols-outlined text-[20px]">logout</span>
                                    <span class="">تسجيل خروج</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="w-full max-w-container-max mx-auto px-gutter py-stack-lg">
        <!-- Main Action Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary mb-1">Equivalency Dashboard</h1>
                <p class="font-body-md text-on-surface-variant">Review AI-analyzed academic credentials and manage
                    department approvals.</p>
            </div>
            <button
                class="flex items-center justify-center gap-2 bg-primary text-on-primary px-8 py-4 rounded-xl font-label-md text-label-md hover:bg-primary-container transition-all active:scale-95 shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add_circle</span>
                Submit New Equivalency Request
            </button>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Left Column: Metrics & Main Content -->
            <div class="lg:col-span-8 space-y-gutter">
                <!-- Metrics Stats -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-stack-md">
                    <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant card-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-label-sm font-bold text-outline uppercase tracking-wider">Apps
                                Analyzed</span>
                            <span class="material-symbols-outlined text-primary">analytics</span>
                        </div>
                        <p class="text-display-lg font-display-lg text-primary leading-none">42</p>
                        <p class="text-label-sm text-on-surface-variant mt-2 flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm text-emerald-600">trending_up</span>
                            +5 from database
                        </p>
                    </div>
                    <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant card-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-label-sm font-bold text-outline uppercase tracking-wider">Pending
                                Approval</span>
                            <span class="material-symbols-outlined text-secondary">pending_actions</span>
                        </div>
                        <p class="text-display-lg font-display-lg text-secondary leading-none">03</p>
                        <p class="text-label-sm text-on-surface-variant mt-2">Awaiting Head Review</p>
                    </div>
                    <div class="bg-surface-container-lowest p-5 rounded-xl border border-outline-variant card-shadow">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-label-sm font-bold text-outline uppercase tracking-wider">Equivalency
                                Results</span>
                            <span class="material-symbols-outlined text-emerald-600">verified</span>
                        </div>
                        <p class="text-display-lg font-display-lg text-emerald-600 leading-none">28</p>
                        <p class="text-label-sm text-on-surface-variant mt-2">Success Rate: 84%</p>
                    </div>
                </div>
                <!-- Analyzed Results Section -->
                <div
                    class="bg-surface-container-lowest rounded-xl border border-outline-variant card-shadow overflow-hidden">
                    <div
                        class="px-6 py-5 border-b border-outline-variant flex justify-between items-center bg-surface-container-low/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-white">psychology</span>
                            </div>
                            <div>
                                <h2 class="font-headline-md text-headline-md text-primary">Analyzed Results</h2>
                                <p class="text-label-sm text-on-surface-variant">Review AI-proposed equivalencies based
                                    on Similarity Scores</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <!-- Analyzed Item 1 -->
                            <div
                                class="border border-outline-variant rounded-xl p-5 hover:bg-surface-container-low/10 transition-colors">
                                <div class="flex flex-col md:flex-row justify-between gap-4 mb-4">
                                    <div class="flex gap-4">
                                        <div
                                            class="w-12 h-12 rounded-full bg-surface-container flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary">school</span>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-on-surface">MSc Computer Science (Advanced AI
                                                Track)</h3>
                                            <p class="text-label-sm text-outline">Applicant: ID-90241 • Stanford
                                                University • Submitted: Oct 22</p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col items-end">
                                        <div
                                            class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-label-sm font-bold border border-emerald-200 flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                                            92% Similarity Score
                                        </div>
                                        <p class="text-label-sm text-on-surface-variant mt-1">Pending Head Approval</p>
                                    </div>
                                </div>
                                <div class="bg-surface-container-low p-4 rounded-lg mb-4">
                                    <p class="text-label-sm font-bold text-primary uppercase mb-2">Proposed Course
                                        Equivalency:</p>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="bg-white px-3 py-1.5 rounded border border-outline-variant text-label-md">CS501:
                                            Machine Learning</span>
                                        <span class="material-symbols-outlined text-outline">arrow_forward</span>
                                        <span class="bg-primary text-white px-3 py-1.5 rounded text-label-md">CSE-402:
                                            Artificial Intelligence</span>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-3">
                                    <button
                                        class="px-4 py-2 border border-error text-error hover:bg-error/5 rounded-lg text-label-md font-bold transition-colors flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[18px]">close</span> Reject
                                    </button>
                                    <button
                                        class="px-6 py-2 bg-emerald-600 text-white hover:bg-emerald-700 rounded-lg text-label-md font-bold shadow-md shadow-emerald-600/10 transition-colors flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[18px]">check</span> Accept
                                    </button>
                                </div>
                            </div>
                            <!-- Analyzed Item 2 (Processing State) -->
                            <div
                                class="border border-outline-variant/60 border-dashed rounded-xl p-5 bg-surface-container-low/20">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center shrink-0">
                                            <span
                                                class="material-symbols-outlined text-secondary animate-spin">autorenew</span>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-on-surface-variant">BA Architecture &amp; Design
                                            </h3>
                                            <p class="text-label-sm text-outline">Applicant: ID-90245 • University of
                                                Tokyo</p>
                                        </div>
                                    </div>
                                    <span
                                        class="px-3 py-1 rounded-full text-label-sm font-bold bg-blue-50 text-blue-600 border border-blue-100">Analysis
                                        in Progress</span>
                                </div>
                                <div class="w-full bg-surface-container-highest h-2 rounded-full overflow-hidden">
                                    <div class="bg-secondary h-full w-2/3 animate-pulse"></div>
                                </div>
                                <p class="text-label-sm text-on-surface-variant mt-2 italic">Sending request to AI
                                    model via API... Applying OCR and NLP analysis.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Column: Quick Actions & Sidebar -->
            <aside class="lg:col-span-4 space-y-gutter">
                <!-- Status Flow Monitor -->
                <div class="bg-primary text-on-primary rounded-xl p-6 card-shadow">
                    <h3 class="font-label-md text-label-md uppercase tracking-widest opacity-80 mb-6">Workflow Status
                    </h3>
                    <div class="space-y-6 relative">
                        <div class="absolute left-[11px] top-2 bottom-2 w-0.5 bg-white/20"></div>
                        <div class="flex items-start gap-4 relative">
                            <div
                                class="w-6 h-6 rounded-full bg-emerald-500 border-4 border-white/20 flex items-center justify-center shrink-0 z-10">
                                <span class="material-symbols-outlined text-white text-[12px] font-bold">check</span>
                            </div>
                            <div>
                                <p class="font-bold text-label-md">Submit Request</p>
                                <p class="text-label-sm opacity-70">Application successfully stored in DB</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 relative">
                            <div
                                class="w-6 h-6 rounded-full bg-emerald-500 border-4 border-white/20 flex items-center justify-center shrink-0 z-10">
                                <span class="material-symbols-outlined text-white text-[12px] font-bold">check</span>
                            </div>
                            <div>
                                <p class="font-bold text-label-md">AI Analysis</p>
                                <p class="text-label-sm opacity-70">Similarity score calculated via API</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 relative">
                            <div
                                class="w-6 h-6 rounded-full bg-white border-4 border-primary-container flex items-center justify-center shrink-0 z-10">
                                <div class="w-2 h-2 bg-primary rounded-full animate-ping"></div>
                            </div>
                            <div>
                                <p class="font-bold text-label-md">Awaiting Head Approval</p>
                                <p class="text-label-sm opacity-70">Current step: Department Head Review</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 relative">
                            <div
                                class="w-6 h-6 rounded-full bg-primary-container border-2 border-white/20 flex items-center justify-center shrink-0 z-10">
                            </div>
                            <div>
                                <p class="font-bold text-label-md opacity-50">Update Database</p>
                                <p class="text-label-sm opacity-30">Final verification record entry</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Quick Actions Panel -->
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant card-shadow p-6">
                    <h3 class="font-headline-md text-headline-md text-primary mb-6">Management Actions</h3>
                    <div class="space-y-4">
                        <button
                            class="w-full flex items-center p-4 rounded-xl border border-outline-variant hover:bg-primary hover:text-on-primary group transition-all">
                            <div
                                class="w-12 h-12 rounded-lg bg-surface-container-low group-hover:bg-white/20 flex items-center justify-center mr-4">
                                <span
                                    class="material-symbols-outlined text-primary group-hover:text-white">list_alt</span>
                            </div>
                            <div class="text-left">
                                <p class="font-label-md text-label-md leading-tight">View Applications Index</p>
                                <p class="text-label-sm opacity-60">Full records search &amp; filter</p>
                            </div>
                        </button>
                        <button
                            class="w-full flex items-center p-4 rounded-xl border border-outline-variant hover:bg-secondary hover:text-on-primary group transition-all">
                            <div
                                class="w-12 h-12 rounded-lg bg-surface-container-low group-hover:bg-white/20 flex items-center justify-center mr-4">
                                <span
                                    class="material-symbols-outlined text-secondary group-hover:text-white">database</span>
                            </div>
                            <div class="text-left">
                                <p class="font-label-md text-label-md leading-tight">Update Database</p>
                                <p class="text-label-sm opacity-60">Manual override &amp; sync</p>
                            </div>
                        </button>
                    </div>
                    <div class="mt-8 pt-6 border-t border-outline-variant">
                        <p class="text-label-sm font-bold text-on-surface-variant mb-4 uppercase tracking-widest">
                            Resources</p>
                        <ul class="space-y-3">
                            <li class="">
                                <a class="flex items-center text-primary hover:text-secondary transition-colors font-label-md text-label-md"
                                    href="#">
                                    <span class="material-symbols-outlined mr-2 text-xl">policy</span>
                                    Equivalency Conditions Policy
                                </a>
                            </li>
                            <li class="">
                                <a class="flex items-center text-primary hover:text-secondary transition-colors font-label-md text-label-md"
                                    href="#">
                                    <span class="material-symbols-outlined mr-2 text-xl">api</span>
                                    AI Model Documentation
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Database Status Indicator -->
                <div
                    class="bg-surface-container p-4 rounded-xl border border-primary/10 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="material-symbols-outlined text-emerald-600">storage</span>
                        <span class="text-label-md font-bold text-primary">DB Status</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                        <span class="text-label-sm text-on-surface-variant font-medium">Synchronized</span>
                    </div>
                </div>
            </aside>
        </div>
    </main>
    <!-- Footer -->
    <footer class="bg-surface-container-lowest border-t border-outline-variant mt-16">
        <div
            class="flex flex-col md:flex-row justify-between items-center px-gutter py-8 w-full max-w-container-max mx-auto">
            <div class="mb-4 md:mb-0">
                <span class="text-label-md font-bold text-primary">UniVerify System</span>
                <p class="text-label-sm text-on-surface-variant mt-1">© 2024 University Academic Verification
                    Framework. All rights reserved.</p>
            </div>
            <nav class="flex gap-8">
                <a class="text-on-surface-variant hover:text-primary text-label-sm" href="#">Privacy
                    Protocol</a>
                <a class="text-on-surface-variant hover:text-primary text-label-sm" href="#">Terms of Use</a>
                <a class="text-on-surface-variant hover:text-primary text-label-sm" href="#">Contact Technical
                    Support</a>
            </nav>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Notification feedback
            const notifyBtn = document.querySelector('button .material-symbols-outlined');
            if (notifyBtn) {
                notifyBtn.parentElement.addEventListener('click', () => {
                    notifyBtn.style.color = '#2c5fa0';
                    setTimeout(() => notifyBtn.style.color = '', 300);
                });
            }
        });
    </script>


</body>

</html>
