<?php

namespace App\Http\Controllers;

use App\Models\SuratRequest;
use App\Models\SuratStatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuratStatusController extends Controller
{
    public function update(Request $request, SuratRequest $suratRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'max:50'],
            'note' => ['nullable', 'string'],
            'deadline_at' => ['nullable', 'date'],
        ]);

        $suratRequest->status = $validated['status'];
        if (isset($validated['deadline_at'])) {
            $suratRequest->deadline_at = $validated['deadline_at'];
        }

        $now = now();
        if ($validated['status'] === 'diverifikasi' && ! $suratRequest->verified_at) {
            $suratRequest->verified_at = $now;
        }
        if ($validated['status'] === 'disetujui' && ! $suratRequest->approved_at) {
            $suratRequest->approved_at = $now;
        }
        if ($validated['status'] === 'selesai') {
            $suratRequest->completed_at = $now;
        }

        $suratRequest->save();

        SuratStatusLog::create([
            'surat_request_id' => $suratRequest->id,
            'status' => $validated['status'],
            'note' => $validated['note'] ?? null,
            'changed_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Status surat berhasil diperbarui.');
    }
}
