@extends('layouts.app')

@section('content')
<div class="flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Dashboard petugas</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">Pantau antrian dan status surat warga.</p>
        </div>
    </div>

    @php
        $statusCounts = $stats['perStatus']->pluck('total', 'status');
        $countBaru = $statusCounts['baru'] ?? 0;
        $countProses = ($statusCounts['diverifikasi'] ?? 0) + ($statusCounts['disetujui'] ?? 0);
        $countSelesai = $statusCounts['selesai'] ?? 0;
        $countPending = $statusCounts['pending'] ?? 0;
        $overdueCount = $stats['overdueCount'] ?? 0;
        $total = $stats['total'] ?? 0;
    @endphp

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs sm:text-sm">
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Baru masuk</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $countBaru }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Perlu dicek dan diverifikasi.</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Sedang proses</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $countProses }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Diverifikasi / disetujui.</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Selesai</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $countSelesai }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Siap diunduh warga.</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Pending</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $countPending }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Kurang syarat / menunggu dokumen.</div>
            <div class="mt-0.5 text-[11px] text-rose-700 font-medium">Lewat tenggat: {{ $overdueCount }}</div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-">
        <div class="md:col-span-2 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Grafik pengajuan 30 hari terakhir</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-300">Total pengajuan per hari.</p>
                </div>
            </div>
            <div class="aspect-[4/2]">
                <canvas id="chart-per-day"></canvas>
            </div>
        </div>
        <div class="space-y-4">
            @if (isset($prioritySurat) && $prioritySurat->count())
                <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4 dark:border-amber-500/60 dark:bg-amber-500/10">
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100 mb-2">Prioritas berdasarkan tenggat</h2>
                    <ul class="space-y-2 text-xs">
                        @foreach ($prioritySurat as $row)
                            @php
                                $isLate = $row->deadline_at && $row->deadline_at->isPast() && $row->status !== 'selesai';
                            @endphp
                            <li class="flex justify-between gap-2">
                                <div>
                                    <div class="font-medium text-slate-900 dark:text-slate-100">{{ $row->suratType->name ?? '-' }}</div>
                                    <div class="text-[11px] text-slate-500 dark:text-slate-400">{{ $row->applicant_name ?? 'Warga' }}</div>
                                </div>
                                <div class="text-right text-[11px]">
                                    @if ($row->deadline_at)
                                        <div class="{{ $isLate ? 'text-rose-700 font-semibold' : 'text-slate-600' }}">
                                            {{ $row->deadline_at->format('d M Y, H:i') }}
                                        </div>
                                    @else
                                        <div class="text-slate-400 dark:text-slate-500">Tanpa tenggat</div>
                                    @endif
                                    <div class="text-slate-500 capitalize">{{ $row->status }}</div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

    <div class="rounded-xl border border-slate-200 bg-white p-4 space-y-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Jenis surat yang diajukan</h2>
                <p class="text-xs text-slate-500 dark:text-slate-300">Total per jenis sesuai rentang tanggal.</p>
            </div>
            <form method="GET" class="flex flex-wrap items-center gap-2 text-xs">
                @foreach(request()->except(['start_date','end_date']) as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
                <label class="flex items-center gap-1">
                    <span class="text-slate-500 dark:text-slate-300">Dari</span>
                    <input type="date" name="start_date" value="{{ optional($startDate)->format('Y-m-d') }}" class="rounded-md border border-slate-200 px-2 py-1 focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" />
                </label>
                <label class="flex items-center gap-1">
                    <span class="text-slate-500 dark:text-slate-300">Sampai</span>
                    <input type="date" name="end_date" value="{{ optional($endDate)->format('Y-m-d') }}" class="rounded-md border border-slate-200 px-2 py-1 focus:border-sky-500 focus:ring-sky-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" />
                </label>
                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md bg-sky-600 text-white font-medium">
                    Terapkan
                </button>
            </form>
        </div>
        <div class="aspect-[4/2]">
            <canvas id="chart-per-type-bar"></canvas>
        </div>
    </div>

    {{-- Kartu daftar surat dipindahkan ke halaman Monitoring Surat (/surat) --}}
</div>
@endsection

@push('scripts')
<script>
    let perDayLabels = @json($stats['perDay']->pluck('date'));
    let perDayData = @json($stats['perDay']->pluck('total'));
    let perTypeLabels = @json($stats['perType']->map(fn($row) => optional($row->suratType)->name ?? 'Tidak diketahui'));
    let perTypeData = @json($stats['perType']->pluck('total'));

    if (!perDayLabels.length) {
        const today = new Date();
        perDayLabels = [];
        perDayData = [];

        for (let i = 6; i >= 0; i--) {
            const d = new Date();
            d.setDate(today.getDate() - i);
            perDayLabels.push(d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }));
            perDayData.push(Math.floor(Math.random() * 5) + 1);
        }
    }

    if (!perTypeLabels.length) {
        perTypeLabels = ['SKTM', 'Domisili', 'Kelahiran', 'Kematian'];
        perTypeData = [3, 2, 1, 1];
    }

    const ctxDay = document.getElementById('chart-per-day');
    if (ctxDay) {
        new Chart(ctxDay, {
            type: 'line',
            data: {
                labels: perDayLabels,
                datasets: [{
                    label: 'Jumlah surat',
                    data: perDayData,
                    borderColor: '#0ea5e9',
                    backgroundColor: 'rgba(14,165,233,0.1)',
                    tension: 0.25,
                    fill: true,
                    pointRadius: 3,
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, ticks: { precision:0 } }
                },
                plugins: { legend: { display: false } }
            }
        });
    }

    const ctxType = document.getElementById('chart-per-type');
    if (ctxType) {
        new Chart(ctxType, {
            type: 'doughnut',
            data: {
                labels: perTypeLabels,
                datasets: [{
                    data: perTypeData,
                    backgroundColor: ['#0ea5e9','#6366f1','#22c55e','#f97316','#e11d48'],
                }]
            },
            options: {
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    const ctxTypeBar = document.getElementById('chart-per-type-bar');
    if (ctxTypeBar) {
        new Chart(ctxTypeBar, {
            type: 'bar',
            data: {
                labels: perTypeLabels,
                datasets: [{
                    label: 'Jumlah pengajuan',
                    data: perTypeData,
                    backgroundColor: '#0ea5e9',
                    borderRadius: 6,
                    maxBarThickness: 36,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }
</script>
@endpush
