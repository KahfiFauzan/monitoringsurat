@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-10 space-y-6">
    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4 shadow-sm">
        <h1 class="text-lg font-semibold text-amber-900">Sesi halaman sudah berakhir</h1>
        <p class="mt-1 text-sm text-amber-800">
            Halaman yang Anda buka sudah tidak berlaku lagi, biasanya karena formulir dibuka terlalu lama atau tombol kembali browser digunakan setelah mengirim data.
        </p>
        <p class="mt-3 text-xs text-amber-800/90">
            Silakan muat ulang halaman atau kembali ke halaman utama sebelum melanjutkan.
        </p>
    </div>

    <div class="flex flex-wrap gap-3 text-sm">
        @auth
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-sky-600 text-white font-medium shadow-sm hover:bg-sky-700">
                Kembali ke dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-md bg-sky-600 text-white font-medium shadow-sm hover:bg-sky-700">
                Kembali ke halaman masuk
            </a>
        @endauth
        <button type="button" onclick="window.location.reload()" class="inline-flex items-center px-4 py-2 rounded-md border border-slate-300 bg-white text-slate-700 font-medium shadow-sm hover:bg-slate-50">
            Muat ulang halaman
        </button>
    </div>
</div>
@endsection
