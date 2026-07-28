<!DOCTYPE html>
<html class="light" dir="ltr" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'UniEquiv Admin')</title>

    <!-- Material Symbols & Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error": "#ffffff",
                        "surface-container-high": "#dce9ff",
                        "on-background": "#0b1c30",
                        "on-primary-container": "#8caee7",
                        "error": "#ba1a1a",
                        "secondary-container": "#8ab8ff",
                        "tertiary": "#252c33",
                        "surface": "#f8f9ff",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "secondary-fixed-dim": "#a7c8ff",
                        "tertiary-fixed": "#dce3ed",
                        "inverse-primary": "#a8c8ff",
                        "on-tertiary": "#ffffff",
                        "tertiary-fixed-dim": "#c0c7d1",
                        "primary-fixed": "#d5e3ff",
                        "primary": "#002b57",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#3b424a",
                        "on-tertiary-fixed-variant": "#40474f",
                        "inverse-surface": "#213145",
                        "on-secondary-fixed-variant": "#054787",
                        "secondary-fixed": "#d5e3ff",
                        "surface-container-low": "#eff4ff",
                        "inverse-on-surface": "#eaf1ff",
                        "surface-dim": "#cbdbf5",
                        "primary-container": "#1a4173",
                        "on-tertiary-fixed": "#151c23",
                        "surface-tint": "#3c5f93",
                        "on-secondary-fixed": "#001b3b",
                        "on-primary": "#ffffff",
                        "on-tertiary-container": "#a7aeb7",
                        "surface-container": "#e5eeff",
                        "outline": "#737780",
                        "on-secondary-container": "#064787",
                        "surface-variant": "#d3e4fe",
                        "surface-container-highest": "#d3e4fe",
                        "secondary": "#2c5fa0",
                        "surface-bright": "#f8f9ff",
                        "on-error-container": "#93000a",
                        "on-primary-fixed-variant": "#224779",
                        "background": "#f8f9ff",
                        "on-surface-variant": "#43474f",
                        "on-surface": "#0b1c30",
                        "on-primary-fixed": "#001b3c",
                        "outline-variant": "#c3c6d0",
                        "primary-fixed-dim": "#a8c8ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "stack-sm": "8px",
                        "margin-desktop": "32px",
                        "unit": "8px",
                        "stack-md": "16px",
                        "margin-mobile": "16px",
                        "stack-lg": "24px",
                        "gutter": "24px",
                        "container-max": "1280px"
                    },
                    "fontFamily": {
                        "label-sm": ["Noto Sans"],
                        "body-lg": ["Noto Sans"],
                        "label-md": ["Noto Sans"],
                        "headline-md": ["Be Vietnam Pro"],
                        "headline-lg-mobile": ["Be Vietnam Pro"],
                        "body-md": ["Noto Sans"],
                        "headline-lg": ["Be Vietnam Pro"],
                        "display-lg": ["Be Vietnam Pro"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {"lineHeight": "1.4", "fontWeight": "500"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "label-md": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.01em", "fontWeight": "500"}],
                        "headline-md": ["24px", {"lineHeight": "1.4", "fontWeight": "600"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-lg": ["32px", {"lineHeight": "1.3", "fontWeight": "600"}],
                        "display-lg": ["48px", {"lineHeight": "1.2", "letterSpacing": "-0.02em", "fontWeight": "700"}]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 24px; }
        .stats-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .stats-card:hover { transform: translateY(-4px); box-shadow: 0 4px 12px rgba(26, 65, 115, 0.08); }
    </style>
    @stack('styles')
</head>
<body class="bg-background text-on-surface font-body-md overflow-x-hidden">

    <!-- تضمين القوائم العلوية والجانبية -->
    @include('partials.nav')

    <div class="flex min-h-screen">
        <!-- القائمة الجانبية تأخذ مساحتها هنا، والمحتوى يوضع بالـ Yield -->
        <div class="flex-1 md:ml-64 p-margin-desktop bg-background min-h-screen">
            @yield('content')
        </div>
    </div>

    <!-- السكربتات المشتركة -->
    <script>
        document.querySelectorAll('.stats-card').forEach(card => {
            card.addEventListener('mouseenter', () => {});
        });

        const searchInput = document.querySelector('input[type="text"]');
        if(searchInput) {
            searchInput.addEventListener('focus', () => {
                searchInput.parentElement.classList.add('scale-[1.02]', 'shadow-md');
            });
            searchInput.addEventListener('blur', () => {
                searchInput.parentElement.classList.remove('scale-[1.02]', 'shadow-md');
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
