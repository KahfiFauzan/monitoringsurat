@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
    <div>
        <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Daftar petugas</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300">Petugas akan menggunakan login OTP untuk mengakses dashboard.</p>
    </div>
    <a href="{{ route('admin.staff.create') }}" class="inline-flex items-center px-3 py-2 rounded-md bg-sky-600 text-white text-xs sm:text-sm font-medium shadow-sm hover:bg-sky-700">
        Tambah petugas
    </a>
</div>

<div class="rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
        <table class="min-w-full text-xs sm:text-sm">
            <thead class="bg-slate-50 border-b border-slate-200 dark:bg-slate-800 dark:border-slate-700">
                <tr class="text-left text-[11px] uppercase tracking-[0.12em] text-slate-500 dark:text-slate-300">
                    <th class="py-2.5 px-3">No.</th>
                    <th class="py-2.5 px-3">Nama</th>
                    <th class="py-2.5 px-3">Email</th>
                    <th class="py-2.5 px-3">HP</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3">Login terakhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse ($staff as $row)
                    <tr>
                        <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300">{{ $loop->iteration }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900 dark:text-slate-100">{{ $row->name }}</td>
                        <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300">{{ $row->email }}</td>
                        <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300">{{ $row->phone ?? '-' }}</td>
                        <td class="py-2.5 px-3">
                            @if ($row->is_active)
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200">Aktif</span>
                            @else
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-100">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-2.5 px-3 text-xs text-slate-600 dark:text-slate-300">{{ optional($row->last_login_at)->format('d M Y, H:i') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-3 text-center text-xs text-slate-500 dark:text-slate-400">Belum ada petugas yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
