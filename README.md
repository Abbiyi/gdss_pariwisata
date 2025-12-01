# GDSS Pariwisata - Group Decision Support System

Sistem Pendukung Keputusan Kelompok untuk pemilihan destinasi wisata terbaik menggunakan metode TOPSIS dan Borda.

## Fitur Utama

1. **Multi Decision Maker (3 DM)**
   - Kepala Dinas Pariwisata (DM1) - Jabatan Tertinggi
   - Manager Dinas Pariwisata (DM2)
   - Petugas Dinas Pariwisata (DM3)

2. **Metode TOPSIS**
   - Setiap Decision Maker melakukan penilaian secara individual
   - Perhitungan menggunakan metode TOPSIS
   - Hasil ranking untuk setiap DM

3. **Metode Borda (Voting)**
   - Konsensus keputusan dari 3 Decision Maker
   - Proses konsensus dilakukan oleh DM1 (jabatan tertinggi)
   - Penggabungan hasil ranking dari semua DM

4. **Fitur Tambahan**
   - Manajemen Kriteria (Admin)
   - Manajemen Alternatif Wisata (Admin)
   - Manajemen Users (Admin)
   - Form Penilaian Bobot Kriteria (DM1, DM2, DM3)
   - Form Penilaian Alternatif (DM1, DM2, DM3)
   - Hasil TOPSIS Individual (DM1, DM2, DM3)
   - Hasil Konsensus Borda (Semua user)

## Struktur Database

Database: `gdss_project`

Tabel:
- `users` - Data pengguna dan role
- `criteria` - Data kriteria penilaian
- `alternatives` - Data alternatif wisata
- `weights` - Bobot kriteria dari setiap DM
- `scores` - Nilai penilaian alternatif dari setiap DM
- `topsis_results` - Hasil perhitungan TOPSIS
- `borda_results` - Hasil perhitungan Borda
- `settings` - Status penilaian dari setiap DM

## Akun Login

1. **Kepala Dinas Pariwisata (DM1)**
   - Username: dm1
   - Password: dm1123

2. **Manager Dinas Pariwisata (DM2)**
   - Username: dm2
   - Password: dm2123

3. **Petugas Dinas Pariwisata (DM3)**
   - Username: dm3
   - Password: dm3123

4. **Administrator**
   - Username: admin
   - Password: admin123

## Cara Instalasi

1. Import database `gdss_project.sql` ke MySQL
2. Pastikan konfigurasi database di `config/database.php` sudah sesuai
3. Akses aplikasi melalui browser: `http://localhost/pariwisata/`
4. Login menggunakan salah satu akun di atas

## Alur Penggunaan

1. **Admin** melakukan:
   - Setup kriteria penilaian
   - Setup alternatif wisata yang akan dinilai
   - Manajemen users

2. **Decision Maker (DM1, DM2, DM3)** melakukan:
   - Isi bobot kriteria (skala 1-5)
   - Isi penilaian alternatif (skala 1-5)
   - Lihat hasil TOPSIS individual
   - Status otomatis berubah menjadi "Selesai"

3. **Kepala Dinas (DM1)** melakukan:
   - Setelah semua DM selesai penilaian
   - Proses konsensus menggunakan metode Borda
   - Lihat hasil konsensus akhir

4. **Semua user** dapat:
   - Melihat hasil konsensus Borda
   - Melihat hasil penilaian dari setiap DM

## Teknologi yang Digunakan

- PHP 7.4+
- MySQL 5.7+
- Bootstrap 5.3
- JavaScript (Vanilla JS)
- Bootstrap Icons

## Catatan Penting

- Password disimpan sebagai plain text (tanpa hashing)
- Validasi input menggunakan prepared statement untuk mencegah SQL Injection
- Setiap DM hanya bisa melihat dan mengedit penilaian sendiri
- Konsensus Borda hanya dapat diproses oleh DM1 (Kepala Dinas)
- Proses konsensus hanya dapat dilakukan jika semua DM sudah menyelesaikan penilaian

## Struktur Folder

```
pariwisata/
├── index.php
├── gdss_project.sql
├── README.md
├── config/
│   └── database.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── img/
│       └── logo.png
├── auth/
│   ├── login.php
│   ├── logout.php
│   └── check_login.php
├── layouts/
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── dashboard/
│   ├── dm1.php
│   ├── dm2.php
│   ├── dm3.php
│   └── admin.php
├── pages/
│   ├── criteria/
│   ├── alternatives/
│   ├── weights/
│   ├── scores/
│   ├── topsis/
│   ├── borda/
│   └── users/
└── helpers/
    ├── functions.php
    ├── topsis.php
    └── borda.php
```

## Support

Jika ada pertanyaan atau masalah, silakan hubungi administrator sistem.

---
© 2025 GDSS Pariwisata - Group Decision Support System
