@extends('layouts.app')

@section('title', 'Kelola Titik Sampah — EcoCampus')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Dashboard Admin</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-1">Manajemen Titik Lokasi Sampah</h1>
    <p class="text-sm text-slate-500">Kelola daftar titik tempat sampah yang tersedia di pilihan pelaporan mahasiswa.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Titik Sampah -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 self-start">
        <h2 class="font-bold text-slate-800 mb-4">Tambah Titik Sampah Baru</h2>
        <form action="{{ route('admin.waste-spots.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Titik / Gedung <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    required
                    placeholder="Contoh: Depan Gedung Dekanat FT"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Detail Lokasi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Contoh: Sebelah tangga utama lantai 1 dekat taman"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                ></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="latitude" class="block text-xs font-semibold text-slate-700 mb-1">Latitude (Opsional)</label>
                    <input type="text" id="latitude" name="latitude" placeholder="1.458900" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                </div>
                <div>
                    <label for="longitude" class="block text-xs font-semibold text-slate-700 mb-1">Longitude (Opsional)</label>
                    <input type="text" id="longitude" name="longitude" placeholder="124.827100" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                + Simpan Titik Sampah
            </button>
        </form>
    </div>

    <!-- Daftar Titik Sampah -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-800">Daftar Titik Sampah Terdaftar ({{ $wasteSpots->count() }})</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3">Nama Titik</th>
                        <th class="px-6 py-3">Keterangan Lokasi</th>
                        <th class="px-6 py-3">Laporan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($wasteSpots as $spot)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 font-semibold text-slate-800">{{ $spot->name }}</td>
                            <td class="px-6 py-3.5 text-xs text-slate-500">{{ $spot->description ?? '-' }}</td>
                            <td class="px-6 py-3.5 text-xs font-semibold text-slate-700">{{ $spot->reports_count ?? 0 }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <form action="{{ route('admin.waste-spots.destroy', $spot->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus titik sampah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold px-2.5 py-1 rounded text-red-600 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada data titik sampah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection