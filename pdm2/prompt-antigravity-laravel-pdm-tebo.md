# PROMPT UNTUK ANTIGRAVITY: Sistem Informasi PDM Tebo (Laravel + MySQL)

Salin seluruh isi di bawah garis ini ke Antigravity.

---

## PERAN
Kamu adalah senior full-stack engineer Laravel. Tugasmu mengubah desain website statis (HTML/CSS/JS) menjadi aplikasi Laravel yang lengkap dengan database MySQL, tanpa mengubah tampilan desain yang sudah ada.

## KONTEKS PROYEK
Judul PKL: **"Pengembangan Sistem Informasi Terintegrasi Berbasis Web untuk Pengelolaan Data Organisasi, Kegiatan, dan Administrasi pada Pimpinan Daerah Muhammadiyah Kabupaten Tebo"**.

Aplikasi punya dua sisi:
1. **Website publik** untuk masyarakat dan warga persyarikatan.
2. **Panel admin (Sistem Informasi)** untuk mengelola data organisasi, kegiatan, dan administrasi. Data yang diinput admin harus langsung tampil di halaman publik (terintegrasi).

## LINGKUNGAN
- Laragon di Windows, Laravel sudah terpasang. Periksa versi Laravel, PHP, dan Composer yang terpasang, lalu sesuaikan semua kode dengan versi tersebut.
- Database MySQL bawaan Laragon. Buat database `pdm_tebo` (user `root`, password kosong, kecuali `.env` menyatakan lain).
- Virtual host otomatis Laragon (misalnya `pdm-tebo.test`).
- Locale `id`, timezone `Asia/Jakarta`, semua teks antarmuka berbahasa Indonesia.

## SUMBER DESAIN (WAJIB DIIKUTI)
Salin folder desain ke `docs/design-reference/` di dalam project. Isinya: `index.html`, `style.css`, `script.js`, `logo.png`. Pelajari ketiga file itu lebih dulu.

Aturan desain:
- Pertahankan 100% tampilan: variabel warna (`--g`, `--g2`, `--au`, dst.), font (Public Sans dan Source Serif 4), mode terang/gelap, animasi, hover, penanda menu aktif, dan logo Muhammadiyah.
- Pindahkan `style.css` ke `resources/css`, `logo.png` ke `public/images`, lalu bangun lewat Vite.
- Ubah struktur satu-halaman (hash routing) menjadi **halaman Laravel terpisah dengan URL sendiri**. Menu aktif ditentukan oleh route saat ini.
- Pecah HTML menjadi Blade: `layouts/app.blade.php` (header, footer, tema), partial komponen (kartu, tab, tag), dan satu view per halaman.
- Hapus data hardcode di `script.js` (array `MJ`, `OT`, `AUM`, `BN`, dan seed). Semua data publik harus dari database. JavaScript hanya untuk interaksi: tema, menu mobile, tab, dan filter.

## HALAMAN PUBLIK
| Route | Isi (ambil dari DB) |
|---|---|
| `/` | Hero, statistik (jumlah cabang, ranting, anggota, kegiatan), kartu pintasan |
| `/profil` | Visi, misi, profil (dari tabel `pengaturan`) |
| `/pimpinan` | Susunan pimpinan aktif |
| `/majelis` | Majelis, lembaga, dan organisasi otonom (tab) |
| `/amal-usaha` | AUM per kategori (tab) |
| `/berita` dan `/berita/{slug}` | Daftar dengan pencarian, filter kategori, paginasi, dan halaman detail |
| `/agenda` | Kegiatan diurutkan tanggal beserta status |
| `/kontak` | Info kontak dan formulir. Pesan disimpan ke DB, lalu tampilkan tombol lanjut ke WhatsApp |

## PANEL ADMIN (`/admin`)
Login memakai Laravel Breeze (Blade). Registrasi publik dimatikan. Desain tetap sama dengan website: kartu, tabel, dialog/modal, badge status, dan dashboard. Jangan memakai template admin pihak ketiga.

Modul:
1. **Dashboard**: kartu ringkasan, daftar kegiatan mendatang, surat terbaru, grafik kegiatan per bulan (Chart.js lewat npm).
2. **Pimpinan**: CRUD, urutan tampil, foto, periode, status aktif.
3. **Cabang dan Ranting**: CRUD, jumlah ranting dan anggota dihitung otomatis dari relasi.
4. **Anggota**: CRUD, pencarian, filter ranting dan status, impor CSV.
5. **Majelis, Lembaga, dan Ortom**: CRUD.
6. **Amal Usaha**: CRUD per kategori, dengan foto.
7. **Kegiatan**: CRUD, status (Rencana, Berlangsung, Selesai), penyelenggara, lampiran dokumentasi.
8. **Surat Masuk dan Keluar**: CRUD, nomor surat otomatis (format `001/KLR/XI/2026`), upload file PDF, status (Diproses, Selesai), disposisi, cetak/ekspor.
9. **Berita**: CRUD, editor sederhana, gambar, status draft/terbit.
10. **Pesan Masuk**: daftar pesan dari formulir kontak, tandai dibaca.
11. **Pengguna dan Peran**: admin mengelola akun.
12. **Pengaturan**: visi, misi, alamat, telepon, surel, nomor WhatsApp.
13. **Log Aktivitas**: catat siapa membuat, mengubah, atau menghapus data.

Peran: `admin` (semua akses), `sekretaris` (surat, kegiatan, anggota), `operator` (berita dan data dasar). Terapkan dengan middleware atau Policy.

## RANCANGAN DATABASE (sesuaikan bila perlu, tetap relasional dan ternormalisasi)
- `users`: id, name, email, password, role, timestamps
- `pimpinan`: id, nama, jabatan, periode, foto, urutan, aktif
- `cabang`: id, nama, kecamatan, ketua, alamat, telepon
- `ranting`: id, cabang_id (FK), nama, ketua
- `anggota`: id, ranting_id (FK), nbm (unik, boleh null), nama, jenis_kelamin, tanggal_lahir, telepon, status
- `majelis`: id, nama, jenis (majelis/lembaga/ortom), deskripsi, ketua, urutan
- `amal_usaha`: id, nama, kategori (pendidikan/kesehatan/sosial/ekonomi), alamat, pimpinan, kontak, deskripsi, foto
- `kegiatan`: id, judul, deskripsi, tanggal_mulai, tanggal_selesai, lokasi, majelis_id (FK, nullable), status, user_id (FK)
- `kegiatan_lampiran`: id, kegiatan_id (FK), nama_file, path
- `surat`: id, jenis (masuk/keluar), nomor_surat (unik), tanggal, perihal, asal_tujuan, ringkasan, file_path, status, disposisi, user_id (FK)
- `berita`: id, judul, slug (unik), kategori, ringkasan, isi, gambar, status, published_at, user_id (FK)
- `pesan_kontak`: id, nama, keperluan, pesan, dibaca (boolean)
- `pengaturan`: key (unik), value
- `activity_logs`: id, user_id, aksi, tabel, record_id, keterangan, timestamps

Wajib: foreign key dengan aturan hapus yang masuk akal, index pada kolom pencarian, soft delete untuk `anggota`, `surat`, dan `kegiatan`.

## KUALITAS KODE
- Resource Controller, FormRequest untuk validasi (pesan error berbahasa Indonesia), Eloquent relationship, scope, dan Policy.
- Paginasi dan pencarian di semua tabel admin.
- Upload file lewat `storage` (jalankan `php artisan storage:link`). Batasi tipe dan ukuran file.
- Keamanan: CSRF, escape output Blade, rate limit pada login dan formulir kontak, tidak ada kredensial di kode.
- Seeder berisi data contoh yang diambil dari desain: pimpinan, 12 majelis dan lembaga, 7 ortom, kategori AUM, 5 berita, 4 agenda, 2 surat, dan 1 akun admin. Data dibuat jelas sebagai contoh (misalnya "Nama Ketua").
- Tulis test dasar (Feature test) untuk login, CRUD surat, dan halaman publik.

## CARA KERJA
1. **Mulai dengan Implementation Plan.** Daftar file yang akan dibuat, ERD (diagram mermaid), daftar route, dan urutan pengerjaan. Minta persetujuanku sebelum menulis kode.
2. Kerjakan bertahap: setup dan database, layout dan halaman publik, auth dan admin, modul satu per satu, seeder, lalu test.
3. Setelah tiap tahap, jalankan `php artisan migrate:fresh --seed`, `npm run build`, dan test. Perbaiki error sebelum lanjut.
4. Jangan mengubah desain tanpa izin. Jika ada konflik antara desain dan Laravel, tanyakan dulu.

## DOKUMENTASI (untuk laporan PKL)
Buat folder `docs/` berisi:
- `README.md`: cara instalasi di Laragon dan akun login awal.
- `erd.md`: ERD dalam mermaid beserta kamus data (nama tabel, kolom, tipe, keterangan).
- `use-case.md`: aktor dan daftar use case.
- `alur-sistem.md`: alur kerja tiap modul (misalnya alur surat masuk sampai selesai).
- `pengujian.md`: tabel skenario uji, hasil yang diharapkan, dan hasil sebenarnya (black-box).

## KRITERIA SELESAI
- [ ] `php artisan migrate:fresh --seed` berjalan tanpa error.
- [ ] Semua halaman publik tampil identik dengan desain referensi, terang dan gelap, desktop dan HP.
- [ ] Admin bisa tambah, ubah, hapus, dan cari data di semua modul, dan perubahan langsung tampil di halaman publik.
- [ ] Peran dan hak akses bekerja. Operator tidak bisa membuka modul surat.
- [ ] Test lulus, `npm run build` sukses, tidak ada error di konsol browser.
- [ ] Dokumentasi di folder `docs/` lengkap.

Mulai dengan membaca file di `docs/design-reference/`, periksa versi Laravel yang terpasang, lalu tampilkan Implementation Plan.
