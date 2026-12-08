@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa — EcoCampus')

@section('content')
<!-- Latar Belakang Ambient Bernuansa Eco-Green Lembut -->
<div class="fixed inset-0 -z-10 bg-gradient-to-br from-emerald-50/90 via-slate-50 to-teal-50/80 pointer-events-none"></div>

<!-- Hero Banner Sambutan -->
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-700 text-white p-6 sm:p-8 mb-7 shadow-xl shadow-emerald-950/15">
    <!-- Dekorasi Latar Belakang Halus -->
    <div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
    <div class="absolute right-24 -bottom-16 w-48 h-48 rounded-full bg-emerald-400/20 blur-2xl pointer-events-none"></div>
    <svg class="absolute right-4 bottom-0 h-full w-64 text-white/[0.07] pointer-events-none" viewBox="0 0 200 200" fill="currentColor">
        <path d="M100 10 C150 10, 190 50, 190 100 C140 100, 100 60, 100 10 Z"/>
        <path d="M100 190 C50 190, 10 150, 10 100 C60 100, 100 140, 100 190 Z"/>
    </svg>

    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
        <div>
            <div class="inline-flex items-center space-x-2 bg-white/15 backdrop-blur-sm border border-white/25 px-3 py-1 rounded-full text-xs font-medium text-emerald-100 mb-3">
                <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                <span>Portal Pelaporan Kebersihan Kampus</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->name }}!</h1>
            <p class="text-sm text-emerald-100/90 mt-1.5 max-w-2xl leading-relaxed">
                Terima kasih telah berkontribusi menjaga kebersihan lingkungan Fakultas Teknik UNSRAT. Pantau progres penanganan laporan Anda secara real-time di bawah ini.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('mahasiswa.reports.create') }}" class="inline-flex items-center justify-center bg-white text-emerald-900 hover:bg-emerald-50 font-bold px-5 py-3 rounded-xl text-sm shadow-lg shadow-black/10 transition transform hover:-translate-y-0.5">
                <svg class="w-4 h-4 mr-2 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Buat Laporan Baru
            </a>
            <a href="{{ route('mahasiswa.education') }}" class="inline-flex items-center justify-center bg-emerald-950/45 hover:bg-emerald-950/70 border border-white/25 text-white font-semibold px-4 py-3 rounded-xl text-sm transition">
                <svg class="w-4 h-4 mr-1.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                Panduan Pilah Sampah
            </a>
        </div>
    </div>
</div>

@php
    $total = max((int) $stats['total'], 1);
    $pctBaru = round(($stats['baru'] / $total) * 100);
    $pctDiproses = round(($stats['diproses'] / $total) * 100);
    $pctSelesai = round(($stats['selesai'] / $total) * 100);
@endphp

<!-- Kartu Statistik Berwarna (Rich Tinted Cards) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <!-- Total Laporan -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 text-white p-5 shadow-md hover:shadow-lg transition">
        <svg class="absolute -right-3 -bottom-3 w-20 h-20 text-white/10 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-slate-300">Total Laporan</span>
            <span class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold mt-3">{{ $stats['total'] }}</div>
        <div class="mt-3 pt-2.5 border-t border-white/10 flex items-center justify-between text-xs text-slate-300">
            <span>Kontribusi aktif</span>
            <span class="font-semibold text-emerald-300">100% Tercatat</span>
        </div>
    </div>

    <!-- Menunggu (Baru) -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100/70 border border-amber-200/80 p-5 shadow-sm hover:shadow-md transition">
        <svg class="absolute -right-3 -bottom-3 w-20 h-20 text-amber-500/10 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-800">Menunggu (Baru)</span>
            <span class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center shadow-sm shadow-amber-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-amber-700 mt-3">{{ $stats['baru'] }}</div>
        <div class="mt-3">
            <div class="w-full bg-amber-200/70 rounded-full h-1.5 overflow-hidden">
                <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $stats['total'] > 0 ? $pctBaru : 0 }}%"></div>
            </div>
            <div class="text-[11px] text-amber-800/80 mt-1.5 font-medium">Antrean verifikasi petugas</div>
        </div>
    </div>

    <!-- Sedang Diproses -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100/70 border border-blue-200/80 p-5 shadow-sm hover:shadow-md transition">
        <svg class="absolute -right-3 -bottom-3 w-20 h-20 text-blue-500/10 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-blue-800">Sedang Diproses</span>
            <span class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center shadow-sm shadow-blue-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-blue-700 mt-3">{{ $stats['diproses'] }}</div>
        <div class="mt-3">
            <div class="w-full bg-blue-200/70 rounded-full h-1.5 overflow-hidden">
                <div class="bg-blue-600 h-1.5 rounded-full" style="width: {{ $stats['total'] > 0 ? $pctDiproses : 0 }}%"></div>
            </div>
            <div class="text-[11px] text-blue-800/80 mt-1.5 font-medium">Sedang ditangani di lapangan</div>
        </div>
    </div>

    <!-- Selesai Ditangani -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-100/80 border border-emerald-200/90 p-5 shadow-sm hover:shadow-md transition">
        <svg class="absolute -right-3 -bottom-3 w-20 h-20 text-emerald-600/10 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="flex items-center justify-between">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Selesai Ditangani</span>
            <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-sm shadow-emerald-600/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <div class="text-3xl font-extrabold text-emerald-700 mt-3">{{ $stats['selesai'] }}</div>
        <div class="mt-3">
            <div class="w-full bg-emerald-200/80 rounded-full h-1.5 overflow-hidden">
                <div class="bg-emerald-600 h-1.5 rounded-full" style="width: {{ $stats['total'] > 0 ? $pctSelesai : 0 }}%"></div>
            </div>
            <div class="text-[11px] text-emerald-800/80 mt-1.5 font-medium">Area bersih & tuntas ({{ $stats['total'] > 0 ? $pctSelesai : 0 }}%)</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Laporan Terbaru -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-emerald-200/70 shadow-md shadow-emerald-950/5 overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gradient-to-r from-emerald-50 via-teal-50/70 to-white border-b border-emerald-100 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-sm shadow-emerald-600/25">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900 text-base">Laporan Terbaru Anda</h2>
                    <p class="text-xs text-slate-500">Daftar pengaduan kebersihan yang baru saja Anda kirim</p>
                </div>
            </div>
            <a href="{{ route('mahasiswa.reports.index') }}" class="inline-flex items-center text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 px-3.5 py-2 rounded-xl shadow-sm transition">
                Lihat Semua &rarr;
            </a>
        </div>

        <!-- Tampilan Tabel (Desktop & Tablet) -->
        <div class="hidden sm:block overflow-x-auto flex-grow">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50/90 text-slate-500 text-[11px] font-bold tracking-wider uppercase border-b border-slate-200/80">
                    <tr>
                        <th class="px-6 py-3.5">No. Laporan</th>
                        <th class="px-6 py-3.5">Titik Sampah</th>
                        <th class="px-6 py-3.5">Jenis</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentReports as $report)
                        @php
                            $badge = match($report->status) {
                                'BARU' => 'bg-amber-100 text-amber-800 border-amber-300',
                                'DIPROSES' => 'bg-blue-100 text-blue-800 border-blue-300',
                                'SELESAI' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                'DITOLAK' => 'bg-rose-100 text-rose-800 border-rose-300',
                                default => 'bg-slate-100 text-slate-800 border-slate-300',
                            };
                            $dotColor = match($report->status) {
                                'BARU' => 'bg-amber-500',
                                'DIPROSES' => 'bg-blue-500',
                                'SELESAI' => 'bg-emerald-500',
                                'DITOLAK' => 'bg-rose-500',
                                default => 'bg-slate-500',
                            };
                            $typeBadge = match($report->waste_type) {
                                'ORGANIK' => 'bg-green-100/80 text-green-800 border-green-300',
                                'ANORGANIK' => 'bg-sky-100/80 text-sky-800 border-sky-300',
                                'B3' => 'bg-red-100/80 text-red-800 border-red-300',
                                default => 'bg-amber-50 text-amber-800 border-amber-200',
                            };
                        @endphp
                        <tr class="hover:bg-emerald-50/40 transition group">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <span class="w-2 h-2 rounded-full {{ $dotColor }} shrink-0"></span>
                                    <span class="font-mono text-xs font-bold text-slate-800">{{ $report->report_number }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800 group-hover:text-emerald-800 transition">{{ $report->wasteSpot->name }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $report->created_at?->diffForHumans() ?? 'Baru saja' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $typeBadge }}">
                                    {{ $report->waste_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $badge }}">
                                    {{ $report->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('mahasiswa.reports.show', $report->id) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-100/70 hover:bg-emerald-600 hover:text-white transition">
                                    Detail &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div class="text-slate-600 font-semibold text-sm">Belum ada laporan yang dikirim</div>
                                <a href="{{ route('mahasiswa.reports.create') }}" class="inline-block mt-2 text-xs font-bold text-emerald-700 hover:underline">+ Buat laporan pertama Anda sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tampilan Kartu Ringkas (Khusus Layar HP Portrait) -->
        <div class="sm:hidden divide-y divide-slate-100">
            @forelse($recentReports as $report)
                @php
                    $badge = match($report->status) {
                        'BARU' => 'bg-amber-100 text-amber-800',
                        'DIPROSES' => 'bg-blue-100 text-blue-800',
                        'SELESAI' => 'bg-emerald-100 text-emerald-800',
                        'DITOLAK' => 'bg-rose-100 text-rose-800',
                        default => 'bg-slate-100 text-slate-800',
                    };
                @endphp
                <div class="p-4 space-y-2.5 hover:bg-emerald-50/30">
                    <div class="flex items-center justify-between">
                        <span class="font-mono text-xs font-bold text-slate-700">{{ $report->report_number }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badge }}">{{ $report->status }}</span>
                    </div>
                    <div class="font-bold text-sm text-slate-800">{{ $report->wasteSpot->name }}</div>
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-xs text-slate-500">Jenis: <strong class="text-slate-700">{{ $report->waste_type }}</strong></span>
                        <a href="{{ route('mahasiswa.reports.show', $report->id) }}" class="text-xs font-bold text-white bg-emerald-600 px-3 py-1.5 rounded-lg">
                            Detail &rarr;
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-400">Belum ada laporan yang dikirim.</div>
            @endforelse
        </div>
    </div>

    <!-- Daftar Titik Sampah Kampus -->
    <div class="bg-white rounded-2xl border border-teal-200/70 shadow-md shadow-teal-950/5 overflow-hidden flex flex-col">
        <div class="px-6 py-4 bg-gradient-to-r from-teal-700 to-emerald-700 text-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm flex items-center justify-center text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <h2 class="font-bold text-base leading-tight">Titik Sampah Kampus</h2>
                    <p class="text-xs text-emerald-100">{{ $wasteSpots->count() }} lokasi aktif terpantau</p>
                </div>
            </div>
        </div>

        <div class="p-4 space-y-3 bg-slate-50/50 flex-grow">
            @foreach($wasteSpots as $index => $spot)
                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 hover:border-emerald-400 shadow-sm hover:shadow transition group">
                    <div class="flex items-start space-x-3">
                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-mono text-[11px] font-extrabold shrink-0 mt-0.5">
                            #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-sm text-slate-800 group-hover:text-emerald-700 transition leading-snug">{{ $spot->name }}</div>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $spot->description ?? 'Tidak ada keterangan lokasi.' }}</p>
                            @if($spot->latitude && $spot->longitude)
                                <div class="mt-2.5 flex items-center justify-between gap-2 bg-emerald-50/70 border border-emerald-200/70 rounded-lg px-2.5 py-1.5">
                                    <span class="text-[11px] font-mono text-emerald-900 truncate">
                                        {{ $spot->latitude }}, {{ $spot->longitude }}
                                    </span>
                                    <a href="https://www.google.com/maps?q={{ $spot->latitude }},{{ $spot->longitude }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold shrink-0 transition">
                                        Peta &nearr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection