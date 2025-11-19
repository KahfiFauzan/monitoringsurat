@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Reset password dengan OTP</h1>
        <p class="text-sm text-slate-600 mt-1 dark:text-slate-300">Cek email Anda, lalu masukkan email, kode OTP, dan password baru.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 dark:bg-slate-900 dark:border-slate-800">
        <form method="POST" action="{{ route('password.reset.otp') }}" class="space-y-4">
            @csrf

            <div class="space-y-1 text-sm">
                <label for="email" class="block text-slate-700 dark:text-slate-200">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="code" class="block text-slate-700 dark:text-slate-200">Kode OTP</label>
                <input id="code" type="text" name="code" value="{{ old('code') }}" required maxlength="6"
                       class="tracking-[0.3em] text-center uppercase block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password" class="block text-slate-700 dark:text-slate-200">Password baru</label>
                <input id="password" type="password" name="password" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password_confirmation" class="block text-slate-700 dark:text-slate-200">Konfirmasi password baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                Simpan password baru
            </button>
        </form>
    </div>
</div>
@endsection
