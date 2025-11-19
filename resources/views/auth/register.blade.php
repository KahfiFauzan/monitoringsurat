@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Daftar akun warga</h1>
        <p class="text-sm text-slate-600 mt-1 dark:text-slate-300">Isi data sesuai KTP agar petugas desa mudah memverifikasi.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 dark:bg-slate-900 dark:border-slate-800">
        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf

            <div class="space-y-1 text-sm">
                <label for="name" class="block text-slate-700 dark:text-slate-200">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="email" class="block text-slate-700 dark:text-slate-200">Email (Gmail disarankan)</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="phone" class="block text-slate-700 dark:text-slate-200">Nomor HP (opsional)</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password" class="block text-slate-700 dark:text-slate-200">Password</label>
                <input id="password" type="password" name="password" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password_confirmation" class="block text-slate-700 dark:text-slate-200">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                Daftar &amp; kirim OTP verifikasi
            </button>
        </form>

        <p class="mt-4 text-xs text-center text-slate-600 dark:text-slate-300">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-sky-600 hover:text-sky-700 font-medium dark:text-sky-300 dark:hover:text-sky-200">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
