@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-4">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Pengaturan</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300">Atur preferensi tampilan aplikasi.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 space-y-4 dark:bg-slate-900 dark:border-slate-800">
        <div>
            <h2 class="text-sm font-semibold text-slate-900 mb-1 dark:text-slate-100">Tema tampilan</h2>
            <p class="text-xs text-slate-500 mb-3 dark:text-slate-400">Pilih tema terang, gelap, atau mengikuti pengaturan sistem perangkat Anda.</p>

            <div class="space-y-2 text-sm" id="theme-settings">
                <label class="flex items-center gap-2">
                    <input type="radio" name="theme" value="light" class="text-sky-600 border-slate-300">
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-slate-700 mr-1 dark:bg-slate-800 dark:text-slate-100">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        </svg>
                    </span>
                    <span class="text-slate-700 dark:text-slate-200">Tema terang</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="theme" value="dark" class="text-sky-600 border-slate-300">
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-900 text-slate-100 mr-1">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="h-3.5 w-3.5">
                            <path d="M21 12.8A9 9 0 0 1 11.2 3 7 7 0 1 0 21 12.8z" />
                        </svg>
                    </span>
                    <span class="text-slate-700 dark:text-slate-200">Tema gelap</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="theme" value="system" class="text-sky-600 border-slate-300">
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-slate-700 mr-1 dark:bg-slate-800 dark:text-slate-100">
                        <span class="text-[10px] font-semibold">AUTO</span>
                    </span>
                    <span class="text-slate-700 dark:text-slate-200">Ikuti pengaturan sistem</span>
                </label>
            </div>

            <p class="mt-3 text-[11px] text-slate-500 dark:text-slate-400">Preferensi tema disimpan di perangkat ini. Jika Anda berganti perangkat atau browser, silakan atur ulang di sini.</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var radios = document.querySelectorAll('#theme-settings input[name="theme"]');
        if (!radios.length) return;

        function syncHeaderThemeIcon() {
            var themeIconSun = document.getElementById('theme-icon-sun');
            var themeIconMoon = document.getElementById('theme-icon-moon');
            if (!themeIconSun || !themeIconMoon) return;

            var isDark = document.documentElement.classList.contains('dark');
            if (isDark) {
                themeIconSun.classList.add('hidden');
                themeIconMoon.classList.remove('hidden');
            } else {
                themeIconSun.classList.remove('hidden');
                themeIconMoon.classList.add('hidden');
            }
        }

        function applyTheme(choice) {
            if (choice === 'dark') {
                document.documentElement.classList.add('dark');
                try { localStorage.setItem('theme', 'dark'); } catch (e) {}
            } else if (choice === 'light') {
                document.documentElement.classList.remove('dark');
                try { localStorage.setItem('theme', 'light'); } catch (e) {}
            } else {
                try { localStorage.removeItem('theme'); } catch (e) {}
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }

            syncHeaderThemeIcon();
        }

        var stored = null;
        try { stored = localStorage.getItem('theme'); } catch (e) {}
        var initial = stored || 'system';
        radios.forEach(function (r) {
            if (r.value === initial) {
                r.checked = true;
            }
            r.addEventListener('change', function () {
                applyTheme(this.value);
            });
        });

        // Sinkronkan ikon saat halaman pengaturan dibuka
        syncHeaderThemeIcon();
    });
</script>
@endpush
@endsection
