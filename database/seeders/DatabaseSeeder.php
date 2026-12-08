<?php

namespace Database\Seeders;

use App\Models\EducationContent;
use App\Models\User;
use App\Models\WasteSpot;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna Awal (Admin, Petugas, Mahasiswa)
        User::create([
            'username' => 'admin_ecocampus',
            'name' => 'Administrator Sistem FT',
            'password_hash' => Hash::make('Admin123!'),
            'role' => 'ADMIN',
            'status' => 'ACTIVE',
        ]);

        User::create([
            'username' => 'petugas_01',
            'name' => 'Budi Santoso (Petugas Kebersihan)',
            'password_hash' => Hash::make('Petugas123!'),
            'role' => 'PETUGAS',
            'status' => 'ACTIVE',
        ]);

        User::create([
            'username' => '210211060001',
            'name' => 'Andi Pratama (Mahasiswa Informatika)',
            'password_hash' => Hash::make('Mhs123!'),
            'role' => 'MAHASISWA',
            'status' => 'ACTIVE',
        ]);

        // 2. Titik Pengumpulan Sampah di Lingkungan Fakultas Teknik UNSRAT
        $spots = [
            [
                'name' => 'TPS Gedung Dekanat FT',
                'description' => 'Tempat sampah terpilah di samping lobi utama Gedung Dekanat Fakultas Teknik.',
                'latitude' => 1.458912,
                'longitude' => 124.826745,
            ],
            [
                'name' => 'Kantin Teknik & Area Parkir Timur',
                'description' => 'Titik kumpul sampah organik dan kemasan minuman di belakang Kantin FT.',
                'latitude' => 1.459340,
                'longitude' => 124.827310,
            ],
            [
                'name' => 'Gedung Jurusan Elektro & Informatika',
                'description' => 'Tempat sampah terpilah di lantai dasar dekat tangga utama Gedung Elektro.',
                'latitude' => 1.458455,
                'longitude' => 124.826120,
            ],
            [
                'name' => 'Gedung Jurusan Sipil & Arsitektur',
                'description' => 'Area pembuangan sementara di halaman samping studio Arsitektur.',
                'latitude' => 1.458120,
                'longitude' => 124.827050,
            ],
        ];

        foreach ($spots as $spot) {
            WasteSpot::create($spot);
        }

        // 3. Konten Edukasi Pemilahan Sampah (Organik & Anorganik)
        $educations = [
            [
                'waste_type' => 'ORGANIK',
                'title' => 'Cara Mengelola Sampah Sisa Makanan di Kantin Kampus',
                'body' => "Sampah organik adalah limbah yang berasal dari makhluk hidup dan mudah terurai secara alami oleh mikroorganisme.\n\nContoh di lingkungan kampus:\n- Sisa nasi, lauk-pauk, dan kulit buah dari kantin.\n- Daun kering dan ranting pohon di halaman fakultas.\n- Ampas kopi atau teh.\n\nLangkah pemilahan:\n1. Pastikan tidak tercampur dengan tusuk sate plastik, karet gelang, atau kemasan styrofoam.\n2. Buang ke tempat sampah berwarna hijau agar dapat diolah menjadi kompos.",
            ],
            [
                'waste_type' => 'ANORGANIK',
                'title' => 'Panduan Pemilahan Botol Plastik, Kertas, dan Kaleng',
                'body' => "Sampah anorganik membutuhkan waktu puluhan hingga ratusan tahun untuk terurai, namun memiliki nilai daur ulang yang tinggi jika dipilah dalam kondisi bersih.\n\nContoh di lingkungan kampus:\n- Botol air mineral dan gelas plastik minuman.\n- Kertas HVS bekas tugas, kardus, dan map.\n- Kaleng minuman ringan.\n\nLangkah pemilahan:\n1. Kosongkan sisa cairan di dalam botol atau kaleng.\n2. Remukkan botol plastik untuk menghemat ruang tempat sampah.\n3. Buang ke tempat sampah berwarna kuning atau biru.",
            ],
        ];

        foreach ($educations as $edu) {
            EducationContent::create($edu);
        }
    }
}