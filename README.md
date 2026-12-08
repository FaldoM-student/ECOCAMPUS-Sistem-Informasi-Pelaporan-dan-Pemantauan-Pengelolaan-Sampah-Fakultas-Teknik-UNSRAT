# EcoCampus
Sistem Informasi Pelaporan dan Pemantauan Pengelolaan Sampah
Fakultas Teknik UNSRAT (Prototipe Tugas ADPL)

## Fitur
- Mahasiswa: membuat laporan sampah, melihat laporan, membaca edukasi
- Petugas: melihat dan memperbarui status laporan
- Admin: mengelola pengguna, titik sampah, konten edukasi, dan melihat log

## Teknologi
Laravel 13, PHP 8.3+, MySQL, Vite, Tailwind CSS

## Cara Menjalankan
Buat database MySQL bernama `ecocampus`, lalu jalankan:
```
composer install
copy .env.example .env
```
Di file `.env`, atur `DB_CONNECTION=mysql` dan `DB_DATABASE=ecocampus`
(hilangkan tanda `#` pada baris `DB_`), lalu jalankan:
```
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```