# Entity Relationship Diagram (ERD) & Kamus Data

## Diagram ERD

```mermaid
erDiagram
    users ||--o{ kegiatan : "membuat"
    users ||--o{ surat : "mencatat"
    users ||--o{ berita : "menulis"
    users ||--o{ activity_logs : "melakukan"
    cabang ||--o{ ranting : "memiliki"
    ranting ||--o{ anggota : "memiliki"
    majelis ||--o{ kegiatan : "menyelenggarakan"
    kegiatan ||--o{ kegiatan_lampiran : "memiliki"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, sekretaris, operator"
        timestamps created_at_updated_at
    }
    pimpinan {
        bigint id PK
        string nama
        string jabatan
        string periode
        string foto
        int urutan
        boolean aktif
    }
    cabang {
        bigint id PK
        string nama
        string kecamatan
        string ketua
        string alamat
        string telepon
    }
    ranting {
        bigint id PK
        bigint cabang_id FK
        string nama
        string ketua
    }
    anggota {
        bigint id PK
        bigint ranting_id FK
        string nbm UK
        string nama
        enum jenis_kelamin "L, P"
        date tanggal_lahir
        string telepon
        enum status "aktif, non-aktif"
        timestamp deleted_at
    }
    majelis {
        bigint id PK
        string nama
        enum jenis "majelis, lembaga, ortom"
        text deskripsi
        string ketua
        int urutan
    }
    amal_usaha {
        bigint id PK
        string nama
        enum kategori "pendidikan, kesehatan, sosial, ekonomi"
        string alamat
        string pimpinan
        string kontak
        text deskripsi
        string foto
    }
    kegiatan {
        bigint id PK
        string judul
        text deskripsi
        date tanggal_mulai
        date tanggal_selesai
        string lokasi
        bigint majelis_id FK
        enum status "Rencana, Berlangsung, Selesai"
        bigint user_id FK
        timestamp deleted_at
    }
    kegiatan_lampiran {
        bigint id PK
        bigint kegiatan_id FK
        string nama_file
        string path
    }
    surat {
        bigint id PK
        enum jenis "masuk, keluar"
        string nomor_surat UK
        date tanggal
        string perihal
        string asal_tujuan
        text ringkasan
        string file_path
        enum status "Diproses, Selesai"
        text disposisi
        bigint user_id FK
        timestamp deleted_at
    }
    berita {
        bigint id PK
        string judul
        string slug UK
        string kategori
        text ringkasan
        longtext isi
        string gambar
        enum status "draft, terbit"
        datetime published_at
        bigint user_id FK
    }
    pesan_kontak {
        bigint id PK
        string nama
        string keperluan
        text pesan
        boolean dibaca
    }
    pengaturan {
        bigint id PK
        string key UK
        text value
    }
    activity_logs {
        bigint id PK
        bigint user_id FK
        string aksi
        string tabel
        bigint record_id
        text keterangan
    }
```

## Kamus Data Ringkas
1. **users**: Menyimpan akun pengelola sistem beserta perannya (`admin`, `sekretaris`, `operator`).
2. **pimpinan**: Susunan pengurus PDM Tebo aktif maupun non-aktif.
3. **cabang**: Data Pimpinan Cabang Muhammadiyah (PCM) per kecamatan.
4. **ranting**: Data Pimpinan Ranting Muhammadiyah (PRM) yang berelasi ke `cabang`.
5. **anggota**: Data warga/anggota Muhammadiyah per ranting, mendukung *soft delete*.
6. **majelis**: Daftar Majelis, Lembaga, dan Organisasi Otonom (Ortom).
7. **amal_usaha**: Daftar Amal Usaha Muhammadiyah (AUM) per kategori.
8. **kegiatan**: Agenda dan kegiatan persyarikatan, mendukung *soft delete*.
9. **kegiatan_lampiran**: File dokumentasi kegiatan.
10. **surat**: Arsip surat masuk dan keluar beserta disposisi dan file PDF, mendukung *soft delete*.
11. **berita**: Artikel berita dan kajian yang tampil di halaman publik.
12. **pesan_kontak**: Pesan masuk dari formulir kontak publik.
13. **pengaturan**: Konfigurasi profil, visi, misi, alamat, dan kontak WhatsApp.
14. **activity_logs**: Catatan audit siapa yang membuat, mengubah, atau menghapus data.
