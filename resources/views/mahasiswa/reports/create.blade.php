@extends('layouts.app')

@section('title', 'Buat Laporan Kebersihan — EcoCampus')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('mahasiswa.dashboard') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Dashboard</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Buat Laporan Kebersihan</h1>
        <p class="text-sm text-slate-500">Laporkan kondisi sampah menumpuk atau tidak terpilah di lingkungan Fakultas Teknik.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <form action="{{ route('mahasiswa.reports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="waste_spot_id" class="block text-sm font-medium text-slate-700 mb-1">Lokasi Titik Sampah <span class="text-red-500">*</span></label>
                <select id="waste_spot_id" name="waste_spot_id" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Titik Sampah --</option>
                    @foreach($wasteSpots as $spot)
                        <option value="{{ $spot->id }}" {{ old('waste_spot_id') == $spot->id ? 'selected' : '' }}>
                            {{ $spot->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="waste_type" class="block text-sm font-medium text-slate-700 mb-1">Jenis Sampah <span class="text-red-500">*</span></label>
                    <select id="waste_type" name="waste_type" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="ORGANIK" {{ old('waste_type') === 'ORGANIK' ? 'selected' : '' }}>ORGANIK (Sisa Makanan, Daun)</option>
                        <option value="ANORGANIK" {{ old('waste_type') === 'ANORGANIK' ? 'selected' : '' }}>ANORGANIK (Plastik, Kertas, Kaleng)</option>
                        <option value="CAMPURAN" {{ old('waste_type') === 'CAMPURAN' ? 'selected' : '' }}>CAMPURAN (Belum Terpilah)</option>
                    </select>
                </div>

                <div>
                    <label for="incident_time" class="block text-sm font-medium text-slate-700 mb-1">Waktu Kejadian <span class="text-red-500">*</span></label>
                    <input
                        type="datetime-local"
                        id="incident_time"
                        name="incident_time"
                        value="{{ old('incident_time', now()->format('Y-m-d\TH:i')) }}"
                        max="{{ now()->format('Y-m-d\TH:i') }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                    >
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Kondisi <span class="text-red-500">*</span></label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    required
                    placeholder="Jelaskan kondisi sampah di lokasi (contoh: Tempat sampah penuh meluber hingga ke jalur pejalan kaki)..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="photo" class="block text-sm font-medium text-slate-700 mb-1">Foto Bukti Lapangan <span class="text-red-500">*</span></label>
                <input
                    type="file"
                    id="photo"
                    name="photo"
                    accept="image/jpeg,image/png,image/webp"
                    required
                    class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-slate-300 rounded-lg p-1.5"
                >
                <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, atau WEBP. Maksimal ukuran file 4 MB.</p>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <a href="{{ route('mahasiswa.dashboard') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                    Kirim Laporan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection