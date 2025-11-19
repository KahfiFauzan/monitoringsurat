@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-4">
    <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 dark:border-slate-800 dark:bg-slate-900">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Daftar surat saya</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">Lihat seluruh riwayat surat yang pernah Anda ajukan beserta status dan tenggatnya.</p>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between text-sm dark:border-slate-800">
            <div class="font-semibold text-slate-900 dark:text-slate-100">Daftar surat</div>
        </div>

        @if ($surat->isEmpty())
            <div class="px-4 py-6 text-sm text-slate-600 dark:text-slate-300">Belum ada surat yang tercatat di sistem untuk akun Anda.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm dark:text-slate-100">
                    <thead class="bg-slate-50 border-b border-slate-200 dark:bg-slate-900 dark:border-slate-700">
                        <tr class="text-left text-xs uppercase tracking-[0.12em] text-slate-500 dark:text-slate-300">
                            <th class="py-2.5 px-3">Jenis</th>
                            <th class="py-2.5 px-3">Subjek</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3">Tenggat</th>
                            <th class="py-2.5 px-3">Diajukan</th>
                            <th class="py-2.5 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white dark:bg-slate-950 dark:divide-slate-800">
                        @foreach ($surat as $row)
                            @php
                                $status = $row->status;
                                $color = [
                                    'baru' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-100',
                                    'diverifikasi' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-200',
                                    'disetujui' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
                                    'selesai' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
                                    'pending' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200',
                                ][$status] ?? 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-100';

                                $isLate = $row->deadline_at && $row->deadline_at->isPast() && $row->status !== 'selesai';
                            @endphp
                            <tr class="align-top {{ $isLate ? 'bg-rose-50 dark:bg-rose-900/40' : 'dark:bg-slate-950' }} dark:hover:bg-slate-900/80">
                                <td class="py-2.5 px-3 font-medium text-slate-900 dark:text-slate-100">
                                    {{ $row->suratType->name ?? '-' }}
                                </td>
                                <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300">
                                    {{ $row->subject ?? '-' }}
                                </td>
                                <td class="py-2.5 px-3">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $color }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-xs text-slate-600 dark:text-slate-300">
                                    @if ($row->deadline_at)
                                        <span class="{{ $isLate ? 'text-rose-700 font-semibold' : '' }}">
                                            {{ $row->deadline_at->format('d M Y, H:i') }}
                                        </span>
                                    @else
                                        <span class="text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="py-2.5 px-3 text-xs text-slate-600 dark:text-slate-300">
                                    {{ optional($row->created_at)->format('d M Y, H:i') }}
                                </td>
                                <td class="py-2.5 px-3 text-right">
                                    <a href="{{ route('warga.surat.show', $row) }}" class="inline-flex items-center text-xs text-sky-700 hover:text-sky-800 dark:text-sky-300 dark:hover:text-sky-200">
                                        Lihat detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-800">
                {{ $surat->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
