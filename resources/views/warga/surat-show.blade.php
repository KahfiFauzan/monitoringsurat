@extends('layouts.app')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <div>
        <h1 class="text-xl font-semibold text-slate-900">Detail surat</h1>
        <p class="text-sm text-slate-600">Riwayat status dan informasi surat pengajuan Anda.</p>
    </div>
    <a href="{{ route('dashboard.warga') }}" class="text-xs text-slate-600 hover:text-slate-800">&larr; Kembali ke daftar</a>
</div>

<div class="grid md:grid-cols-3 gap-4">
    <div class="md:col-span-2 space-y-4">
        <div class="rounded-lg border border-slate-200 bg-white p-4 text-sm">
            <dl class="grid grid-cols-2 gap-y-2 gap-x-4">
                <div>
                    <dt class="text-slate-500 text-xs">Jenis surat</dt>
                    <dd class="text-slate-900 font-medium">{{ $surat->suratType->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Status</dt>
                    <dd>
                        @php
                            $status = $surat->status;
                            $color = [
                                'baru' => 'bg-slate-100 text-slate-700',
                                'diverifikasi' => 'bg-sky-100 text-sky-800',
                                'disetujui' => 'bg-amber-100 text-amber-800',
                                'selesai' => 'bg-emerald-100 text-emerald-800',
                                'pending' => 'bg-rose-100 text-rose-800',
                            ][$status] ?? 'bg-slate-100 text-slate-700';
                        @endphp
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $color }}">
                            {{ ucfirst($status) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Nama pemohon</dt>
                    <dd class="text-slate-900">{{ $surat->applicant_name }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">NIK</dt>
                    <dd class="text-slate-900">{{ $surat->applicant_nik ?? '-' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-slate-500 text-xs">Alamat</dt>
                    <dd class="text-slate-900">{{ $surat->applicant_address ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Diajukan</dt>
                    <dd class="text-slate-900">{{ optional($surat->created_at)->format('d M Y, H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500 text-xs">Tenggat (estimasi)</dt>
                    <dd class="text-slate-900">{{ optional($surat->deadline_at)->format('d M Y, H:i') ?? '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-4 text-sm">
            <h2 class="text-sm font-semibold text-slate-900 mb-3">Timeline aktivitas</h2>
            @if ($surat->statusLogs->isEmpty())
                <p class="text-xs text-slate-500">Belum ada catatan aktivitas.</p>
            @else
                <ol class="relative border-l border-slate-200 ml-2 space-y-3">
                    @foreach ($surat->statusLogs as $log)
                        <li class="ml-3">
                            <div class="absolute -left-1.5 mt-1 h-3 w-3 rounded-full bg-sky-500 border border-white"></div>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-slate-900">{{ ucfirst($log->status) }}</span>
                                <span class="text-[11px] text-slate-500">{{ optional($log->created_at)->format('d M Y, H:i') }}</span>
                            </div>
                            @if ($log->note)
                                <p class="text-xs text-slate-600 mt-0.5">{{ $log->note }}</p>
                            @endif
                            @if ($log->user)
                                <p class="text-[11px] text-slate-500 mt-0.5">Oleh: {{ $log->user->name }} ({{ $log->user->role }})</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>

    <div class="space-y-3">
        <div class="rounded-lg border border-slate-200 bg-white p-4 text-sm">
            <h2 class="text-sm font-semibold text-slate-900 mb-2">Dokumen</h2>
            @if ($surat->document_path)
                <a href="{{ route('surat.download', $surat) }}" class="inline-flex items-center text-xs text-sky-700 hover:text-sky-800">
                    Unduh surat (PDF)
                </a>
            @else
                <p class="text-xs text-slate-500">File surat belum tersedia. Anda akan mendapatkannya setelah status selesai.</p>
            @endif
        </div>
    </div>
</div>
@endsection
