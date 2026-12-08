@extends('layouts.app')

@section('title', 'Kelola Konten Edukasi — EcoCampus')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.dashboard') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Dashboard Admin</a>
    <h1 class="text-2xl font-bold text-slate-900 mt-1">Manajemen Konten Edukasi Sampah</h1>
    <p class="text-sm text-slate-500">Publikasikan panduan pemilahan sampah Organik dan Anorganik untuk mahasiswa.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Materi Edukasi -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 self-start">
        <h2 class="font-bold text-slate-800 mb-4">Tambah Materi Edukasi</h2>
        <form action="{{ route('admin.educations.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="waste_type" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Sampah <span class="text-red-500">*</span></label>
                <select id="waste_type" name="waste_type" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="ORGANIK">ORGANIK</option>
                    <option value="ANORGANIK">ANORGANIK</option>
                </select>
            </div>

            <div>
                <label for="title" class="block text-xs font-semibold text-slate-700 mb-1">Judul Materi <span class="text-red-500">*</span></label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    required
                    placeholder="Contoh: Cara Memilah Botol Plastik Bekas"
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                >
            </div>

            <div>
                <label for="body" class="block text-xs font-semibold text-slate-700 mb-1">Isi Panduan <span class="text-red-500">*</span></label>
                <textarea
                    id="body"
                    name="body"
                    rows="5"
                    required
                    placeholder="Tuliskan langkah-langkah pemilahan sampah secara singkat dan jelas..."
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                ></textarea>
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition">
                + Publikasikan Materi
            </button>
        </form>
    </div>

    <!-- Daftar Materi Edukasi -->
    <div class="lg:col-span-2 space-y-4">
        @forelse($educations ?? $contents ?? [] as $item)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold mb-2 {{ $item->waste_type === 'ORGANIK' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $item->waste_type }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900">{{ $item->title }}</h3>
                        <p class="text-sm text-slate-600 mt-2 leading-relaxed whitespace-pre-line">{{ $item->body }}</p>
                    </div>
                    <form action="{{ route('admin.educations.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus materi edukasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800 px-2.5 py-1 rounded hover:bg-red-50">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-sm text-slate-400">
                Belum ada materi edukasi yang dipublikasikan.
            </div>
        @endforelse
    </div>
</div>
@endsection