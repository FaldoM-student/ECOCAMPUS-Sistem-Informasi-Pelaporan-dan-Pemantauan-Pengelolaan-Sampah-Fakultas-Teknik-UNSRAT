@extends('layouts.app')

@section('title', 'Daftar Laporan Masuk — EcoCampus')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Daftar Laporan Kebersihan</h1>
    <p class="text-sm text-slate-500">Kelola dan perbarui status seluruh laporan kebersihan di lingkungan Fakultas Teknik.</p>
</div>

<!-- Filter Status & Pencarian Nomor Laporan -->
<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
        <span class="text-slate-500 mr-1">Status:</span>
        <a href="{{ route('petugas.reports.index', request()->only('search')) }}" class="px-3 py-1.5 rounded-lg {{ !request('status') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
        @foreach(['BARU', 'DIPROSES', 'SELESAI', 'DITOLAK'] as $st)
            <a href="{{ route('petugas.reports.index', array_merge(request()->only('search'), ['status' => $st])) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === $st ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">{{ $st }}</a>
        @endforeach
    </div>

    <form action="{{ route('petugas.reports.index') }}" method="GET" class="flex items-center gap-2">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari No. Laporan (EC-...)"
            class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500"
        >
        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold">
            Cari
        </button>
    </form>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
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
                @forelse($reports as $report)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 font-mono text-xs font-semibold text-slate-800">{{ $report->report_number }}</td>
                        <td class="px-6 py-3.5 text-xs text-slate-500">{{ $report->submitted_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-3.5 text-xs font-medium text-slate-700">{{ $report->reporter->name }}</td>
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
                            <a href="{{ route('petugas.reports.show', $report->id) }}" class="text-emerald-700 hover:underline font-semibold text-xs">
                                Detail & Proses &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-400">Tidak ada data laporan ditemukan.</td>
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