@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-6">
    <div class="mb-4 text-center">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Verifikasi OTP Registrasi</h1>
        <p class="text-sm text-slate-600 mt-1 dark:text-slate-300">Masukkan 6 digit kode OTP yang dikirim ke email Anda untuk mengaktifkan akun.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 space-y-4 dark:bg-slate-900 dark:border-slate-800">
        <form method="POST" action="{{ route('register.otp.verify') }}" class="space-y-4">
            @csrf

            <div class="space-y-1 text-sm">
                <label for="code" class="block text-slate-700 dark:text-slate-200">Kode OTP</label>
                <input id="code" type="text" name="code" value="{{ old('code') }}" required maxlength="6"
                       class="tracking-[0.3em] text-center uppercase block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                <p class="text-xs text-slate-500 mt-1 dark:text-slate-400">Kode berlaku selama 5 menit.</p>
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                Verifikasi &amp; aktifkan akun
            </button>
        </form>

        <form method="POST" action="{{ route('register.otp.resend') }}" class="text-center">
            @csrf
            <button type="submit" class="text-xs text-sky-600 hover:text-sky-700 dark:text-sky-300 dark:hover:text-sky-200">Kirim ulang kode OTP</button>
        </form>
    </div>
</div>
@endsection
