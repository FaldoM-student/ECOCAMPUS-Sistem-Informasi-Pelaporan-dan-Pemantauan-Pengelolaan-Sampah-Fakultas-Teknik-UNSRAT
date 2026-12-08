@extends('layouts.app')

@section('title', 'Dashboard Admin Kampus — EcoCampus')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin Kampus</h1>
        <p class="text-sm text-slate-500">Ringkasan kinerja kebersihan, titik sampah, dan materi edukasi Fakultas Teknik UNSRAT.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.waste-spots.index') }}" class="inline-flex items-center bg-slate-800 hover:bg-slate-900 text-white font-semibold px-4 py-2 rounded-lg text-xs shadow-sm transition">
            Kelola Titik Sampah
        </a>
        <a href="{{ route('admin.educations.index') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg text-xs shadow-sm transition">
            Kelola Konten Edukasi
        </a>
    </div>
</div>

<!-- Kartu Statistik Utama -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-slate-500 uppercase">Total Laporan</div>
        <div class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['total_reports'] ?? 0 }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-amber-600 uppercase">Laporan Aktif</div>
        <div class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['open_reports'] ?? 0 }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-emerald-600 uppercase">Titik Sampah</div>
        <div class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['waste_spots'] ?? 0 }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-blue-600 uppercase">Materi Edukasi</div>
        <div class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['educations'] ?? 0 }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm col-span-2 lg:col-span-1">
        <div class="text-xs font-medium text-slate-500 uppercase">Pengguna Aktif</div>
        <div class="text-3xl font-bold text-slate-800 mt-1">{{ $stats['active_users'] ?? 0 }}</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Laporan Terbaru Masuk -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">Laporan Terbaru Masuk</h2>
            <p class="text-xs text-slate-400">Pantauan langsung laporan warga kampus terkini.</p>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($allReports ?? [] as $report)
                <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                    <div>
                        <div class="font-mono text-xs font-bold text-slate-800">{{ $report->report_number }}</div>
                        <div class="text-xs text-slate-600">{{ $report->wasteSpot->name }} &bull; {{ $report->waste_type }}</div>
                        <div class="text-[11px] text-slate-400">Oleh {{ $report->reporter->name }} ({{ $report->submitted_at->diffForHumans() }})</div>
                    </div>
                    @php
                        $badge = match($report->status) {
                            'BARU' => 'bg-amber-100 text-amber-800',
                            'DIPROSES' => 'bg-blue-100 text-blue-800',
                            'SELESAI' => 'bg-emerald-100 text-emerald-800',
                            'DITOLAK' => 'bg-red-100 text-red-800',
                        };
                    @endphp
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold shrink-0 {{ $badge }}">
                        {{ $report->status }}
                    </span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-400">Belum ada aktivitas laporan terbaru.</div>
            @endforelse
        </div>
    </div>

    <!-- Jejak Audit Sistem Terbaru -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-800">Log Aktivitas Admin Terbaru</h2>
                <p class="text-xs text-slate-400">Rekaman perubahan data master terakhir.</p>
            </div>
            <a href="{{ route('admin.logs.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentLogs ?? [] as $log)
                <div class="px-6 py-3.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-slate-800">{{ $log->actor->name ?? 'Sistem' }}</span>
                        <span class="text-[11px] text-slate-400">{{ $log->created_at ? $log->created_at->diffForHumans() : '' }}</span>
                    </div>
                    <p class="text-xs text-slate-600 mt-0.5">{{ $log->detail }}</p>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-sm text-slate-400">Belum ada log aktivitas sistem.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection