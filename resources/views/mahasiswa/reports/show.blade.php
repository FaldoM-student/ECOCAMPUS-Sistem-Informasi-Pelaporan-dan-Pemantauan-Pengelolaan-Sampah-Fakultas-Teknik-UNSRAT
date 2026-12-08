@extends('layouts.app')

@section('title', 'Detail Laporan ' . $report->report_number . ' — EcoCampus')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <a href="{{ route('mahasiswa.reports.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Riwayat Laporan</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1 font-mono">{{ $report->report_number }}</h1>
        </div>
        @php
            $badge = match($report->status) {
                'BARU' => 'bg-amber-100 text-amber-800 border-amber-300',
                'DIPROSES' => 'bg-blue-100 text-blue-800 border-blue-300',
                'SELESAI' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                'DITOLAK' => 'bg-red-100 text-red-800 border-red-300',
            };
        @endphp
        <span class="px-4 py-1.5 rounded-full text-xs font-bold border self-start {{ $badge }}">
            STATUS: {{ $report->status }}
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informasi Utama & Foto Bukti -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-slate-400 block">Lokasi Titik Sampah</span>
                            <span class="font-semibold text-slate-800">{{ $report->wasteSpot->name }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Jenis Sampah</span>
                            <span class="font-semibold text-slate-800">{{ $report->waste_type }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Waktu Kejadian</span>
                            <span class="text-slate-700">{{ $report->incident_time->format('d M Y, H:i') }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Waktu Laporan Dikirim</span>
                            <span class="text-slate-700">{{ $report->submitted_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-xs text-slate-400 block mb-1">Deskripsi Kondisi</span>
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $report->description }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <span class="text-xs text-slate-400 block mb-2">Foto Bukti Lapangan</span>
                        <img
                            src="{{ asset('storage/' . $report->photo_path) }}"
                            alt="Foto Bukti {{ $report->report_number }}"
                            class="w-full max-h-96 object-cover rounded-lg border border-slate-200"
                        >
                    </div>
                </div>
            </div>
        </div>

        <!-- Jejak Audit Riwayat Status -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 self-start">
            <h2 class="font-semibold text-slate-800 mb-4">Riwayat Status</h2>
            <ol class="relative border-l border-emerald-300 ml-2 space-y-6">
                @foreach($report->statusHistories as $history)
                    <li class="ml-5">
                        <span class="absolute -left-2 flex items-center justify-center w-4 h-4 bg-emerald-600 rounded-full ring-4 ring-white"></span>
                        <div class="text-xs font-bold text-slate-800">{{ $history->to_status }}</div>
                        <time class="block text-[11px] text-slate-400 mb-1">
                            {{ $history->changed_at->format('d M Y, H:i') }}
                        </time>
                        @if($history->note)
                            <p class="text-xs text-slate-600 bg-slate-50 p-2 rounded border border-slate-100">
                                "{{ $history->note }}"
                            </p>
                        @endif
                        <div class="text-[11px] text-slate-400 mt-1">
                            Oleh: {{ $history->changer->name ?? 'Sistem' }}
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
@endsection