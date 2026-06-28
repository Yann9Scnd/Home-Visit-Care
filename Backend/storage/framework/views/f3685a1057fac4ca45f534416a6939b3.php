<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Login'); ?> | <?php echo e(config('app.name', 'SIMONIK')); ?></title>
    <meta name="description" content="Sistem monitoring pasien binaan dan kunjungan home care.">
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/simonik.css')); ?>">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "on-error-container": "#93000a",
                        "surface-container-lowest": "#ffffff",
                        "inverse-primary": "#b2c8ed",
                        "on-tertiary-fixed": "#2c1600",
                        "on-primary": "#ffffff",
                        "secondary-fixed-dim": "#7ed99e",
                        "secondary-container": "#97f3b5",
                        "inverse-on-surface": "#f2f0f3",
                        "tertiary": "#1e0e00",
                        "on-tertiary-container": "#b0855a",
                        "on-error": "#ffffff",
                        "secondary-fixed": "#9af6b8",
                        "primary": "#001229",
                        "on-secondary": "#ffffff",
                        "primary-fixed": "#d4e3ff",
                        "on-background": "#1b1c1e",
                        "on-primary-fixed": "#021c39",
                        "surface-variant": "#e3e2e5",
                        "on-tertiary-fixed-variant": "#61401a",
                        "tertiary-fixed": "#ffdcbc",
                        "surface": "#faf9fc",
                        "tertiary-container": "#3b2000",
                        "surface-container": "#efedf0",
                        "background": "#faf9fc",
                        "on-primary-fixed-variant": "#324866",
                        "surface-container-high": "#e9e7ea",
                        "on-tertiary": "#ffffff",
                        "outline-variant": "#c4c6ce",
                        "surface-container-highest": "#e3e2e5",
                        "primary-fixed-dim": "#b2c8ed",
                        "surface-bright": "#faf9fc",
                        "primary-container": "#0f2744",
                        "inverse-surface": "#303033",
                        "on-secondary-fixed-variant": "#00522d",
                        "on-secondary-fixed": "#00210f",
                        "on-surface": "#1b1c1e",
                        "on-primary-container": "#798fb1",
                        "outline": "#74777e",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a",
                        "surface-dim": "#dbd9dc",
                        "surface-container-low": "#f5f3f6",
                        "secondary": "#006d3d",
                        "on-secondary-container": "#047240",
                        "surface-tint": "#4a5f7f",
                        "on-surface-variant": "#44474d",
                        "tertiary-fixed-dim": "#eebd8e",
                        "warning": "#f5a623",
                        "danger": "#ba1a1a",
                        "dark": "#1b1c1e"
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    spacing: { gutter: "24px", "container-max": "1440px", base: "8px", "margin-desktop": "32px", "margin-mobile": "16px" },
                    fontFamily: { sans: ["Inter", "system-ui", "sans-serif"] },
                    fontSize: {
                        "headline-lg-mobile": ["24px", { lineHeight: "1.25", fontWeight: "600" }],
                        "body-md": ["16px", { lineHeight: "1.5", fontWeight: "400" }],
                        "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "500" }],
                        "display-lg": ["48px", { lineHeight: "1.2", letterSpacing: "-0.02em", fontWeight: "600" }],
                        "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
                        "label-md": ["14px", { lineHeight: "1.4", letterSpacing: "0.01em", fontWeight: "500" }],
                        "headline-lg": ["32px", { lineHeight: "1.25", fontWeight: "600" }],
                        "label-sm": ["12px", { lineHeight: "1.2", fontWeight: "600" }]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-surface text-on-surface min-h-screen flex flex-col transition-colors duration-200">
    <?php echo $__env->yieldContent('content'); ?>

    <script>
        function updateThemeToggles(isDark) {
            document.querySelectorAll('.theme-toggle').forEach(function(btn) {
                var icon = btn.querySelector('.theme-toggle-icon');
                var label = btn.querySelector('.theme-toggle-label');
                if (icon) icon.textContent = isDark ? 'light_mode' : 'dark_mode';
                if (label) label.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
            });
        }
        function toggleDarkMode() {
            var html = document.documentElement;
            html.classList.toggle('dark');
            var isDark = html.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            updateThemeToggles(isDark);
        }
        document.addEventListener('DOMContentLoaded', function() {
            var isDark = document.documentElement.classList.contains('dark');
            updateThemeToggles(isDark);
        });
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\HomeVisit Care\Backend\resources\views/layouts/auth.blade.php ENDPATH**/ ?>