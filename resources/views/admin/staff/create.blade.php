@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Tambah petugas baru</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">Admin memasukkan data petugas secara manual. Petugas akan login menggunakan OTP.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">
            Kembali
        </a>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-4">
            @csrf

            <div class="space-y-1 text-sm">
                <label for="name" class="block text-slate-700 dark:text-slate-200">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="email" class="block text-slate-700 dark:text-slate-200">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="phone" class="block text-slate-700 dark:text-slate-200">Nomor HP (opsional)</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone') }}"
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password" class="block text-slate-700 dark:text-slate-200">Password awal</label>
                <input id="password" type="password" name="password" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label for="password_confirmation" class="block text-slate-700 dark:text-slate-200">Konfirmasi password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                <p class="text-[11px] text-slate-500 mt-1 dark:text-slate-400">Beritahu petugas email & password ini. Setiap login tetap memakai OTP ke email.</p>
            </div>

            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                Simpan petugas
            </button>
        </form>
    </div>
</div>
@endsection
