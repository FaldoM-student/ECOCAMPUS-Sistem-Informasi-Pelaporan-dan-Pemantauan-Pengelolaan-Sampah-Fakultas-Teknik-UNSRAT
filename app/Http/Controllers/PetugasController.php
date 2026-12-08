<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\StatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'baru' => Report::where('status', 'BARU')->count(),
            'diproses' => Report::where('status', 'DIPROSES')->count(),
            'selesai' => Report::where('status', 'SELESAI')->count(),
            'ditolak' => Report::where('status', 'DITOLAK')->count(),
        ];

        $urgentReports = Report::with(['reporter', 'wasteSpot'])
            ->whereIn('status', ['BARU', 'DIPROSES'])
            ->orderByRaw("FIELD(status, 'BARU', 'DIPROSES')")
            ->orderBy('submitted_at', 'asc')
            ->limit(8)
            ->get();

        return view('petugas.dashboard', compact('stats', 'urgentReports'));
    }

    public function indexReports(Request $request)
    {
        $query = Report::with(['reporter', 'wasteSpot']);

        if ($request->filled('status') && in_array($request->status, ['BARU', 'DIPROSES', 'SELESAI', 'DITOLAK'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('report_number', 'like', "%{$search}%");
        }

        $reports = $query->orderByDesc('submitted_at')->paginate(12)->withQueryString();

        return view('petugas.reports.index', compact('reports'));
    }

    public function showReport(Report $report)
    {
        $report->load(['reporter', 'wasteSpot', 'statusHistories.changer']);

        $allowedTransitions = $this->getAllowedTransitions($report->status);

        return view('petugas.reports.show', compact('report', 'allowedTransitions'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $allowedTransitions = $this->getAllowedTransitions($report->status);

        if (empty($allowedTransitions)) {
            return back()->withErrors([
                'status' => "Laporan berstatus {$report->status} sudah final dan tidak dapat diubah lagi.",
            ]);
        }

        $validated = $request->validate([
            'to_status' => ['required', 'in:'.implode(',', $allowedTransitions)],
            'note' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'to_status.required' => 'Status baru wajib dipilih.',
            'to_status.in' => 'Perubahan status yang dipilih tidak valid.',
            'note.required' => 'Catatan tindak lanjut wajib diisi sebagai jejak audit.',
            'note.min' => 'Catatan tindak lanjut minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($report, $validated) {
            $oldStatus = $report->status;

            $report->update([
                'status' => $validated['to_status'],
            ]);

            StatusHistory::create([
                'report_id' => $report->id,
                'changed_by' => Auth::id(),
                'from_status' => $oldStatus,
                'to_status' => $validated['to_status'],
                'note' => $validated['note'],
                'changed_at' => now(),
            ]);
        });

        return redirect()
            ->route('petugas.reports.show', $report->id)
            ->with('success', "Status laporan {$report->report_number} berhasil diperbarui menjadi {$validated['to_status']}.");
    }

    private function getAllowedTransitions(string $currentStatus): array
    {
        return match ($currentStatus) {
            'BARU' => ['DIPROSES', 'DITOLAK'],
            'DIPROSES' => ['SELESAI', 'DITOLAK'],
            default => [],
        };
    }
}