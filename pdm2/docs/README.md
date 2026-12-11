# Sistem Informasi Terintegrasi PDM Kabupaten Tebo

Aplikasi web berbasis Laravel 13 dan MySQL untuk pengelolaan data organisasi, kegiatan, dan administrasi pada Pimpinan Daerah Muhammadiyah (PDM) Kabupaten Tebo.

## Persyaratan Sistem
- PHP >= 8.3 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `zip`, `gd`)
- Composer >= 2.x
- MySQL >= 8.0 / MariaDB >= 10.4
- Node.js >= 20.x & NPM
- Laragon (Windows)

## Cara Instalasi di Laragon
1. Letakkan folder project di `C:\laragon\www\pdm2` (atau nama folder sesuai virtual host Laragon, misalnya `pdm-tebo.test`).
2. Jalankan **Start All** pada Laragon (Apache/Nginx + MySQL).
3. Buat database MySQL bernama `pdm_tebo`:
   ```sql
   CREATE DATABASE pdm_tebo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. Salin `.env.example` menjadi `.env` (jika belum ada) dan pastikan konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pdm_tebo
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan perintah berikut di terminal:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm install
   npm run build
   ```
6. Akses website melalui browser: `http://pdm2.test` atau `http://localhost:8000`.

## Akun Login Awal
| Peran | Email | Kata Sandi | Hak Akses |
|---|---|---|---|
| **Admin** | `admin@pdmtebo.or.id` | `pdm2026` | Semua modul (Pimpinan, Cabang/Ranting, Anggota, Majelis, AUM, Kegiatan, Surat, Berita, Pesan, Pengguna, Pengaturan, Log) |
| **Sekretaris** | `sekretaris@pdmtebo.or.id` | `pdm2026` | Dashboard, Pesan Masuk, Anggota, Kegiatan, Surat Masuk & Keluar |
| **Operator** | `operator@pdmtebo.or.id` | `pdm2026` | Dashboard, Pesan Masuk, Cabang, Ranting, Majelis & Ortom, Amal Usaha, Berita |
