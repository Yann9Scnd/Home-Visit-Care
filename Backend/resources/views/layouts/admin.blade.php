<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Admin | {{ config('app.name', 'SIMONIK') }}</title>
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
    <link rel="stylesheet" href="{{ asset('assets/css/simonik.css') }}">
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
    @stack('styles')
</head>
<body class="bg-surface text-on-surface min-h-screen transition-colors duration-200">
    <div class="flex min-h-screen">
        <!-- Backdrop -->
        <div id="sidebar-backdrop" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden transition-opacity duration-300" onclick="toggleMobileSidebar()"></div>

        <aside id="sidebar" class="fixed top-0 left-0 h-full z-40 flex flex-col p-4 bg-surface-container-low border-r border-outline-variant w-64 transition-transform duration-300 -translate-x-full lg:translate-x-0">
            <div class="flex items-center justify-between mb-8 px-2">
                <div>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/image/logo/logo.jpeg') }}" alt="SIMONIK" class="w-9 h-9 rounded-lg object-cover">
                        <div>
                            <h1 class="font-headline-md text-headline-md font-bold text-primary">SIMONIK</h1>
                            <p class="font-label-md text-label-md text-on-surface-variant opacity-70">Sistem Monitoring Kesehatan HC</p>
                        </div>
                    </div>
                </div>
                <button onclick="toggleMobileSidebar()" class="lg:hidden p-1 text-on-surface-variant hover:bg-surface-container-high rounded-lg">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <nav class="flex-1 space-y-6 overflow-y-auto pr-1">
                @php
                    $currentRoute = request()->route()->getName() ?? '';
                    $konsultasiBaru = \App\Models\Konsultasi::where('status', 'baru')->count();

                    $menuGroups = [
                        [
                            'title' => 'Utama',
                            'items' => [
                                ['route' => 'admin.dashboard',  'icon' => 'dashboard',        'label' => 'Dashboard'],
                            ]
                        ],
                        [
                            'title' => 'Manajemen Data',
                            'items' => [
                                ['route' => 'admin.pasien',     'icon' => 'person',           'label' => 'Data Pasien'],
                                ['route' => 'admin.petugas',    'icon' => 'medical_services', 'label' => 'Data Petugas'],
                                ['route' => 'admin.dokter',     'icon' => 'stethoscope',      'label' => 'Data Dokter'],
                            ]
                        ],
                        [
                            'title' => 'Layanan Medis',
                            'items' => [
                                ['route' => 'admin.monitoring', 'icon' => 'monitor_heart',    'label' => 'Monitoring'],
                                ['route' => 'admin.jadwal',     'icon' => 'event',            'label' => 'Jadwal Kunjungan'],
                                ['route' => 'admin.konsultasi', 'icon' => 'forum',            'label' => 'Konsultasi'],
                                ['route' => 'admin.tindak-lanjut', 'icon' => 'assignment_turned_in', 'label' => 'Tindak Lanjut'],
                                ['route' => 'admin.peta-pasien', 'icon' => 'map',              'label' => 'Peta Pasien'],
                            ]
                        ],
                        [
                            'title' => 'Laporan & Log',
                            'items' => [
                                ['route' => 'admin.laporan',    'icon' => 'assessment',       'label' => 'Laporan'],
                                ['route' => 'admin.activity-logs', 'icon' => 'history',        'label' => 'Log Aktivitas'],
                            ]
                        ],
                        [
                            'title' => 'Pengaturan',
                            'items' => [
                                ['route' => 'admin.profile',     'icon' => 'account_circle',   'label' => 'Profil Saya'],
                            ]
                        ]
                    ];
                @endphp
                @foreach ($menuGroups as $group)
                    <div class="space-y-1.5">
                        <span class="px-4 text-[10px] font-bold uppercase tracking-wider text-outline opacity-60 block">{{ $group['title'] }}</span>
                        @foreach ($group['items'] as $item)
                            @php $isActive = str_starts_with($currentRoute, $item['route']); @endphp
                            <a href="{{ route($item['route']) }}"
                               onclick="closeMobileSidebar()"
                               class="{{ $isActive
                                    ? 'flex items-center gap-3 bg-secondary-container text-on-secondary-container rounded-xl px-4 py-3 font-label-md text-label-md transition-all font-semibold'
                                    : 'flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-xl px-4 py-3 font-label-md text-label-md transition-all' }}">
                                <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                                @if ($item['route'] === 'admin.konsultasi' && $konsultasiBaru > 0)
                                    <span class="ms-auto bg-error text-white text-[10px] font-bold rounded-full min-w-[20px] h-5 flex items-center justify-center px-1.5">{{ $konsultasiBaru }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
            <div class="mt-auto border-t border-outline-variant pt-4 space-y-1 shrink-0">
                <button onclick="toggleDarkMode()"
                        class="flex items-center gap-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg px-4 py-3 font-label-md text-label-md transition-all w-full cursor-pointer bg-transparent border-none text-left theme-toggle">
                    <span class="material-symbols-outlined theme-toggle-icon">dark_mode</span>
                    <span class="theme-toggle-label">Mode Gelap</span>
                </button>
                <a href="{{ route('auth.logout') }}"
                   class="flex items-center gap-3 text-error hover:bg-error-container/20 rounded-lg px-4 py-3 font-label-md text-label-md transition-all">
                    <span class="material-symbols-outlined">logout</span>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        <main class="flex-1 flex flex-col min-h-screen lg:ml-64">
            <header class="sticky top-0 z-30 bg-surface-container-lowest shadow-sm">
                <div class="px-4 lg:px-margin-desktop flex flex-col lg:flex-row lg:items-center justify-between gap-1 py-2 lg:py-0 lg:h-16">
                    <div class="flex items-center gap-3 min-w-0">
                        <button onclick="toggleMobileSidebar()" class="lg:hidden p-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg cursor-pointer border-none bg-transparent shrink-0">
                            <span class="material-symbols-outlined">menu</span>
                        </button>
                        @hasSection('header-title')
                            <h2 class="font-headline-md text-[18px] lg:text-headline-md text-primary truncate">@yield('header-title')</h2>
                        @else
                            <h2 class="font-headline-md text-[18px] lg:text-headline-md text-primary truncate">@yield('title', 'Dashboard')</h2>
                        @endif
                    </div>
                    <div class="flex items-center gap-2 lg:gap-4 overflow-x-auto">
                        @section('header-actions')
                        <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
                            <div class="w-10 h-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                            </div>
                            <div class="hidden sm:flex flex-col">
                                <span class="font-label-md text-label-md text-primary">{{ auth()->user()->name ?? 'Admin' }}</span>
                                <span class="text-[10px] uppercase font-bold text-secondary tracking-wider">Administrator</span>
                            </div>
                        </div>
                        @show
                    </div>
                </div>
            </header>

            <div class="p-4 lg:p-margin-desktop flex-1">
                @if (session('success'))
                    <div class="mb-4 p-4 rounded-lg bg-secondary-container text-on-secondary-container font-label-md flex items-center gap-2">
                        <span class="material-symbols-outlined">check_circle</span>
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
                        {{ session('error') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 p-4 rounded-lg bg-error-container text-on-error-container font-label-md">
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </div>

            @include('partials.footer')
        </main>
    </div>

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
        function toggleMobileSidebar() {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            var isOpen = sidebar.classList.contains('translate-x-0');
            sidebar.classList.toggle('translate-x-0', !isOpen);
            backdrop.classList.toggle('hidden', isOpen);
            document.body.style.overflow = isOpen ? '' : 'hidden';
        }
        function closeMobileSidebar() {
            var sidebar = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (window.innerWidth < 1024) {
                sidebar.classList.remove('translate-x-0');
                backdrop.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }
        document.addEventListener('DOMContentLoaded', function() {
            var isDark = document.documentElement.classList.contains('dark');
            updateThemeToggles(isDark);
        });
    </script>
    @stack('scripts')
</body>
</html>
