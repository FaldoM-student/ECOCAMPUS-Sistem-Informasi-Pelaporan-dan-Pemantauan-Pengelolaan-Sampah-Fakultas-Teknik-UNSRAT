@extends('layouts.app')

@section('title', 'Jejak Audit Sistem — EcoCampus')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Dashboard Admin</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-1">Log Aktivitas & Jejak Audit Sistem</h1>
    <p class="text-sm text-slate-500">Rekaman seluruh perubahan data master, akun pengguna, dan konfigurasi oleh administrator.</p>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-6 py-3">Waktu</th>
                    <th class="px-6 py-3">Aktor</th>
                    <th class="px-6 py-3">Entitas</th>
                    <th class="px-6 py-3">Aksi</th>
                    <th class="px-6 py-3">Keterangan Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                            {{ $log->created_at ? $log->created_at->format('d M Y, H:i:s') : '-' }}
                        </td>
                        <td class="px-6 py-3.5 font-medium text-slate-800">
                            {{ $log->actor->name ?? 'Sistem' }}
                        </td>
                        <td class="px-6 py-3.5 font-mono text-xs text-slate-600">
                            {{ $log->entity }} #{{ $log->entity_id }}
                        </td>
                        <td class="px-6 py-3.5">
                            @php
                                $actionBadge = match($log->action) {
                                    'CREATE' => 'bg-emerald-100 text-emerald-800',
                                    'UPDATE' => 'bg-blue-100 text-blue-800',
                                    'DELETE', 'DEACTIVATE' => 'bg-red-100 text-red-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $actionBadge }}">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-xs text-slate-700">{{ $log->detail }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-slate-400">Belum ada rekaman aktivitas sistem.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection