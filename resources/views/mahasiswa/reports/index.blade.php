@extends('layouts.app')

@section('title', 'Riwayat Laporan Saya — EcoCampus')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Riwayat Laporan Saya</h1>
        <p class="text-sm text-slate-500">Daftar seluruh laporan kebersihan yang pernah Anda kirimkan.</p>
    </div>
    <a href="{{ route('mahasiswa.reports.create') }}" class="inline-flex items-center justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-lg text-sm shadow-sm transition">
        + Buat Laporan Baru
    </a>
</div>

<!-- Filter Status -->
<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold">
    <span class="text-slate-500 mr-2">Filter Status:</span>
    <a href="{{ route('mahasiswa.reports.index') }}" class="px-3 py-1.5 rounded-lg {{ !request('status') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
    @foreach(['BARU', 'DIPROSES', 'SELESAI', 'DITOLAK'] as $st)
        <a href="{{ route('mahasiswa.reports.index', ['status' => $st]) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === $st ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $st }}</a>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">No. Laporan</th>
                    <th class="px-6 py-3">Waktu Kirim</th>
                    <th class="px-6 py-3">Titik Sampah</th>
                    <th class="px-6 py-3">Jenis</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($reports as $report)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-800">{{ $report->report_number }}</td>
                        <td class="px-6 py-3.5 text-xs text-slate-500">{{ $report->submitted_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-3.5 font-medium text-slate-800">{{ $report->wasteSpot->name }}</td>
                        <td class="px-6 py-3.5 text-xs">{{ $report->waste_type }}</td>
                        <td class="px-6 py-3.5">
                            @php
                                $badge = match($report->status) {
                                    'BARU' => 'bg-amber-100 text-amber-800',
                                    'DIPROSES' => 'bg-blue-100 text-blue-800',
                                    'SELESAI' => 'bg-emerald-100 text-emerald-800',
                                    'DITOLAK' => 'bg-red-100 text-red-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">{{ $report->status }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="{{ route('mahasiswa.reports.show', $report->id) }}" class="text-emerald-700 hover:underline font-semibold text-xs">Lihat Detail &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-400">Tidak ada data laporan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reports->hasPages())
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection