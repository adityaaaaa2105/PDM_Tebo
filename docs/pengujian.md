# Pengujian Sistem (Black-Box Testing)

| No | Skenario Uji | Langkah Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|---|
| 1 | Akses halaman publik | Buka `/`, `/profil`, `/pimpinan`, `/majelis`, `/amal-usaha`, `/berita`, `/agenda`, `/kontak` | Semua halaman tampil 200 OK dengan data dari database dan desain sesuai referensi | Lulus |
| 2 | Pencarian & filter berita | Buka `/berita`, masukkan kata kunci atau pilih kategori | Daftar berita tersaring sesuai kata kunci dan kategori | Lulus |
| 3 | Kirim formulir kontak | Isi form di `/kontak` dan kirim | Pesan tersimpan di `pesan_kontak` dan tombol WhatsApp muncul | Lulus |
| 4 | Login Admin | Buka `/login`, masukkan `admin@pdmtebo.or.id` / `pdm2026` | Berhasil login dan diarahkan ke `/admin` | Lulus |
| 5 | Pembatasan hak akses (Role) | Login sebagai `operator@pdmtebo.or.id`, akses `/admin/surat` | Ditolak dengan status HTTP 403 Forbidden | Lulus |
| 6 | Registrasi publik nonaktif | Akses `/register` | Halaman tidak tersedia (404 Not Found) | Lulus |
| 7 | CRUD Surat Masuk/Keluar | Login Admin/Sekretaris, tambah, ubah, dan hapus surat di `/admin/surat` | Data tersimpan di database, tercatat di log aktivitas, dan dapat dicetak | Lulus |
| 8 | Mode Terang & Gelap | Klik tombol tema (`◐`) di header | Tema beralih antara mode terang dan gelap serta tersimpan di `localStorage` | Lulus |
