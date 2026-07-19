<!DOCTYPE html>

<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&amp;family=Noto+Sans:wght@400;500;600&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        try {
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        "colors": {
                            "inverse-primary": "#a8c8ff",
                            "on-secondary-fixed-variant": "#054787",
                            "surface-dim": "#cbdbf5",
                            "on-error-container": "#93000a",
                            "tertiary-fixed-dim": "#c0c7d1",
                            "surface": "#f8f9ff",
                            "on-primary": "#ffffff",
                            "on-secondary-container": "#064787",
                            "on-primary-fixed-variant": "#224779",
                            "on-tertiary": "#ffffff",
                            "primary-container": "#1a4173",
                            "on-tertiary-fixed-variant": "#40474f",
                            "inverse-on-surface": "#eaf1ff",
                            "secondary-fixed-dim": "#a7c8ff",
                            "on-error": "#ffffff",
                            "on-secondary": "#ffffff",
                            "on-tertiary-fixed": "#151c23",
                            "primary-fixed": "#d5e3ff",
                            "surface-variant": "#d3e4fe",
                            "surface-container": "#e5eeff",
                            "outline": "#737780",
                            "on-background": "#0b1c30",
                            "secondary-fixed": "#d5e3ff",
                            "primary": "#002b57",
                            "on-tertiary-container": "#a7aeb7",
                            "inverse-surface": "#213145",
                            "tertiary-fixed": "#dce3ed",
                            "outline-variant": "#c3c6d0",
                            "secondary-container": "#8ab8ff",
                            "on-primary-container": "#8caee7",
                            "tertiary-container": "#3b424a",
                            "error-container": "#ffdad6",
                            "surface-container-highest": "#d3e4fe",
                            "secondary": "#2c5fa0",
                            "on-surface-variant": "#43474f",
                            "primary-fixed-dim": "#a8c8ff",
                            "background": "#f8f9ff",
                            "surface-container-low": "#eff4ff",
                            "on-surface": "#0b1c30",
                            "tertiary": "#252c33",
                            "error": "#ba1a1a",
                            "surface-tint": "#3c5f93",
                            "on-secondary-fixed": "#001b3b",
                            "surface-container-lowest": "#ffffff",
                            "surface-container-high": "#dce9ff",
                            "on-primary-fixed": "#001b3c",
                            "surface-bright": "#f8f9ff"
                        },
                        "borderRadius": {
                            "DEFAULT": "0.25rem",
                            "lg": "0.5rem",
                            "xl": "0.75rem",
                            "full": "9999px"
                        },
                        "spacing": {
                            "container-max": "1280px",
                            "stack-lg": "24px",
                            "gutter": "24px",
                            "margin-mobile": "16px",
                            "unit": "8px",
                            "margin-desktop": "32px",
                            "stack-md": "16px",
                            "stack-sm": "8px"
                        },
                        "fontFamily": {
                            "headline-lg-mobile": ["Be Vietnam Pro"],
                            "label-sm": ["Noto Sans"],
                            "headline-md": ["Be Vietnam Pro"],
                            "body-md": ["Noto Sans"],
                            "body-lg": ["Noto Sans"],
                            "label-md": ["Noto Sans"],
                            "headline-lg": ["Be Vietnam Pro"],
                            "display-lg": ["Be Vietnam Pro"]
                        },
                        "fontSize": {
                            "headline-lg-mobile": ["24px", {
                                "lineHeight": "1.3",
                                "fontWeight": "600"
                            }],
                            "label-sm": ["12px", {
                                "lineHeight": "1.4",
                                "fontWeight": "500"
                            }],
                            "headline-md": ["24px", {
                                "lineHeight": "1.4",
                                "fontWeight": "600"
                            }],
                            "body-md": ["16px", {
                                "lineHeight": "1.6",
                                "fontWeight": "400"
                            }],
                            "body-lg": ["18px", {
                                "lineHeight": "1.6",
                                "fontWeight": "400"
                            }],
                            "label-md": ["14px", {
                                "lineHeight": "1.4",
                                "letterSpacing": "0.01em",
                                "fontWeight": "500"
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
                    }
                }
            }
        } catch (_e) {}
    </script>
</head>

<body class="bg-surface text-on-surface font-body-md min-h-screen overflow-x-hidden">
    <main class="flex flex-col md:flex-row min-h-screen">
        <!-- Left Side: Login Form (Now on the left for LTR) -->
        <section
            class="w-full md:w-1/2 flex flex-col items-center justify-center p-margin-mobile md:p-margin-desktop bg-surface">
            <div
                class="w-full max-w-[440px] bg-surface-container-lowest rounded-xl p-8 md:p-10 login-card-shadow border border-outline-variant">
                <!-- Logo & Header -->
                <div class="text-center mb-10">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary-fixed mb-stack-md">
                        <span class="material-symbols-outlined text-[32px] text-primary"
                            data-weight="fill">school</span>
                    </div>
                    <h1 class="font-headline-md text-headline-md text-on-background mb-2">Academic Certificate
                        Equivalency System</h1>
                    <p class="font-label-md text-label-md text-on-surface-variant">Please log in to continue</p>
                </div>
                <!-- Login Form -->
                @error(config('fortify.username'))
                    <div class="p-4 bg-red-400 text-red-800">
                        {{ $message }}
                    </div>
                @enderror
                <form action="{{ route('login.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label class="block font-label-md text-label-md text-on-surface text-start">Email
                            Address</label>
                        <div
                            class="relative flex items-center border border-outline-variant rounded-lg bg-surface transition-soft input-focus-ring">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">mail</span>
                            <input name="{{ config('fortify.username') }}" value="{{ old(config('fortify.username')) }}"
                                class="w-full bg-transparent border-none py-3 pl-10 pr-4 text-body-md focus:ring-0 placeholder:text-outline-variant"
                                placeholder="example@univ.edu" required="" type="email" />
                        </div>
                    </div>
                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label class="block font-label-md text-label-md text-on-surface text-start">Password</label>
                        <div
                            class="relative flex items-center border border-outline-variant rounded-lg bg-surface transition-soft input-focus-ring">
                            <span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">lock</span>
                            <input name="password"
                                class="w-full bg-transparent border-none py-3 pl-10 pr-12 text-body-md focus:ring-0 placeholder:text-outline-variant"
                                placeholder="........" required="" type="password" />
                            <button class="absolute right-3 text-outline hover:text-primary transition-colors"
                                type="button">
                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                            </button>
                        </div>
                    </div>
                    <!-- Options -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <div class="relative flex items-center">
                                <input
                                    class="peer h-5 w-5 rounded border-outline-variant text-primary focus:ring-primary/20 transition-soft"
                                    type="checkbox" />
                            </div>
                            <span
                                class="font-label-md text-label-md text-on-surface-variant group-hover:text-on-surface transition-colors">Remember
                                me</span>
                        </label>
                        <a class="font-label-md text-label-md text-secondary hover:text-primary transition-colors hover:underline"
                            href="#">Forgot password?</a>
                    </div>
                    <!-- Submit Button -->
                    <button
                        class="w-full bg-primary text-on-primary py-4 rounded-lg font-label-md text-label-md hover:bg-primary-container transition-soft active:scale-[0.98] flex items-center justify-center gap-2"
                        type="submit">
                        <span class="">Login</span>
                        <span class="material-symbols-outlined text-[18px] transform rotate-180">logout</span>
                    </button>
                </form>
                <!-- Footer Links -->
                <div class="mt-8 text-center pt-8 border-t border-outline-variant">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Don't have an account?
                        <a class="text-secondary font-bold hover:text-primary transition-colors ml-1"
                            href="#">Register now</a>
                    </p>
                </div>
            </div>
            <!-- Language Switcher or Minimal Support Link -->
            <div class="mt-stack-lg flex gap-gutter items-center">
                <div class="flex items-center gap-2 text-outline">
                    <span class="material-symbols-outlined text-[18px]">language</span>
                    <div class="flex items-center gap-3">
                        <button
                            class="font-label-sm text-label-sm text-primary font-bold hover:text-on-surface transition-colors"
                            type="button">English</button>
                        <span class="h-3 w-[1px] bg-outline-variant"></span>
                        <button class="font-label-sm text-label-sm hover:text-on-surface transition-colors"
                            type="button">العربية</button>
                    </div>
                </div>
                <span class="h-1 w-1 bg-outline-variant rounded-full"></span>
                <a class="font-label-sm text-label-sm text-outline hover:text-on-surface transition-colors"
                    href="#">Contact Us</a>
            </div>
        </section>
        <!-- Right Side: Illustration (Now on the right for LTR) -->
        <section
            class="hidden md:flex md:w-1/2 bg-surface-container-low items-center justify-center p-margin-desktop relative overflow-hidden">
            <div class="absolute inset-0 opacity-10 pointer-events-none"
                style="background-image: radial-gradient(circle at 2px 2px, #002b57 1px, transparent 0); background-size: 24px 24px;">
            </div>
            <div class="relative z-10 w-full max-w-xl animate-fade-in">
                <img class="w-full h-auto drop-shadow-xl transform hover:scale-105 transition-soft duration-500"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaPYb2FznE9vPpbsupaR-RKcvNoYJPHsGSnhwcz0iVZDfibBsfbQjZdPS1OvMf3uhl0Virg7K9GPcdzprfbpSDVksidxKs0vi-LruidMgEjgtFboxD_1vJ910McpQs_IZ_qnsl3crhqqHCsnc25dLe_uWznqWIQdeQKO8IW5Rl5qBoUGgqS2PVbUs6XSVfW6U6o0-7VmAsQfBrGOnv7D3GuC1o8dBnJprh-FvePeLLks59MazFtHI9rNwn0WlTbbUZxCZ_2i-_pX8" />
                <div class="mt-stack-lg text-center">
                    <h2 class="font-headline-lg text-headline-lg text-primary mb-stack-sm">Your Portal to Academic
                        Excellence</h2>
                    <p class="font-body-lg text-body-lg text-on-surface-variant max-w-md mx-auto">We facilitate your
                        university certificate equivalency procedures safely, reliably, and digitally.</p>
                </div>
            </div>
        </section>
    </main>
    <footer class="w-full py-4 px-margin-desktop bg-surface text-center">
    </footer>
</body>

</html>
