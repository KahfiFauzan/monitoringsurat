@extends('layouts.app')

@section('content')
<div class="mt-6 space-y-16 lg:space-y-24">
    <section class="grid gap-10 lg:grid-cols-2 items-center">
        <div class="space-y-6">
            <span class="inline-flex items-center rounded-full bg-sky-50 text-sky-700 px-3 py-1 text-xs font-medium border border-sky-100">
                Portal layanan surat desa yang tertata
            </span>
            <div class="space-y-4">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-semibold text-slate-900 leading-tight">
                    Urus surat desa tanpa antre, <span class="text-sky-600">warga</span> tenang, <span class="text-indigo-600">pengurus</span> terarah.
                </h1>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                    Monitoring Surat Desa membantu warga mengirim pengajuan dari mana saja, dan petugas mengelola antrian,
                    tenggat, serta arsip digital dalam satu dashboard yang rapi.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-sky-600 text-white text-sm font-semibold shadow-sm hover:bg-sky-700 transition">
                    Masuk ke dashboard
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-lg border border-slate-200 text-slate-700 text-sm font-semibold bg-white hover:bg-slate-50 transition">
                    Daftar sebagai warga
                </a>
            </div>
            <dl class="grid grid-cols-3 gap-4 text-xs sm:text-sm text-slate-600">
                <div>
                    <dt class="text-slate-500">Desa pengguna</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">10+</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Surat / bulan</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">100+</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Rata-rata respon</dt>
                    <dd class="mt-1 text-lg font-semibold text-slate-900">&lt; 1 hari</dd>
                </div>
            </dl>
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-[0.14em]">Untuk warga</p>
                        <h2 class="text-lg font-semibold text-slate-900">Apa yang bisa dilakukan warga?</h2>
                    </div>
                    <span class="inline-flex items-center rounded-full bg-sky-50 text-sky-700 px-3 py-1 text-[11px] font-medium border border-sky-100">
                        Fokus ke warga
                    </span>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Ajukan berbagai jenis surat dari rumah tanpa perlu antre di kantor desa.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Pantau progres setiap pengajuan dari status Baru hingga Selesai.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Simpan arsip digital surat yang sudah terbit sebagai bukti kapan pun dibutuhkan.
                    </li>
                </ul>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-[0.14em]">Untuk pengurus / petugas</p>
                        <h2 class="text-lg font-semibold text-slate-900">Bagaimana sistem membantu petugas?</h2>
                    </div>
                </div>
                <ul class="space-y-2 text-sm text-slate-600">
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        Lihat antrian surat harian lengkap dengan tenggat dan jenis layanan.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        Catat keputusan pemeriksaan dan permintaan perbaikan langsung di sistem.
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="mt-1 h-1.5 w-1.5 rounded-full bg-sky-500"></span>
                        Pantau riwayat status untuk keperluan audit desa dan laporan pelayanan.
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <section class="space-y-8">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-700 px-3 py-1 text-xs font-medium border border-slate-200">
                Untuk siapa sistem ini?
            </span>
            <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900">Satu portal, beberapa peran</h2>
            <p class="text-sm sm:text-base text-slate-600">
                Warga, petugas, dan admin desa memakai tampilan yang berbeda, tapi semua data tersimpan di satu tempat.
            </p>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-2">
                <h3 class="text-sm font-semibold text-slate-900">Warga</h3>
                <p class="text-sm text-slate-600">Ajukan surat dari rumah, pantau progres, dan simpan arsip digital setiap pengajuan.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-2">
                <h3 class="text-sm font-semibold text-slate-900">Pengurus / Petugas</h3>
                <p class="text-sm text-slate-600">Kelola antrian, tenggat, dan catatan pemeriksaan dengan tampilan yang dirancang untuk kerja harian.</p>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 space-y-2">
                <h3 class="text-sm font-semibold text-slate-900">Admin Desa</h3>
                <p class="text-sm text-slate-600">Atur jenis layanan, role petugas, dan pantau performa pelayanan surat di desa.</p>
            </div>
        </div>
    </section>

    <section class="space-y-8">
        <div class="text-center space-y-3 max-w-2xl mx-auto">
            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-700 px-3 py-1 text-xs font-medium border border-slate-200">
                Alur kerja terpadu
            </span>
            <h2 class="text-2xl sm:text-3xl font-semibold text-slate-900">Dari pengajuan sampai surat di tangan</h2>
            <p class="text-sm sm:text-base text-slate-600">
                Setiap tahap tercatat, sehingga mudah menelusuri siapa melakukan apa, dan kapan.
            </p>
        </div>
        <div class="grid md:grid-cols-4 gap-4 text-sm">
            <div class="rounded-xl border border-sky-100 bg-white p-4 space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-sky-50 text-sky-600 font-semibold text-lg">1</div>
                <div class="font-semibold text-slate-900">Pengajuan online</div>
                <p class="text-slate-600">Warga memilih jenis surat, mengisi data, dan melampirkan berkas tanpa perlu antre di kantor desa.</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-white p-4 space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-amber-50 text-amber-600 font-semibold text-lg">2</div>
                <div class="font-semibold text-slate-900">Verifikasi petugas</div>
                <p class="text-slate-600">Petugas memeriksa kelengkapan, memberi catatan, atau meminta perbaikan berkas.</p>
            </div>
            <div class="rounded-xl border border-indigo-100 bg-white p-4 space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 text-indigo-600 font-semibold text-lg">3</div>
                <div class="font-semibold text-slate-900">Persetujuan pimpinan</div>
                <p class="text-slate-600">Kepala desa atau pejabat terkait memberikan persetujuan digital dengan catatan resmi.</p>
            </div>
            <div class="rounded-xl border border-emerald-100 bg-white p-4 space-y-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 font-semibold text-lg">4</div>
                <div class="font-semibold text-slate-900">Surat siap</div>
                <p class="text-slate-600">Warga menerima notifikasi untuk mengunduh file atau mengambil surat fisik di balai desa.</p>
            </div>
        </div>
    </section>

    <section class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex items-center justify-between flex-wrap gap-3">
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wide">Keunggulan utama</p>
                    <h3 class="text-2xl font-semibold text-slate-900">Monitoring yang bisa dipercaya</h3>
                </div>
                <span class="inline-flex items-center rounded-full bg-sky-50 text-sky-700 px-3 py-1 text-[11px] font-medium border border-sky-100">
                    Audit trail & histori lengkap
                </span>
            </div>
            <div class="grid md:grid-cols-3 gap-4 text-sm">
                <div class="space-y-2 rounded-xl bg-slate-50 border border-slate-100 p-4">
                    <div class="text-3xl font-semibold text-slate-900">98%</div>
                    <p class="text-slate-500">Surat selesai tepat waktu setelah antrian dan tenggat tercatat jelas di sistem.</p>
                </div>
                <div class="space-y-2 rounded-xl bg-slate-50 border border-slate-100 p-4">
                    <div class="text-3xl font-semibold text-slate-900">5 menit</div>
                    <p class="text-slate-500">Rata-rata waktu respon petugas terhadap pengajuan baru setelah ada notifikasi.</p>
                </div>
                <div class="space-y-2 rounded-xl bg-slate-50 border border-slate-100 p-4">
                    <div class="text-3xl font-semibold text-slate-900">0</div>
                    <p class="text-slate-500">Pengajuan hilang karena seluruh aktivitas dan catatan status tersimpan otomatis.</p>
                </div>
            </div>
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                Riwayat status menampilkan siapa yang mengubah, kapan, dan catatan apa yang diberikan. Ini membantu ketika warga datang ke kantor:
                petugas lain bisa langsung menelusuri log tanpa mencari berkas manual.
            </div>
        </div>
    </section>
</div>
@endsection
