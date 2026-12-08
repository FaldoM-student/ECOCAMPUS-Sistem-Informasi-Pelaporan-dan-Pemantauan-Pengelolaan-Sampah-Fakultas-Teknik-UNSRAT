<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\EducationContent;
use App\Models\Report;
use App\Models\User;
use App\Models\WasteSpot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_reports' => Report::count(),
            'open_reports' => Report::whereIn('status', ['BARU', 'DIPROSES'])->count(),
            'waste_spots' => WasteSpot::count(),
            'educations' => EducationContent::count(),
            'active_users' => User::where('status', 'ACTIVE')->count(),
        ];

        $recentLogs = ActivityLog::with('actor')
            ->orderByDesc('created_at')
            ->limit(8)
            ->get();

        $allReports = Report::with(['reporter', 'wasteSpot'])
            ->orderByDesc('submitted_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentLogs', 'allReports'));
    }

    // ==================== MANAJEMEN TITIK SAMPAH ====================

    public function indexWasteSpots()
    {
        $wasteSpots = WasteSpot::withCount('reports')->orderBy('name')->get();

        return view('admin.waste_spots.index', compact('wasteSpots'));
    }

    public function storeWasteSpot(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $spot = WasteSpot::create($validated);

        $this->logActivity('WASTE_SPOT', $spot->id, 'CREATE', "Menambahkan titik sampah: {$spot->name}");

        return back()->with('success', "Titik sampah '{$spot->name}' berhasil ditambahkan.");
    }

    public function updateWasteSpot(Request $request, WasteSpot $wasteSpot)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $wasteSpot->update($validated);

        $this->logActivity('WASTE_SPOT', $wasteSpot->id, 'UPDATE', "Memperbarui titik sampah: {$wasteSpot->name}");

        return back()->with('success', "Titik sampah '{$wasteSpot->name}' berhasil diperbarui.");
    }

    public function destroyWasteSpot(WasteSpot $wasteSpot)
    {
        if ($wasteSpot->reports()->exists()) {
            return back()->withErrors([
                'spot' => "Titik sampah '{$wasteSpot->name}' tidak dapat dihapus karena sudah memiliki riwayat laporan.",
            ]);
        }

        $name = $wasteSpot->name;
        $id = $wasteSpot->id;
        $wasteSpot->delete();

        $this->logActivity('WASTE_SPOT', $id, 'DELETE', "Menghapus titik sampah: {$name}");

        return back()->with('success', "Titik sampah '{$name}' berhasil dihapus.");
    }

    // ==================== MANAJEMEN KONTEN EDUKASI ====================

    public function indexEducations()
    {
        $educations = EducationContent::orderBy('waste_type')->orderByDesc('created_at')->get();

        return view('admin.educations.index', compact('educations'));
    }

    public function storeEducation(Request $request)
    {
        $validated = $request->validate([
            'waste_type' => ['required', 'in:ORGANIK,ANORGANIK'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'min:15'],
        ]);

        $edu = EducationContent::create($validated);

        $this->logActivity('EDUCATION_CONTENT', $edu->id, 'CREATE', "Menambahkan materi edukasi ({$edu->waste_type}): {$edu->title}");

        return back()->with('success', 'Konten edukasi berhasil ditambahkan.');
    }

    public function updateEducation(Request $request, EducationContent $education)
    {
        $validated = $request->validate([
            'waste_type' => ['required', 'in:ORGANIK,ANORGANIK'],
            'title' => ['required', 'string', 'max:160'],
            'body' => ['required', 'string', 'min:15'],
        ]);

        $education->update($validated);

        $this->logActivity('EDUCATION_CONTENT', $education->id, 'UPDATE', "Memperbarui materi edukasi: {$education->title}");

        return back()->with('success', 'Konten edukasi berhasil diperbarui.');
    }

    public function destroyEducation(EducationContent $education)
    {
        $title = $education->title;
        $id = $education->id;
        $education->delete();

        $this->logActivity('EDUCATION_CONTENT', $id, 'DELETE', "Menghapus materi edukasi: {$title}");

        return back()->with('success', "Konten edukasi '{$title}' berhasil dihapus.");
    }

    // ==================== MANAJEMEN PENGGUNA ====================

    public function indexUsers()
    {
        $users = User::orderBy('role')->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'name' => ['required', 'string', 'max:100'],
            'role' => ['required', 'in:ADMIN,PETUGAS,MAHASISWA'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'name' => $validated['name'],
            'role' => $validated['role'],
            'password_hash' => Hash::make($validated['password']),
            'status' => 'ACTIVE',
        ]);

        $this->logActivity('USER', $user->id, 'CREATE', "Membuat akun {$user->role}: {$user->username} ({$user->name})");

        return back()->with('success', "Akun '{$user->username}' berhasil dibuat.");
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'name' => ['required', 'string', 'max:100'],
            'role' => ['required', 'in:ADMIN,PETUGAS,MAHASISWA'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        if ($user->id === Auth::id() && $validated['status'] === 'INACTIVE') {
            return back()->withErrors([
                'user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.',
            ]);
        }

        $updateData = [
            'username' => $validated['username'],
            'name' => $validated['name'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $updateData['password_hash'] = Hash::make($validated['password']);
        }

        // Jika diaktifkan kembali, bersihkan sisa kunci login jika ada
        if ($validated['status'] === 'ACTIVE') {
            $updateData['failed_attempts'] = 0;
            $updateData['locked_until'] = null;
        }

        $user->update($updateData);

        $action = $validated['status'] === 'INACTIVE' ? 'DEACTIVATE' : 'UPDATE';
        $this->logActivity('USER', $user->id, $action, "Memperbarui akun {$user->username} (Role: {$user->role}, Status: {$user->status})");

        return back()->with('success', "Data akun '{$user->username}' berhasil diperbarui.");
    }

    // ==================== LOG AKTIVITAS SISTEM ====================

    public function activityLogs()
    {
        $logs = ActivityLog::with('actor')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.logs.index', compact('logs'));
    }

    private function logActivity(string $entity, int $entityId, string $action, string $detail): void
    {
        ActivityLog::create([
            'actor_id' => Auth::id(),
            'entity' => $entity,
            'entity_id' => $entityId,
            'action' => $action,
            'detail' => $detail,
            'created_at' => now(),
        ]);
    }
}