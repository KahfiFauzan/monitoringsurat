@extends('layouts.app')

@section('content')
@php
    $statusCounts = $stats['perStatus']->pluck('total', 'status');
    $countBaru = $statusCounts['baru'] ?? 0;
    $countProses = ($statusCounts['diverifikasi'] ?? 0) + ($statusCounts['disetujui'] ?? 0);
    $countSelesai = $statusCounts['selesai'] ?? 0;
    $countPending = $statusCounts['pending'] ?? 0;
    $overdueCount = $stats['overdueCount'] ?? 0;
    $total = $stats['total'] ?? 0;
    $donePercentage = $total > 0 ? round(($countSelesai / max($total, 1)) * 100) : 0;

    $topTypeName = null;
    $topTypeTotal = 0;
    if (!empty($stats['perType']) && $stats['perType']->count()) {
        $topTypeRow = $stats['perType']->sortByDesc('total')->first();
        if ($topTypeRow) {
            $topTypeName = optional($topTypeRow->suratType)->name ?? 'Surat';
            $topTypeTotal = $topTypeRow->total;
        }
    }
@endphp

<div class="flex flex-col gap-4">
    <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 dark:border-slate-800 dark:bg-slate-900">
        <div>
            <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">Monitoring status surat saya</h1>
            <p class="text-sm text-slate-600 dark:text-slate-300">Pantau status semua surat yang pernah Anda ajukan, termasuk tenggat dan riwayat perubahannya.</p>
            <p class="text-xs text-slate-500 mt-1 dark:text-slate-400">Sekitar {{ $donePercentage }}% pengajuan Anda sudah berstatus selesai.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('warga.surat.index') }}" class="inline-flex items-center rounded-md bg-sky-600 px-3 py-1.5 text-xs sm:text-sm font-medium text-white shadow-sm hover:bg-sky-700">
                Lihat daftar surat saya
            </a>
        </div>
    </div>

    @if ($overdueCount > 0)
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs sm:text-sm text-amber-900 flex items-start gap-2 dark:border-amber-500/60 dark:bg-amber-500/10 dark:text-amber-100">
            <span class="mt-0.5 inline-flex h-5 w-5 items-center justify-center rounded-full bg-amber-100 text-[11px] font-semibold">!</span>
            <div>
                <div class="font-medium">Ada {{ $overdueCount }} pengajuan yang melewati tenggat waktu.</div>
                <div class="text-[11px] sm:text-xs">Silakan cek detail surat untuk melihat catatan dari petugas dan lengkapi dokumen yang kurang.</div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs sm:text-sm">
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Total pengajuan</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $stats['total'] ?? 0 }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Seluruh riwayat surat Anda di sistem.</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Sedang diproses</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $countBaru + $countProses + $countPending }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Baru, diverifikasi, disetujui, atau pending.</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Selesai</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $countSelesai }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Siap diunduh dan digunakan.</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
            <div class="text-slate-500 dark:text-slate-300">Melewati tenggat</div>
            <div class="mt-1 text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $overdueCount }}</div>
            <div class="mt-1 text-[11px] text-slate-500 dark:text-slate-400">Pengajuan butuh tindak lanjut.</div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div class="md:col-span-2 rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-slate-100">Grafik pengajuan 30 hari terakhir</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-300">Jumlah surat yang Anda ajukan per hari.</p>
                </div>
            </div>
            <div class="aspect-[4/2]">
                <canvas id="chart-warga-per-day"></canvas>
            </div>
        </div>
        <div class="space-y-3">
            <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-sm font-semibold text-slate-900 mb-2 dark:text-slate-100">Status singkat</h2>
                <dl class="space-y-1 text-xs">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-300">Baru</dt>
                        <dd class="font-medium text-slate-800 dark:text-slate-100">{{ $countBaru }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-300">Dalam proses</dt>
                        <dd class="font-medium text-slate-800 dark:text-slate-100">{{ $countProses }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-300">Pending</dt>
                        <dd class="font-medium text-slate-800 dark:text-slate-100">{{ $countPending }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500 dark:text-slate-300">Selesai</dt>
                        <dd class="font-medium text-slate-800 dark:text-slate-100">{{ $countSelesai }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-sm font-semibold text-slate-900 mb-2 dark:text-slate-100">Aktivitas terakhir</h2>
                <div class="space-y-2 max-h-48 overflow-y-auto text-xs">
                    @forelse ($latestActivities as $log)
                        <div class="flex gap-2">
                            <div class="mt-0.5 h-5 w-5 rounded-full bg-sky-50 border border-sky-100 flex items-center justify-center text-[10px] text-sky-700 font-semibold">
                                {{ strtoupper(substr($log->status, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-slate-800 font-medium dark:text-slate-100">
                                {{ ucfirst($log->status) }}
                                <span class="text-slate-400">•</span>
                                <span class="text-slate-600">{{ optional(optional($log->suratRequest)->suratType)->name ?? 'Surat' }}</span>
                                <div class="text-[11px] text-slate-400 mt-0.5 dark:text-slate-500">{{ optional($log->created_at)->diffForHumans() }}</div>
                            </div>
                        </div>
                    @empty
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Belum ada aktivitas status surat.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <h2 class="text-sm font-semibold text-slate-900 mb-2 dark:text-slate-100">Catatan monitoring</h2>
        @if ($topTypeName)
            <p class="text-xs text-slate-500 mb-2 dark:text-slate-300">Jenis surat yang paling sering Anda ajukan: <span class="font-medium text-slate-800 dark:text-slate-100">{{ $topTypeName }}</span> ({{ $topTypeTotal }}x).</p>
        @endif
        <ul class="space-y-1.5 text-xs text-slate-600 list-disc list-inside dark:text-slate-300">
            <li>Kartu ringkasan di atas menunjukkan total pengajuan, yang sedang diproses, selesai, dan melewati tenggat.</li>
            <li>Grafik pengajuan menampilkan jumlah surat yang Anda ajukan per hari dalam 30 hari terakhir.</li>
            <li>Bagian "Status singkat" merangkum jumlah surat pada setiap status (baru, dalam proses, pending, selesai).</li>
            <li>Bagian "Aktivitas terakhir" berisi timeline perubahan status terbaru sebagai jejak audit.</li>
            <li>Untuk melihat daftar lengkap dan detail setiap surat, gunakan tombol "Lihat daftar surat saya" di atas.</li>
        </ul>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('chart-warga-per-day');
        if (!canvas) return;

        let labels = @json($stats['perDay']->pluck('date'));
        let data = @json($stats['perDay']->pluck('total'));

        const maxValue = data.length ? Math.max(...data) : 0;

        if (!labels.length) {
            const today = new Date();
            labels = [];
            data = [];

            for (let i = 6; i >= 0; i--) {
                const d = new Date();
                d.setDate(today.getDate() - i);
                labels.push(d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' }));
                data.push(Math.floor(Math.random() * 2));
            }
        }

        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pengajuan surat',
                    data: data,
                    borderColor: '#0ea5e9',
                    backgroundColor: 'rgba(14,165,233,0.1)',
                    tension: 0.25,
                    fill: true,
                    pointRadius: 3,
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, stepSize: 1 },
                        suggestedMax: maxValue + 1,
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    });
</script>
@endpush
@endsection
