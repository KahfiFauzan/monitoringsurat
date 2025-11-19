@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-4">
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Profil saya</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300">Perbarui informasi dasar akun Anda.</p>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5 dark:bg-slate-900 dark:border-slate-800">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-4">
                @php
                    $avatarUrl = $user->avatar_path ? asset('storage/'.$user->avatar_path) : null;
                @endphp
                <div class="h-16 w-16 rounded-full bg-sky-100 flex items-center justify-center overflow-hidden border border-slate-200">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto profil" class="h-16 w-16 object-cover">
                    @else
                        <span class="text-lg font-semibold text-sky-700">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="space-y-1 text-xs text-slate-600 dark:text-slate-400">
                    <p class="font-medium text-slate-800 dark:text-slate-100">Foto profil</p>
                    <p>Pilih gambar JPG atau PNG maksimal 2MB.</p>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                        <label for="avatar" class="inline-flex items-center px-3 py-1.5 rounded-md border border-slate-300 bg-slate-50 text-slate-700 text-xs font-medium cursor-pointer hover:bg-slate-100 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700">
                            Pilih file
                        </label>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400">
                            @if ($avatarUrl)
                                File sudah dipilih
                            @else
                                Belum ada file yang dipilih
                            @endif
                        </span>
                    </div>
                    <input id="avatar" type="file" name="avatar" accept="image/*" class="hidden">
                </div>
            </div>

            <div class="space-y-1 text-sm">
                <label for="name" class="block text-slate-700 dark:text-slate-200">Nama lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="space-y-1 text-sm">
                <label class="block text-slate-700 dark:text-slate-200">Email</label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="block w-full rounded-md border-slate-200 bg-slate-50 text-sm shadow-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                <p class="text-xs text-slate-500 mt-1 dark:text-slate-400">Email digunakan untuk OTP dan notifikasi, hubungi admin jika perlu mengubah email.</p>
            </div>

            <div class="space-y-1 text-sm">
                <label for="phone" class="block text-slate-700 dark:text-slate-200">Nomor HP</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
            </div>

            <div class="border-t border-slate-200 pt-4 mt-2 dark:border-slate-800">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-slate-800 dark:text-slate-100">Ganti password (opsional)</span>
                    <span class="text-[11px] text-slate-500 dark:text-slate-400">Kosongkan jika tidak ingin mengganti</span>
                </div>

                <div class="space-y-1 text-sm">
                    <label for="password" class="block text-slate-700 dark:text-slate-200">Password baru</label>
                    <input id="password" type="password" name="password"
                           class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                </div>

                <div class="space-y-1 text-sm mt-3">
                    <label for="password_confirmation" class="block text-slate-700 dark:text-slate-200">Konfirmasi password baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 text-xs text-slate-500 dark:text-slate-400">
                <div>
                    <div>Role: <span class="font-medium uppercase">{{ $user->role }}</span></div>
                    @if ($user->last_login_at)
                        <div class="mt-0.5">Login terakhir: {{ $user->last_login_at->format('d M Y, H:i') }}</div>
                    @endif
                </div>
            </div>

            <div class="pt-4 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="text-xs text-slate-600 hover:text-slate-800 dark:text-slate-300 dark:hover:text-slate-100">&larr; Kembali ke dashboard</a>
                <button type="submit" class="inline-flex items-center px-4 py-2.5 rounded-md bg-sky-600 text-white text-sm font-medium shadow-sm hover:bg-sky-700">
                    Simpan perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
