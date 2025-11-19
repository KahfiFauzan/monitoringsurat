@extends('dashboard.staff')

@section('content')
<div class="flex flex-col gap-4">
    <div class="rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-sky-900 text-white px-4 sm:px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 shadow-sm">
        <div>
            <h1 class="text-xl sm:text-2xl font-semibold">Dashboard admin</h1>
            <p class="text-sm text-slate-200">Ringkasan monitoring surat dan pengelolaan petugas.</p>
        </div>
        <a href="{{ route('admin.staff.index') }}" class="inline-flex items-center px-3 py-2 rounded-md bg-white text-slate-900 text-xs sm:text-sm font-medium shadow-sm hover:bg-slate-100">
            Kelola petugas
        </a>
    </div>

    @parent
</div>
@endsection
