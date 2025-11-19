@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Masuk ke akun</h1>
        <p class="text-sm text-slate-600 mt-1 dark:text-slate-300">Gunakan email dan password akun yang sudah terdaftar.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 dark:bg-slate-900 dark:border-slate-800">
        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div class="space-y-1 text-sm">
                <label for="email" class="block text-slate-700 dark:text-slate-200">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password" class="block text-slate-700 dark:text-slate-200">Password</label>
                <input id="password" type="password" name="password" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="flex items-center justify-between text-xs">
                <a href="{{ route('password.request') }}" class="text-sky-600 hover:text-sky-700 dark:text-sky-300 dark:hover:text-sky-200">Lupa password?</a>
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                Masuk
            </button>
        </form>

        <p class="mt-4 text-xs text-center text-slate-600 dark:text-slate-300">
            Belum punya akun warga?
            <a href="{{ route('register') }}" class="text-sky-600 hover:text-sky-700 font-medium dark:text-sky-300 dark:hover:text-sky-200">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
