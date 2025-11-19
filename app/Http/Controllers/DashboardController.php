<?php

namespace App\Http\Controllers;

use App\Models\SuratRequest;
use App\Models\SuratType;
use App\Models\SuratStatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('dashboard.admin');
        }

        if ($user->isStaff()) {
            return redirect()->route('dashboard.staff');
        }

        return redirect()->route('dashboard.warga');
    }

    public function warga(Request $request): View
    {
        $user = $request->user();

        $surat = SuratRequest::with(['suratType', 'statusLogs'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $stats = $this->buildUserStats($user->id);

        $latestActivities = SuratStatusLog::with(['suratRequest.suratType'])
            ->whereHas('suratRequest', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboard.warga', [
            'surat' => $surat,
            'stats' => $stats,
            'latestActivities' => $latestActivities,
        ]);
    }

    public function wargaSuratIndex(Request $request): View
    {
        $user = $request->user();

        $surat = SuratRequest::with(['suratType'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        return view('warga.surat-index', [
            'surat' => $surat,
        ]);
    }

    public function staff(Request $request): View
    {
        $surat = SuratRequest::with(['suratType', 'pemohon'])
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        [$startDate, $endDate] = $this->resolveRange($request);

        $stats = $this->buildStats($startDate, $endDate);

        $prioritySurat = SuratRequest::with(['suratType', 'pemohon'])
            ->whereNotNull('deadline_at')
            ->where('status', '!=', 'selesai')
            ->orderBy('deadline_at')
            ->limit(5)
            ->get();

        return view('dashboard.staff', [
            'surat' => $surat,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'prioritySurat' => $prioritySurat,
        ]);
    }

    public function admin(Request $request): View
    {
        $surat = SuratRequest::with(['suratType', 'pemohon'])
            ->latest()
            ->paginate(10)
            ->appends($request->query());

        [$startDate, $endDate] = $this->resolveRange($request);

        $stats = $this->buildStats($startDate, $endDate);

        $prioritySurat = SuratRequest::with(['suratType', 'pemohon'])
            ->whereNotNull('deadline_at')
            ->where('status', '!=', 'selesai')
            ->orderBy('deadline_at')
            ->limit(5)
            ->get();

        return view('dashboard.admin', [
            'surat' => $surat,
            'stats' => $stats,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'prioritySurat' => $prioritySurat,
        ]);
    }

    public function suratIndex(Request $request): View
    {
        $query = SuratRequest::with(['suratType', 'pemohon'])
            ->latest();

        $status = $request->query('status');
        $sourceType = $request->query('source_type');

        if ($status && in_array($status, ['baru', 'diverifikasi', 'disetujui', 'selesai', 'pending'], true)) {
            $query->where('status', $status);
        }

        if ($sourceType && in_array($sourceType, ['internal', 'external'], true)) {
            $query->where('source_type', $sourceType);
        }

        $surat = $query->paginate(20)->appends($request->query());

        $statusCounts = SuratRequest::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $sourceCounts = SuratRequest::selectRaw('source_type, COUNT(*) as total')
            ->groupBy('source_type')
            ->pluck('total', 'source_type');

        return view('surat.index', [
            'surat' => $surat,
            'statusCounts' => $statusCounts,
            'sourceCounts' => $sourceCounts,
            'statusFilter' => $status,
            'sourceFilter' => $sourceType,
        ]);
    }

    public function suratShow(SuratRequest $suratRequest): View
    {
        $suratRequest->load(['suratType', 'pemohon', 'statusLogs.user']);

        return view('surat.show', [
            'surat' => $suratRequest,
        ]);
    }

    public function wargaSuratShow(SuratRequest $suratRequest, Request $request): RedirectResponse|View
    {
        if ($suratRequest->user_id !== $request->user()->id) {
            return redirect()->route('dashboard.warga');
        }

        $suratRequest->load(['suratType', 'statusLogs.user']);

        return view('warga.surat-show', [
            'surat' => $suratRequest,
        ]);
    }

    public function downloadSurat(SuratRequest $suratRequest, Request $request)
    {
        $user = $request->user();

        if ($user->isWarga() && $suratRequest->user_id !== $user->id) {
            abort(403);
        }

        if (! $suratRequest->document_path || ! Storage::disk('public')->exists($suratRequest->document_path)) {
            return back()->withErrors([
                'document' => 'File surat belum tersedia.',
            ]);
        }

        return Storage::disk('public')->download($suratRequest->document_path, 'surat-'.$suratRequest->id.'.pdf');
    }

    protected function buildStats(Carbon $startDate, Carbon $endDate): array
    {
        $perDay = SuratRequest::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $perType = SuratRequest::selectRaw('surat_type_id, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('surat_type_id')
            ->with('suratType')
            ->get();

        $perStatus = SuratRequest::selectRaw('status, COUNT(*) as total')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get();

        $overdueCount = SuratRequest::whereNotNull('deadline_at')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('deadline_at', '<', now())
            ->where('status', '!=', 'selesai')
            ->count();

        $total = $perStatus->sum('total');

        return [
            'perDay' => $perDay,
            'perType' => $perType,
            'perStatus' => $perStatus,
            'overdueCount' => $overdueCount,
            'total' => $total,
        ];
    }

    protected function buildUserStats(int $userId): array
    {
        $perDay = SuratRequest::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $perType = SuratRequest::selectRaw('surat_type_id, COUNT(*) as total')
            ->where('user_id', $userId)
            ->groupBy('surat_type_id')
            ->with('suratType')
            ->get();

        $perStatus = SuratRequest::selectRaw('status, COUNT(*) as total')
            ->where('user_id', $userId)
            ->groupBy('status')
            ->get();

        $overdueCount = SuratRequest::where('user_id', $userId)
            ->whereNotNull('deadline_at')
            ->where('deadline_at', '<', now())
            ->where('status', '!=', 'selesai')
            ->count();

        $total = $perStatus->sum('total');

        return [
            'perDay' => $perDay,
            'perType' => $perType,
            'perStatus' => $perStatus,
            'overdueCount' => $overdueCount,
            'total' => $total,
        ];
    }

    protected function resolveRange(Request $request): array
    {
        $endDate = $request->query('end_date')
            ? Carbon::parse($request->query('end_date'))->endOfDay()
            : now()->endOfDay();

        $startDate = $request->query('start_date')
            ? Carbon::parse($request->query('start_date'))->startOfDay()
            : $endDate->copy()->subMonths(6)->startOfDay();

        if ($startDate->greaterThan($endDate)) {
            [$startDate, $endDate] = [$endDate->copy()->startOfDay(), $startDate->copy()->endOfDay()];
        }

        return [$startDate, $endDate];
    }
}
