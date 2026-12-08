@extends('layouts.app')

@section('title', 'Dashboard Petugas Kebersihan — EcoCampus')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Petugas Kebersihan</h1>
        <p class="text-sm text-slate-500">Halo, {{ auth()->user()->name }}. Pantau dan tindak lanjuti laporan kebersihan kampus.</p>
    </div>
    <a href="{{ route('petugas.reports.index') }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-lg text-sm shadow-sm transition">
        Lihat Semua Laporan &rarr;
    </a>
</div>

<!-- Kartu Statistik -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-amber-600 uppercase">Laporan Baru</div>
        <div class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['baru'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-blue-600 uppercase">Sedang Diproses</div>
        <div class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['diproses'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-emerald-600 uppercase">Selesai</div>
        <div class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['selesai'] }}</div>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <div class="text-xs font-medium text-red-600 uppercase">Ditolak</div>
        <div class="text-3xl font-bold text-red-600 mt-1">{{ $stats['ditolak'] }}</div>
    </div>
</div>

<!-- Antrean Laporan Perlu Tindak Lanjut -->
<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
        <div>
            <h2 class="font-semibold text-slate-800">Antrean Laporan Perlu Tindak Lanjut</h2>
            <p class="text-xs text-slate-400">Diurutkan berdasarkan laporan BARU terlama terlebih dahulu.</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">No. Laporan</th>
                    <th class="px-6 py-3">Waktu Masuk</th>
                    <th class="px-6 py-3">Pelapor</th>
                    <th class="px-6 py-3">Titik Sampah</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($urgentReports as $report)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-800">{{ $report->report_number }}</td>
                        <td class="px-6 py-3.5 text-xs text-slate-500">{{ $report->submitted_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-3.5 text-xs font-medium text-slate-700">{{ $report->reporter->name }}</td>
                        <td class="px-6 py-3.5 font-medium text-slate-800">{{ $report->wasteSpot->name }}</td>
                        <td class="px-6 py-3.5 text-xs">{{ $report->waste_type }}</td>
                        <td class="px-6 py-3.5">
                            @php
                                $badge = $report->status === 'BARU'
                                    ? 'bg-amber-100 text-amber-800'
                                    : 'bg-blue-100 text-blue-800';
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ $report->status }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="{{ route('petugas.reports.show', $report->id) }}" class="inline-block bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold px-3 py-1 rounded text-xs transition">
                                Tindak Lanjuti
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-400">Tidak ada laporan aktif yang menunggu penanganan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection