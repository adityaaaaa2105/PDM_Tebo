# Daftar Aktor & Use Case

## Aktor Sistem
1. **Masyarakat / Pengunjung (Publik)**: Mengakses informasi publik tanpa login.
2. **Admin**: Pengelola penuh seluruh modul dan konfigurasi sistem.
3. **Sekretaris**: Mengelola administrasi persuratan, agenda kegiatan, dan data anggota.
4. **Operator**: Mengelola data dasar organisasi (cabang, ranting, majelis, AUM) dan publikasi berita.

## Daftar Use Case

| Kode | Use Case | Aktor | Keterangan |
|---|---|---|---|
| UC-01 | Melihat Beranda & Statistik | Publik | Menampilkan hero, jumlah cabang, ranting, anggota, kegiatan |
| UC-02 | Melihat Profil, Pimpinan, Majelis, AUM | Publik | Mengakses informasi struktur dan amal usaha |
| UC-03 | Mencari & Membaca Berita | Publik | Filter kategori, pencarian kata kunci, detail artikel |
| UC-04 | Melihat Agenda Kegiatan | Publik | Daftar kegiatan terurut tanggal dan status |
| UC-05 | Mengirim Pesan Kontak | Publik | Simpan pesan ke database dan lanjut ke WhatsApp |
| UC-06 | Login ke Panel Admin | Admin, Sekretaris, Operator | Autentikasi email & kata sandi (registrasi publik nonaktif) |
| UC-07 | Melihat Dashboard & Grafik | Admin, Sekretaris, Operator | Ringkasan statistik dan grafik kegiatan per bulan |
| UC-08 | Mengelola Data Pimpinan | Admin | CRUD pimpinan dan foto |
| UC-09 | Mengelola Cabang & Ranting | Admin, Operator | CRUD cabang dan ranting |
| UC-10 | Mengelola Anggota & Impor CSV | Admin, Sekretaris | CRUD anggota, filter ranting/status, impor CSV |
| UC-11 | Mengelola Majelis & AUM | Admin, Operator | CRUD majelis, lembaga, ortom, dan AUM |
| UC-12 | Mengelola Kegiatan & Lampiran | Admin, Sekretaris | CRUD kegiatan dan unggah dokumentasi |
| UC-13 | Mengelola Surat Masuk & Keluar | Admin, Sekretaris | CRUD surat, nomor otomatis, unggah PDF, disposisi, cetak |
| UC-14 | Mengelola Berita & Kajian | Admin, Operator | CRUD berita dengan status draft/terbit |
| UC-15 | Mengelola Pesan Masuk | Admin, Sekretaris, Operator | Melihat dan menandai pesan sudah dibaca |
| UC-16 | Mengelola Pengguna & Pengaturan | Admin | CRUD akun user, edit visi/misi/kontak, lihat log aktivitas |
