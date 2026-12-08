@extends('layouts.app')

@section('title', 'Manajemen Pengguna — EcoCampus')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Dashboard Admin</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-1">Manajemen Akun Pengguna</h1>
    <p class="text-sm text-slate-500">Kelola akun Mahasiswa, Petugas Kebersihan, dan Administrator sistem EcoCampus.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Akun Baru -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 self-start">
        <h2 class="font-bold text-slate-800 mb-4">Tambah Pengguna Baru</h2>
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-1">Username / NIM / NIP <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    placeholder="Contoh: 210211060099 atau petugas_02"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
            </div>

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Budi Santoso"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
            </div>

            <div>
                <label for="role" class="block text-xs font-semibold text-slate-700 mb-1">Peran (Role) <span class="text-red-500">*</span></label>
                <select id="role" name="role" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="MAHASISWA" {{ old('role') === 'MAHASISWA' ? 'selected' : '' }}>MAHASISWA</option>
                    <option value="PETUGAS" {{ old('role') === 'PETUGAS' ? 'selected' : '' }}>PETUGAS</option>
                    <option value="ADMIN" {{ old('role') === 'ADMIN' ? 'selected' : '' }}>ADMIN</option>
                </select>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Awal <span class="text-red-500">*</span></label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="6"
                    placeholder="Minimal 6 karakter"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                + Buat Akun Pengguna
            </button>
        </form>
    </div>

    <!-- Daftar Pengguna -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">Daftar Akun Terdaftar ({{ $users->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-mono text-xs font-bold text-slate-800">{{ $user->username }}</td>
                            <td class="px-6 py-3.5 text-slate-700 font-medium">{{ $user->name }}</td>
                            <td class="px-6 py-3.5">
                                @php
                                    $roleBadge = match($user->role) {
                                        'ADMIN' => 'bg-purple-100 text-purple-800',
                                        'PETUGAS' => 'bg-blue-100 text-blue-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $roleBadge }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                @if($user->status === 'ACTIVE')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">ACTIVE</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">INACTIVE</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="username" value="{{ $user->username }}">
                                    <input type="hidden" name="name" value="{{ $user->name }}">
                                    <input type="hidden" name="role" value="{{ $user->role }}">
                                    <input type="hidden" name="status" value="{{ $user->status === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE' }}">
                                    <button type="submit" class="text-xs font-semibold px-3 py-1 rounded border {{ $user->status === 'ACTIVE' ? 'border-amber-300 text-amber-700 hover:bg-amber-50' : 'border-emerald-300 text-emerald-700 hover:bg-emerald-50' }}">
                                        {{ $user->status === 'ACTIVE' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection