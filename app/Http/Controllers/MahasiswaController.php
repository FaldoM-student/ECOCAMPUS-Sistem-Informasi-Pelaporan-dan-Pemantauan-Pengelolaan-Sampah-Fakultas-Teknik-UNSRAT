<?php

namespace App\Http\Controllers;

use App\Models\EducationContent;
use App\Models\Report;
use App\Models\ReportSequence;
use App\Models\StatusHistory;
use App\Models\WasteSpot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $stats = [
            'total' => Report::where('reporter_id', $userId)->count(),
            'baru' => Report::where('reporter_id', $userId)->where('status', 'BARU')->count(),
            'diproses' => Report::where('reporter_id', $userId)->where('status', 'DIPROSES')->count(),
            'selesai' => Report::where('reporter_id', $userId)->where('status', 'SELESAI')->count(),
        ];

        $recentReports = Report::with('wasteSpot')
            ->where('reporter_id', $userId)
            ->orderByDesc('submitted_at')
            ->limit(5)
            ->get();

        $wasteSpots = WasteSpot::orderBy('name')->get();

        return view('mahasiswa.dashboard', compact('stats', 'recentReports', 'wasteSpots'));
    }

    public function createReport()
    {
        $wasteSpots = WasteSpot::orderBy('name')->get();

        return view('mahasiswa.reports.create', compact('wasteSpots'));
    }

    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'waste_spot_id' => ['required', 'exists:waste_spots,id'],
            'waste_type' => ['required', 'in:ORGANIK,ANORGANIK,CAMPURAN'],
            'incident_time' => ['required', 'date', 'before_or_equal:now'],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'waste_spot_id.required' => 'Lokasi titik sampah wajib dipilih.',
            'waste_type.required' => 'Jenis sampah wajib dipilih.',
            'incident_time.required' => 'Waktu kejadian wajib diisi.',
            'incident_time.before_or_equal' => 'Waktu kejadian tidak boleh melebihi waktu saat ini.',
            'description.required' => 'Deskripsi kondisi sampah wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'photo.required' => 'Foto bukti laporan wajib diunggah.',
            'photo.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $photoPath = $request->file('photo')->store('reports', 'public');

        $report = DB::transaction(function () use ($validated, $photoPath) {
            $today = now()->format('Y-m-d');
            $datePrefix = now()->format('Ymd');

            // Kunci baris sequence harian untuk mencegah duplikasi nomor laporan
            $sequence = ReportSequence::where('seq_date', $today)->lockForUpdate()->first();

            if (! $sequence) {
                $sequence = ReportSequence::create([
                    'seq_date' => $today,
                    'last_number' => 1,
                ]);
            } else {
                $sequence->increment('last_number');
            }

            $reportNumber = sprintf('EC-%s-%04d', $datePrefix, $sequence->last_number);

            $newReport = Report::create([
                'report_number' => $reportNumber,
                'reporter_id' => Auth::id(),
                'waste_spot_id' => $validated['waste_spot_id'],
                'waste_type' => $validated['waste_type'],
                'photo_path' => $photoPath,
                'description' => $validated['description'],
                'incident_time' => $validated['incident_time'],
                'submitted_at' => now(),
                'status' => 'BARU',
            ]);

            StatusHistory::create([
                'report_id' => $newReport->id,
                'changed_by' => Auth::id(),
                'from_status' => null,
                'to_status' => 'BARU',
                'note' => 'Laporan dikirim oleh mahasiswa.',
                'changed_at' => now(),
            ]);

            return $newReport;
        });

        return redirect()
            ->route('mahasiswa.reports.show', $report->id)
            ->with('success', "Laporan {$report->report_number} berhasil dikirim dan menunggu tindak lanjut petugas.");
    }

    public function indexReports(Request $request)
    {
        $query = Report::with('wasteSpot')
            ->where('reporter_id', Auth::id());

        if ($request->filled('status') && in_array($request->status, ['BARU', 'DIPROSES', 'SELESAI', 'DITOLAK'], true)) {
            $query->where('status', $request->status);
        }

        $reports = $query->orderByDesc('submitted_at')->paginate(10)->withQueryString();

        return view('mahasiswa.reports.index', compact('reports'));
    }

    public function showReport(Report $report)
    {
        if ($report->reporter_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat laporan milik pengguna lain.');
        }

        $report->load(['wasteSpot', 'statusHistories.changer']);

        return view('mahasiswa.reports.show', compact('report'));
    }

    public function education(Request $request)
    {
        $query = EducationContent::query();

        if ($request->filled('waste_type') && in_array($request->waste_type, ['ORGANIK', 'ANORGANIK'], true)) {
            $query->where('waste_type', $request->waste_type);
        }

        $contents = $query->orderBy('waste_type')->orderBy('title')->get();

        return view('mahasiswa.education', compact('contents'));
    }
}