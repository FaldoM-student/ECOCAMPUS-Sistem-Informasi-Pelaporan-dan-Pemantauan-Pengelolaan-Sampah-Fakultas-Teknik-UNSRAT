<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EcoCampus FT UNSRAT')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="text-slate-800 min-h-screen flex flex-col relative selection:bg-emerald-600 selection:text-white">

    <!-- Latar Belakang Global Bernuansa EcoCampus (Tidak Polos Putih) -->
    <div class="fixed inset-0 -z-20 bg-gradient-to-br from-emerald-100/80 via-teal-50/70 to-emerald-100/65 pointer-events-none"></div>
    <div class="fixed inset-0 -z-10 pointer-events-none overflow-hidden">
        <!-- Pendar Cahaya Hijau Halus -->
        <div class="absolute -top-32 -left-32 w-[30rem] h-[30rem] rounded-full bg-emerald-300/25 blur-3xl"></div>
        <div class="absolute top-1/2 -right-32 w-[28rem] h-[28rem] rounded-full bg-teal-300/25 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/4 w-[32rem] h-[32rem] rounded-full bg-emerald-400/20 blur-3xl"></div>

        <!-- Pola Dedaunan & Kontur Eco-Campus -->
        <svg class="w-full h-full opacity-[0.065]" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="ecocampus-leaf-grid" width="72" height="72" patternUnits="userSpaceOnUse">
                    <path d="M36 8 C52 8, 64 20, 64 36 C48 36, 36 24, 36 8 Z" fill="none" stroke="#065f46" stroke-width="1.2"/>
                    <path d="M36 64 C20 64, 8 52, 8 36 C24 36, 36 48, 36 64 Z" fill="none" stroke="#065f46" stroke-width="1.2"/>
                    <circle cx="36" cy="36" r="2" fill="#065f46"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#ecocampus-leaf-grid)"/>
        </svg>
    </div>

    @auth
    <!-- Header / Navbar Modern Deep Forest -->
    <nav class="sticky top-0 z-40 bg-gradient-to-r from-emerald-950 via-emerald-900 to-teal-900 text-white shadow-lg shadow-emerald-950/20 border-b border-emerald-700/50 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 sm:h-[68px] items-center">
                <!-- Logo & Menu Utama -->
                <div class="flex items-center space-x-7">
                    <a href="/" class="flex items-center space-x-3 group">
                        <div class="relative flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-emerald-950 font-black text-base shadow-md shadow-emerald-500/25 group-hover:scale-105 transition">
                            EC
                            <span class="absolute -top-1 -right-1 w-3 h-3 rounded-full bg-emerald-200 border-2 border-emerald-950"></span>
                        </div>
                        <div class="leading-tight">
                            <div class="flex items-center space-x-1.5">
                                <span class="font-extrabold text-lg tracking-tight text-white">EcoCampus</span>
                                <span class="px-1.5 py-0.5 text-[10px] font-extrabold rounded bg-emerald-400/20 text-emerald-200 border border-emerald-400/30">FT</span>
                            </div>
                            <div class="text-[10px] text-emerald-300/85 font-medium tracking-wider uppercase">Green Campus UNSRAT</div>
                        </div>
                    </a>

                    <!-- Menu Layar Desktop / Tablet Landscape -->
                    <div class="hidden md:flex items-center space-x-1.5 text-sm font-medium bg-white/5 p-1 rounded-xl border border-white/10">
                        @if(auth()->user()->role === 'MAHASISWA')
                            <a href="{{ route('mahasiswa.dashboard') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Dashboard</a>
                            <a href="{{ route('mahasiswa.reports.create') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('mahasiswa.reports.create') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Buat Laporan</a>
                            <a href="{{ route('mahasiswa.reports.index') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('mahasiswa.reports.index', 'mahasiswa.reports.show') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Riwayat Laporan</a>
                            <a href="{{ route('mahasiswa.education') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('mahasiswa.education') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Edukasi Sampah</a>
                        @elseif(auth()->user()->role === 'PETUGAS')
                            <a href="{{ route('petugas.dashboard') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('petugas.dashboard') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Dashboard</a>
                            <a href="{{ route('petugas.reports.index') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('petugas.reports.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Daftar Laporan</a>
                        @elseif(auth()->user()->role === 'ADMIN')
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Dashboard</a>
                            <a href="{{ route('admin.waste-spots.index') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('admin.waste-spots.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Titik Sampah</a>
                            <a href="{{ route('admin.educations.index') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('admin.educations.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Edukasi</a>
                            <a href="{{ route('admin.users.index') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Pengguna</a>
                            <a href="{{ route('admin.logs.index') }}" class="px-3.5 py-1.5 rounded-lg transition {{ request()->routeIs('admin.logs.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }}">Log Audit</a>
                        @endif
                    </div>
                </div>

                <!-- Profil Pengguna & Tombol Keluar -->
                <div class="flex items-center space-x-3 text-sm">
                    <div class="hidden sm:flex items-center space-x-2.5 bg-white/10 border border-white/15 rounded-xl px-3 py-1.5">
                        <div class="w-7 h-7 rounded-lg bg-emerald-400 text-emerald-950 font-extrabold text-xs flex items-center justify-center uppercase">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="text-left leading-tight">
                            <div class="font-semibold text-xs text-white max-w-[170px] truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] font-bold tracking-wider text-emerald-300">{{ auth()->user()->role }}</div>
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center space-x-1.5 bg-rose-500/20 hover:bg-rose-600 text-rose-100 hover:text-white border border-rose-400/30 px-3 py-2 rounded-xl text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Menu Navigasi Khusus HP Portrait -->
        <div class="md:hidden bg-emerald-950/90 border-t border-white/10 px-3 py-2 overflow-x-auto">
            <div class="flex items-center space-x-1.5 text-xs font-medium whitespace-nowrap">
                @if(auth()->user()->role === 'MAHASISWA')
                    <a href="{{ route('mahasiswa.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Dashboard</a>
                    <a href="{{ route('mahasiswa.reports.create') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('mahasiswa.reports.create') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Buat Laporan</a>
                    <a href="{{ route('mahasiswa.reports.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('mahasiswa.reports.index', 'mahasiswa.reports.show') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Riwayat Laporan</a>
                    <a href="{{ route('mahasiswa.education') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('mahasiswa.education') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Edukasi Sampah</a>
                @elseif(auth()->user()->role === 'PETUGAS')
                    <a href="{{ route('petugas.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('petugas.dashboard') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Dashboard</a>
                    <a href="{{ route('petugas.reports.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('petugas.reports.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Daftar Laporan</a>
                @elseif(auth()->user()->role === 'ADMIN')
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Dashboard</a>
                    <a href="{{ route('admin.waste-spots.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.waste-spots.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Titik Sampah</a>
                    <a href="{{ route('admin.educations.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.educations.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Edukasi</a>
                    <a href="{{ route('admin.users.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Pengguna</a>
                    <a href="{{ route('admin.logs.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.logs.*') ? 'bg-white text-emerald-950 font-bold shadow-sm' : 'text-emerald-100 hover:bg-white/10' }}">Log Audit</a>
                @endif
            </div>
        </div>
    </nav>
    @endauth

    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-8">
        @if(session('success'))
            <div class="mb-6 bg-emerald-50/95 backdrop-blur-sm border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-sm shadow-sm flex items-center space-x-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('status'))
            <div class="mb-6 bg-blue-50/95 backdrop-blur-sm border border-blue-300 text-blue-900 px-4 py-3 rounded-xl text-sm shadow-sm flex items-center space-x-2.5">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50/95 backdrop-blur-sm border border-red-300 text-red-900 px-4 py-3 rounded-xl text-sm shadow-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white/75 backdrop-blur-md border-t border-emerald-200/70 py-4 text-center text-xs text-slate-600">
        <span class="font-semibold text-emerald-800">EcoCampus FT</span> — Sistem Pelaporan & Pemantauan Kebersihan Lingkungan Fakultas Teknik UNSRAT
    </footer>

</body>
</html>