@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Lupa password</h1>
        <p class="text-sm text-slate-600 mt-1 dark:text-slate-300">Masukkan email akun Anda. Jika terdaftar, kami akan mengirim kode OTP untuk reset password.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 dark:bg-slate-900 dark:border-slate-800">
        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div class="space-y-1 text-sm">
                <label for="email" class="block text-slate-700 dark:text-slate-200">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                Kirim kode OTP reset password
            </button>
        </form>
    </div>
</div>
@endsection
