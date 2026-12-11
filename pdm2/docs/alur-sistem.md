# Alur Kerja Sistem (Workflow)

## 1. Alur Publikasi & Integrasi Data
1. Admin/Operator/Sekretaris login ke `/login`.
2. Petugas menambahkan atau mengubah data (misalnya Pimpinan, Berita, Agenda, atau AUM).
3. Sistem menyimpan data ke database MySQL dan mencatat aktivitas ke `activity_logs`.
4. Perubahan langsung tampil secara *real-time* di halaman publik (`/`, `/pimpinan`, `/berita`, `/agenda`, dll.).

## 2. Alur Administrasi Surat Masuk & Keluar
1. Sekretaris membuka menu **Surat Masuk & Keluar** (`/admin/surat`).
2. Memilih **+ Surat Masuk** atau **+ Surat Keluar**.
3. Sistem otomatis menyarankan nomor surat sesuai format (`001/KLR/XI/2026`).
4. Sekretaris mengisi tanggal, perihal, asal/tujuan, ringkasan, dan mengunggah file PDF (opsional).
5. Status awal diset **Diproses**. Pimpinan/Sekretaris dapat menambahkan catatan **Disposisi**.
6. Setelah ditindaklanjuti, status diubah menjadi **Selesai** dan lembar administrasi dapat dicetak melalui tombol **Cetak**.

## 3. Alur Pesan Kontak Publik
1. Pengunjung membuka `/kontak`, mengisi nama, keperluan, dan pesan.
2. Pengunjung menekan **Kirim Pesan** (dilindungi CSRF dan *rate limit* 5 kali/menit).
3. Sistem menyimpan pesan ke tabel `pesan_kontak` dengan status `dibaca = false`.
4. Sistem menampilkan tombol **Lanjut ke WhatsApp** dengan format pesan otomatis menuju nomor WhatsApp sekretariat dari tabel `pengaturan`.
5. Admin/Sekretaris/Operator dapat memantau pesan di `/admin/pesan` dan menandainya sudah dibaca.
