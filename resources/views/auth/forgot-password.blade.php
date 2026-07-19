<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Forgot Password - UniCert Equivalency</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&amp;family=Noto+Sans:wght@400;500&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Theme Configuration -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container": "#e5eeff",
                        "on-primary": "#ffffff",
                        "secondary": "#2c5fa0",
                        "on-secondary": "#ffffff",
                        "inverse-surface": "#213145",
                        "on-primary-fixed-variant": "#224779",
                        "secondary-container": "#8ab8ff",
                        "tertiary-fixed": "#dce3ed",
                        "surface": "#f8f9ff",
                        "on-secondary-container": "#064787",
                        "secondary-fixed": "#d5e3ff",
                        "on-tertiary-container": "#a7aeb7",
                        "secondary-fixed-dim": "#a7c8ff",
                        "surface-container-highest": "#d3e4fe",
                        "primary-fixed": "#d5e3ff",
                        "on-secondary-fixed": "#001b3b",
                        "outline-variant": "#c3c6d0",
                        "on-error-container": "#93000a",
                        "on-primary-container": "#8caee7",
                        "on-surface-variant": "#43474f",
                        "surface-container-low": "#eff4ff",
                        "on-surface": "#0b1c30",
                        "surface-dim": "#cbdbf5",
                        "on-primary-fixed": "#001b3c",
                        "inverse-on-surface": "#eaf1ff",
                        "error": "#ba1a1a",
                        "tertiary": "#252c33",
                        "surface-bright": "#f8f9ff",
                        "outline": "#737780",
                        "on-tertiary-fixed-variant": "#40474f",
                        "surface-container-high": "#dce9ff",
                        "on-background": "#0b1c30",
                        "on-tertiary": "#ffffff",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#151c23",
                        "primary-fixed-dim": "#a8c8ff",
                        "on-error": "#ffffff",
                        "primary": "#002b57"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-sm": "8px",
                        "stack-md": "16px",
                        "stack-lg": "24px",
                        "margin-mobile": "16px",
                        "unit": "8px",
                        "margin-desktop": "32px",
                        "container-max": "1280px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-lg": ["Noto Sans"],
                        "headline-lg": ["Be Vietnam Pro"],
                        "display-lg": ["Be Vietnam Pro"],
                        "label-md": ["Noto Sans"],
                        "label-sm": ["Noto Sans"],
                        "headline-lg-mobile": ["Be Vietnam Pro"],
                        "body-md": ["Noto Sans"],
                        "headline-md": ["Be Vietnam Pro"]
                    },
                    "fontSize": {
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "display-lg": ["48px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "1.4",
                            "letterSpacing": "0.01em",
                            "fontWeight": "500"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "1.4",
                            "fontWeight": "500"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "1.4",
                            "fontWeight": "600"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .auth-card {
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }

        .primary-glow:focus {
            box-shadow: 0 0 0 3px rgba(0, 43, 87, 0.15);
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col">
    <!-- TopAppBar (Suppressed navigation links for transactional page focus) -->
    <header
        class="bg-surface border-b border-outline-variant fixed top-0 w-full z-50 px-margin-mobile md:px-margin-desktop py-4 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-3xl" data-icon="school">school</span>
            <span class="font-headline-md text-headline-md-mobile md:text-headline-md font-bold text-primary">UniCert
                Equivalency</span>
        </div>
        <div class="flex gap-4">
            <a class="text-on-surface-variant font-body-md hover:text-secondary transition-colors duration-200"
                href="#">Help</a>
        </div>
    </header>
    <!-- Main Content Canvas -->
    <main class="flex-grow flex items-center justify-center pt-24 pb-12 px-margin-mobile">
        <div class="w-full max-w-md">
            <!-- Forgot Password Card -->
            <div class="auth-card bg-surface-container-lowest border border-outline-variant rounded-xl p-8 md:p-10">
                <!-- Back to Login -->
                <div class="mb-8">
                    <a class="inline-flex items-center gap-2 text-secondary font-label-md hover:underline group"
                        href="#">
                        <span class="material-symbols-outlined text-lg group-hover:-translate-x-1 transition-transform"
                            data-icon="arrow_back">arrow_back</span>
                        Back to Login
                    </a>
                </div>
                <!-- Icon & Heading -->
                <div class="text-center mb-8">
                    <div
                        class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-surface-container-high text-primary mb-6">
                        <span class="material-symbols-outlined text-3xl" data-icon="mail">mail</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-on-surface mb-3">Forgot
                        your password?</h1>
                    <p class="text-on-surface-variant font-body-md">Enter your email address and we will send you a link
                        to reset your password.</p>
                </div>
                <!-- Form -->
                <form action="#" class="space-y-6" method="POST">
                    <div>
                        <label class="block text-on-surface-variant font-label-md mb-2" for="email">Email
                            Address</label>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline"
                                data-icon="alternate_email">alternate_email</span>
                            <input
                                class="w-full pl-10 pr-4 py-3 border border-outline-variant rounded-lg bg-surface text-on-surface focus:border-primary focus:outline-none primary-glow transition-all"
                                id="email" name="email" placeholder="name@university.edu" required=""
                                type="email" />
                        </div>
                    </div>
                    <button
                        class="w-full py-4 bg-primary text-on-primary font-label-md rounded-lg hover:bg-secondary active:scale-[0.98] transition-all duration-200 shadow-sm"
                        type="submit">
                        Send Reset Link
                    </button>
                </form>
                <!-- Support Link -->
                <div class="mt-8 pt-8 border-t border-outline-variant text-center">
                    <p class="text-on-surface-variant font-label-sm">
                        Need academic verification assistance? <a class="text-primary font-medium hover:underline"
                            href="#">Contact Support</a>
                    </p>
                </div>
            </div>
            <!-- Visual Decorative Element (Subtle academic motif) -->
            <div class="mt-8 flex justify-center opacity-30">
                <img class="w-24 h-auto grayscale"
                    data-alt="A clean isometric 3D illustration of a blue graduation cap and a rolled white diploma with a red ribbon on a white desk with soft lighting, reflecting professional academic authority and reliability. The style is minimalist and corporate."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiSGDjJMxpRIEtyFj9h5pNoxR4kPuQERGxkeXREL3-Y3GoxPJInarCbTRmJvd2DS_Q8Rps6kny_WOpsklnft-ZOghdXHvuSIGZXnInJqYNQA3YUjG7VDIS4NYwmVg9_Zy_dgs-y1VKLyT1cQ9pGHsWzGBxW1jTcQb1NkQXLu-lu7ChVE6-N9YCjYwwbgHOixVvpRQzoXUMfXIrQZam1G62kAp69n8ck6--8X8u8lSwvo7TzC9jFlDmFUu1XstConFgWq4vVsvemLQ" />
            </div>
        </div>
    </main>
    <!-- Footer Component -->
    <footer
        class="bg-tertiary-container w-full py-stack-lg px-margin-mobile md:px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-gutter mt-auto">
        <div class="flex items-center gap-2 mb-4 md:mb-0">
            <span class="font-headline-md text-headline-md text-on-tertiary font-bold">UniCert</span>
        </div>
        <div class="flex flex-wrap justify-center gap-6 text-tertiary-fixed opacity-80 font-body-md">
            <a class="hover:text-on-tertiary transition-colors" href="#">Privacy Policy</a>
            <a class="hover:text-on-tertiary transition-colors" href="#">Terms of Service</a>
            <a class="hover:text-on-tertiary transition-colors" href="#">Contact Support</a>
            <a class="hover:text-on-tertiary transition-colors" href="#">Academic Verification</a>
        </div>
        <div class="text-on-tertiary font-body-md opacity-60 text-center md:text-right">
            © 2024 University Certificate Equivalency System. All rights rights reserved.
        </div>
    </footer>
    <script>
        // Micro-interaction for the button
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = this.querySelector('button');
            const originalText = btn.innerText;
            btn.innerHTML =
                '<span class="material-symbols-outlined animate-spin text-xl" data-icon="progress_activity">progress_activity</span>';
            btn.disabled = true;

            // Simulating a delay
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('If an account exists for that email, a reset link has been sent.');
            }, 1500);

            e.preventDefault();
        });
    </script>
</body>

</html>
