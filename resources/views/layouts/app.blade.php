<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Monitoring Surat Desa') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <style>
            body { font-family: 'Instrument Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
        </style>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="min-h-screen text-slate-800 bg-slate-50 dark:bg-slate-950 dark:text-slate-100">
<div class="min-h-screen flex flex-col">
    <header class="bg-gradient-to-r from-sky-600 via-indigo-600 to-sky-700 text-white shadow dark:from-slate-900 dark:via-slate-900 dark:to-slate-900">
        <div class="px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <div class="flex items-center gap-3">
                @auth
                    <button type="button" id="sidebar-toggle" class="inline-flex items-center justify-center h-8 w-8 rounded-md border border-white/20 bg-white/10 hover:bg-white/20 text-xs mr-1">
                        ☰
                    </button>
                @endauth
                <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3">
                    <span class="inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl bg-white/10 border border-white/30 shadow-sm">
                        <span class="text-xs sm:text-sm font-semibold tracking-tight">DS</span>
                    </span>
                    <div class="flex flex-col leading-tight">
                        <span class="font-semibold text-sm sm:text-base">Monitoring Surat Desa</span>
                        <span class="text-[11px] sm:text-xs text-sky-100/90">Pelacakan status surat digital warga</span>
                    </div>
                </a>
            </div>

            <nav class="flex items-center gap-3 text-xs sm:text-sm">
                <button type="button" id="theme-toggle" class="inline-flex items-center justify-center h-8 w-8 rounded-full border border-white/20 bg-white/10 hover:bg-white/20 text-xs">
                    <span id="theme-icon-sun" class="block h-4 w-4" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        </svg>
                    </span>
                    <span id="theme-icon-moon" class="hidden h-4 w-4" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <path d="M21 12.8A9 9 0 0 1 11.2 3 7 7 0 1 0 21 12.8z" />
                        </svg>
                    </span>
                </button>
                @auth
                    <div class="relative" id="profile-menu-wrapper">
                        <button type="button" id="profile-menu-button" class="flex items-center gap-2 px-2 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20">
                            @php
                                $user = auth()->user();
                                $avatarUrl = $user->avatar_path ? asset('storage/'.$user->avatar_path) : null;
                            @endphp
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-sky-200 text-sky-800 text-xs font-semibold overflow-hidden">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="Avatar" class="h-7 w-7 object-cover">
                                @else
                                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                @endif
                            </span>
                            <span class="hidden sm:flex flex-col leading-tight text-left">
                                <span class="text-[11px] font-medium text-sky-50">{{ $user->name }}</span>
                                <span class="text-[10px] uppercase tracking-[0.16em] bg-white/10 px-1.5 py-0.5 rounded-full border border-white/20">{{ $user->role }}</span>
                            </span>
                        </button>

                        <div id="profile-menu" class="hidden absolute right-0 mt-2 w-44 rounded-lg border border-slate-200 bg-white text-slate-800 shadow-lg text-xs overflow-hidden">
                            <a href="{{ route('profile.edit') }}" class="flex items-center justify-between px-3 py-2 hover:bg-slate-50">
                                <span>Profil</span>
                            </a>
                            <a href="{{ route('settings.edit') }}" class="flex items-center justify-between px-3 py-2 hover:bg-slate-50">
                                <span>Pengaturan</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 hover:bg-slate-50 text-rose-600">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-md bg-white text-sky-700 text-xs sm:text-sm font-medium shadow-sm">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline px-3 py-1.5 rounded-md border border-white/60 text-xs sm:text-sm">
                        Daftar Warga
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <div class="flex-1 flex">
        @auth
            <aside id="app-sidebar" class="hidden md:block w-60 bg-white border-r border-slate-200 dark:bg-slate-950 dark:border-slate-800">
                <div class="px-4 py-4 text-[11px] uppercase tracking-[0.12em] text-slate-400 dark:text-slate-500">Navigasi</div>
                <nav class="px-2 pb-4 space-y-1 text-sm">
                    @if (!auth()->user()->isWarga())
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-md {{ request()->routeIs('dashboard*') ? 'bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                            <span class="inline-block h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                            <span>Dashboard</span>
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-2 rounded-md {{ request()->routeIs('profile.*') ? 'bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                        <span class="inline-block h-1.5 w-1.5 rounded-full bg-slate-500"></span>
                        <span>Profil Saya</span>
                    </a>

                    @if (auth()->user()->isWarga())
                        <a href="{{ route('dashboard.warga') }}" class="flex items-center gap-2 px-3 py-2 rounded-md {{ request()->routeIs('dashboard.warga') ? 'bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                            <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            <span>Ringkasan Surat</span>
                        </a>
                        <a href="{{ route('warga.surat.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md {{ request()->routeIs('warga.surat.*') ? 'bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                            <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500/70"></span>
                            <span>Daftar Surat Saya</span>
                        </a>
                    @endif

                    @if (auth()->user()->isStaff() || auth()->user()->isAdmin())
                        <div class="pt-3 mt-3 border-t border-slate-200 text-[11px] uppercase tracking-[0.12em] text-slate-400 px-3 dark:text-slate-500">Monitoring</div>
                        <a href="{{ route('surat.index') }}" class="mt-1 flex items-center gap-2 px-3 py-2 rounded-md {{ request()->routeIs('surat.*') ? 'bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                            <span class="inline-block h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                            <span>Monitoring Surat</span>
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <div class="pt-3 mt-3 border-t border-slate-200 text-[11px] uppercase tracking-[0.12em] text-slate-400 px-3 dark:text-slate-500">Admin</div>
                        <a href="{{ route('admin.staff.index') }}" class="mt-1 flex items-center gap-2 px-3 py-2 rounded-md {{ request()->routeIs('admin.staff.*') ? 'bg-sky-50 text-sky-700 border border-sky-100 dark:bg-sky-900/40 dark:text-sky-200 dark:border-sky-700' : 'text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800' }}">
                            <span class="inline-block h-1.5 w-1.5 rounded-full bg-fuchsia-500"></span>
                            <span>Kelola Petugas</span>
                        </a>
                    @endif
                </nav>
            </aside>
        @endauth

        <main class="flex-1">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                @if (session('status'))
                    <div class="mb-4 rounded-md border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-800">
                        <div class="font-semibold mb-1">Terjadi kesalahan:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>

<script>
    (function () {
        try {
            var storedTheme = localStorage.getItem('theme');
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;

            if (storedTheme === 'dark' || (!storedTheme && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    })();

    document.addEventListener('DOMContentLoaded', function () {
        // Sidebar toggle & theme toggle
        var sidebarToggle = document.getElementById('sidebar-toggle');
        var sidebar = document.getElementById('app-sidebar');
        var themeToggle = document.getElementById('theme-toggle');
        var themeIconSun = document.getElementById('theme-icon-sun');
        var themeIconMoon = document.getElementById('theme-icon-moon');

        function applySidebarState(collapsed) {
            if (!sidebar) return;

            if (collapsed) {
                sidebar.classList.remove('md:block');
                sidebar.classList.add('md:hidden');
            } else {
                sidebar.classList.remove('md:hidden');
                sidebar.classList.add('md:block');
            }
        }

        var sidebarCollapsed = false;
        try {
            sidebarCollapsed = localStorage.getItem('sidebar_collapsed') === '1';
        } catch (e) {}

        applySidebarState(sidebarCollapsed);

        function applyThemeIcon() {
            if (!themeToggle || !themeIconSun || !themeIconMoon) return;
            var isDark = document.documentElement.classList.contains('dark');

            if (isDark) {
                // Mode gelap aktif → tampilkan ikon bulan
                themeIconSun.classList.add('hidden');
                themeIconMoon.classList.remove('hidden');
            } else {
                // Mode terang aktif → tampilkan ikon matahari
                themeIconSun.classList.remove('hidden');
                themeIconMoon.classList.add('hidden');
            }
        }

        applyThemeIcon();

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function () {
                sidebarCollapsed = !sidebarCollapsed;
                applySidebarState(sidebarCollapsed);
                try {
                    localStorage.setItem('sidebar_collapsed', sidebarCollapsed ? '1' : '0');
                } catch (e) {}
            });
        }

        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                var html = document.documentElement;
                var isDark = html.classList.toggle('dark');
                try {
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                } catch (e) {}
                applyThemeIcon();
            });
        }

        // Profile dropdown
        var profileButton = document.getElementById('profile-menu-button');
        var profileMenu = document.getElementById('profile-menu');
        var profileWrapper = document.getElementById('profile-menu-wrapper');

        if (profileButton && profileMenu && profileWrapper) {
            profileButton.addEventListener('click', function (e) {
                e.stopPropagation();
                profileMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function (e) {
                if (!profileWrapper.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });
        }
    });
</script>

@stack('scripts')
</body>
</html>
