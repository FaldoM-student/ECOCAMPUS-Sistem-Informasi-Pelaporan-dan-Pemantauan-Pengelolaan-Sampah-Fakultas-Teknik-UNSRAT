@extends('layouts.app')

@section('title', 'Edukasi Pemilahan Sampah — EcoCampus')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Edukasi Pemilahan Sampah</h1>
    <p class="text-sm text-slate-500">Panduan memilah sampah Organik dan Anorganik di lingkungan Fakultas Teknik UNSRAT.</p>
</div>

<!-- Filter Kategori -->
<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm mb-6 flex flex-wrap items-center gap-2 text-xs font-semibold">
    <span class="text-slate-500 mr-2">Kategori:</span>
    <a href="{{ route('mahasiswa.education') }}" class="px-3 py-1.5 rounded-lg {{ !request('waste_type') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">Semua</a>
    <a href="{{ route('mahasiswa.education', ['waste_type' => 'ORGANIK']) }}" class="px-3 py-1.5 rounded-lg {{ request('waste_type') === 'ORGANIK' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">ORGANIK</a>
    <a href="{{ route('mahasiswa.education', ['waste_type' => 'ANORGANIK']) }}" class="px-3 py-1.5 rounded-lg {{ request('waste_type') === 'ANORGANIK' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">ANORGANIK</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($contents as $item)
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 flex flex-col justify-between">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold mb-3 {{ $item->waste_type === 'ORGANIK' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $item->waste_type }}
                </span>
                <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $item->title }}</h2>
                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $item->body }}</p>
            </div>
        </div>
    @empty
        <div class="col-span-2 bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-400 text-sm">
            Belum ada konten edukasi pada kategori ini.
        </div>
    @endforelse
</div>
@endsection