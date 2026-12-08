@extends('layouts.app')

@section('title', 'Login — EcoCampus FT UNSRAT')

@section('content')
<!-- Latar Belakang Full-Screen Bernuansa Forest & EcoCampus -->
<div class="fixed inset-0 -z-10 bg-gradient-to-br from-emerald-950 via-teal-950 to-slate-950 overflow-hidden">
    <!-- Pendar Cahaya Ambient Hijau -->
    <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
    <div class="absolute top-1/3 -right-24 w-[28rem] h-[28rem] rounded-full bg-teal-500/15 blur-3xl"></div>
    <div class="absolute -bottom-32 left-1/3 w-[32rem] h-[32rem] rounded-full bg-emerald-600/15 blur-3xl"></div>

    <!-- Pola Geometris Daun / Kontur Halus -->
    <svg class="absolute inset-0 w-full h-full opacity-[0.07]" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <pattern id="eco-pattern" width="60" height="60" patternUnits="userSpaceOnUse">
                <path d="M30 5 C45 5, 55 15, 55 30 C40 30, 30 20, 30 5 Z" fill="none" stroke="#34d399" stroke-width="1"/>
                <path d="M30 55 C15 55, 5 45, 5 30 C20 30, 30 40, 30 55 Z" fill="none" stroke="#34d399" stroke-width="1"/>
                <circle cx="30" cy="30" r="2" fill="#34d399"/>
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#eco-pattern)"/>
    </svg>

    <!-- Siluet Perbukitan & Pepohonan Forest di Bagian Bawah -->
    <svg class="absolute bottom-0 left-0 w-full h-48 sm:h-64 text-emerald-900/40 pointer-events-none" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path fill="currentColor" d="M0,224L60,213.3C120,203,240,181,360,186.7C480,192,600,224,720,229.3C840,235,960,213,1080,192C1200,171,1320,149,1380,138.7L1440,128L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
    </svg>
    <svg class="absolute bottom-0 left-0 w-full h-36 sm:h-48 text-emerald-950/70 pointer-events-none" viewBox="0 0 1440 320" preserveAspectRatio="none">
        <path fill="currentColor" d="M0,256L80,245.3C160,235,320,213,480,218.7C640,224,800,256,960,261.3C1120,267,1280,245,1360,234.7L1440,224L1440,320L1360,320C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320L0,320Z"></path>
    </svg>
</div>

<div class="min-h-[82vh] flex items-center justify-center py-4">
    <div class="w-full max-w-4xl bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl shadow-black/40 border border-emerald-500/20 overflow-hidden grid grid-cols-1 md:grid-cols-12">
        
        <!-- Panel Kiri: Branding & Informasi Kampus -->
        <div class="md:col-span-5 bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-800 text-white p-7 sm:p-9 flex flex-col justify-between relative overflow-hidden">
            <!-- Dekorasi Lingkaran Halus -->
            <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-20 -left-16 w-56 h-56 rounded-full bg-emerald-400/15 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center space-x-2.5 bg-white/15 backdrop-blur-sm border border-white/20 px-3 py-1.5 rounded-full text-xs font-medium text-emerald-100 mb-6">
                    <span class="w-2 h-2 rounded-full bg-emerald-300 animate-pulse"></span>
                    <span>Fakultas Teknik UNSRAT</span>
                </div>

                <div class="flex items-center space-x-3 mb-4">
                    <div class="flex items-center justify-center w-11 h-11 rounded-xl bg-white text-emerald-800 font-extrabold text-xl shadow-md">
                        EC
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight leading-none">EcoCampus FT</h1>
                        <span class="text-xs text-emerald-200">Green Campus Initiative</span>
                    </div>
                </div>

                <p class="text-sm text-emerald-100/90 leading-relaxed mt-3">
                    Platform terpadu pelaporan kondisi titik sampah, pemantauan tindak lanjut kebersihan, dan edukasi pemilahan limbah di lingkungan kampus.
                </p>
            </div>

            <!-- Sorotan Fitur (Tampil di Tablet/Desktop) -->
            <div class="relative z-10 hidden md:block space-y-3.5 mt-8 pt-6 border-t border-white/15 text-xs">
                <div class="flex items-start space-x-3">
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <div class="font-semibold text-white">Pelaporan Berbasis Titik</div>
                        <div class="text-emerald-200/80">Laporkan tumpukan sampah beserta foto bukti dengan cepat.</div>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="w-7 h-7 rounded-lg bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <div class="font-semibold text-white">Respon Petugas Transparan</div>
                        <div class="text-emerald-200/80">Pantau status penanganan dari baru hingga selesai ditangani.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Form Masuk -->
        <div class="md:col-span-7 p-7 sm:p-10 flex flex-col justify-center bg-white">
            <div class="mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Selamat Datang Kembali</h2>
                <p class="text-sm text-slate-500 mt-1">Silakan masuk menggunakan akun civitas akademika atau petugas Anda.</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Username / NIM</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            placeholder="Contoh: 210211060001"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition"
                        >
                        <button
                            type="button"
                            onclick="togglePasswordVisibility()"
                            title="Tampilkan / Sembunyikan Kata Sandi"
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                        >
                            <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold py-2.5 rounded-xl shadow-md shadow-emerald-600/25 transition text-sm flex items-center justify-center space-x-2 mt-2"
                >
                    <span>Masuk ke Sistem</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </form>

            <!-- Akun Uji Coba Interaktif (1-Klik Isi Otomatis) -->
            <div class="mt-7 pt-5 border-t border-slate-100">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-xs font-semibold text-slate-600">Akun Demo Cepat (Klik untuk isi):</span>
                    <span class="text-[11px] text-slate-400">Seeder</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('210211060001', 'Mhs123!')" class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/60 transition group">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-emerald-700">Mahasiswa</div>
                        <div class="text-[11px] font-mono text-slate-400 truncate mt-0.5">210211060001</div>
                    </button>
                    <button type="button" onclick="fillDemo('petugas_01', 'Petugas123!')" class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-blue-400 hover:bg-blue-50/60 transition group">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-blue-700">Petugas</div>
                        <div class="text-[11px] font-mono text-slate-400 truncate mt-0.5">petugas_01</div>
                    </button>
                    <button type="button" onclick="fillDemo('admin_ecocampus', 'Admin123!')" class="text-left p-2.5 rounded-xl border border-slate-200 hover:border-purple-400 hover:bg-purple-50/60 transition group">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-purple-700">Admin</div>
                        <div class="text-[11px] font-mono text-slate-400 truncate mt-0.5">admin_ecocam...</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }

    function fillDemo(username, password) {
        document.getElementById('username').value = username;
        document.getElementById('password').value = password;
    }
</script>
@endsection