@extends('layouts.app')

@section('content')
@php
    $statusFilter = $statusFilter ?? request('status');
    $sourceFilter = $sourceFilter ?? request('source_type');
    $statusCounts = $statusCounts ?? collect();
    $sourceCounts = $sourceCounts ?? collect();
@endphp

<div class="flex flex-col gap-3 mb-4">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Monitoring Surat</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">Pantau semua pengajuan surat warga beserta status dan asalnya (internal / eksternal).</p>
        </div>
    </div>

    <div class="flex flex-col gap-2">
        <div class="flex flex-wrap gap-2 text-xs">
            @foreach ([
                'baru' => 'Baru',
                'diverifikasi' => 'Diverifikasi',
                'disetujui' => 'Disetujui',
                'selesai' => 'Selesai',
                'pending' => 'Pending',
            ] as $key => $label)
                @php $total = $statusCounts[$key] ?? 0; @endphp
                <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[11px] text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    <span class="inline-block h-1.5 w-1.5 rounded-full mr-1.5
                        {{ $key === 'baru' ? 'bg-slate-400' : '' }}
                        {{ $key === 'diverifikasi' ? 'bg-sky-500' : '' }}
                        {{ $key === 'disetujui' ? 'bg-amber-500' : '' }}
                        {{ $key === 'selesai' ? 'bg-emerald-500' : '' }}
                        {{ $key === 'pending' ? 'bg-rose-500' : '' }}
                    "></span>
                    <span>{{ $label }}: {{ $total }}</span>
                </span>
            @endforeach
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-2 text-xs">
            <label class="flex items-center gap-1">
                <span class="text-slate-500 dark:text-slate-300">Status</span>
                <select name="status" class="rounded-md border border-slate-200 bg-white px-2 py-1 focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    <option value="">Semua</option>
                    @foreach (['baru','diverifikasi','disetujui','selesai','pending'] as $opt)
                        <option value="{{ $opt }}" @selected($statusFilter === $opt)>{{ ucfirst($opt) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex items-center gap-1">
                <span class="text-slate-500 dark:text-slate-300">Asal</span>
                <select name="source_type" class="rounded-md border border-slate-200 bg-white px-2 py-1 focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    <option value="">Semua</option>
                    <option value="internal" @selected($sourceFilter === 'internal')>Internal</option>
                    <option value="external" @selected($sourceFilter === 'external')>External</option>
                </select>
            </label>
            <button type="submit" class="inline-flex items-center rounded-md bg-sky-600 px-3 py-1.5 font-medium text-white">
                Terapkan
            </button>
            @if ($statusFilter || $sourceFilter)
                <a href="{{ route('surat.index') }}" class="inline-flex items-center rounded-md border border-slate-200 bg-white px-3 py-1.5 font-medium text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    Reset
                </a>
            @endif
        </form>
    </div>
</div>

<div class="rounded-xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
        <table class="min-w-full text-xs sm:text-sm dark:text-slate-100">
            <thead class="bg-slate-50 border-b border-slate-200 dark:bg-slate-900 dark:border-slate-700">
                <tr class="text-left text-[11px] uppercase tracking-[0.12em] text-slate-500">
                    <th class="py-2.5 px-3">No.</th>
                    <th class="py-2.5 px-3">Jenis</th>
                    <th class="py-2.5 px-3">Pemohon</th>
                    <th class="py-2.5 px-3">Asal</th>
                    <th class="py-2.5 px-3">Status</th>
                    <th class="py-2.5 px-3">Diajukan</th>
                    <th class="py-2.5 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white dark:bg-slate-950 dark:divide-slate-800">
                @forelse ($surat as $row)
                    @php
                        $status = $row->status;
                        $color = [
                            'baru' => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-100',
                            'diverifikasi' => 'bg-sky-100 text-sky-800 dark:bg-sky-900/40 dark:text-sky-200',
                            'disetujui' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
                            'selesai' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-200',
                            'pending' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-200',
                        ][$status] ?? 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-100';
                    @endphp
                    <tr class="align-top dark:bg-slate-950 dark:hover:bg-slate-900/80">
                        <td class="py-2.5 px-3">{{ $surat->firstItem() + $loop->index }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-900 dark:text-slate-100">{{ $row->suratType->name ?? '-' }}</td>
                        <td class="py-2.5 px-3">
                            <div class="text-slate-900 dark:text-slate-100">{{ $row->applicant_name }}</div>
                            <div class="text-[11px] text-slate-500 dark:text-slate-400">NIK: {{ $row->applicant_nik ?? '-' }}</div>
                        </td>
                        <td class="py-2.5 px-3 text-xs text-slate-700 dark:text-slate-300">
                            @php $origin = $row->source_type ?? 'internal'; @endphp
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                <span class="inline-block h-1.5 w-1.5 rounded-full {{ $origin === 'external' ? 'bg-indigo-500' : 'bg-slate-400' }} mr-1.5"></span>
                                {{ ucfirst($origin) }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $color }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-xs text-slate-600 dark:text-slate-300">{{ optional($row->created_at)->format('d M Y, H:i') }}</td>
                        <td class="py-2.5 px-3 text-right">
                            <a href="{{ route('surat.show', $row) }}" class="inline-flex items-center text-xs text-sky-700 hover:text-sky-800 dark:text-sky-300 dark:hover:text-sky-200">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 px-3 text-center text-xs text-slate-500 dark:text-slate-400">Belum ada data surat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($surat->hasPages())
        <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-800">
            {{ $surat->links() }}
        </div>
    @endif
</div>
@endsection
