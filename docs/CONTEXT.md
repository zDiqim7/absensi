# Project Context

## Background

Sekolah sudah memiliki sistem absensi, tetapi proyek ini dibuat
sebagai implementasi ulang untuk pembelajaran dan peningkatan desain.

## Decisions

- Teknologi kartu: QR code pada kartu pelajar (NFC/RFID di luar MVP).
- Stack: Laravel fullstack, Blade + vanilla JS, tanpa framework frontend.
- Sesi absensi: satu sesi masuk per hari, dibuat lazy, waktu default di config.
- Terminal scanner dan endpoint scan tanpa login (kiosk di LAN sekolah).
- Package tambahan hanya `simplesoftwareio/simple-qrcode`.
- Database development: SQLite (root MariaDB tidak tersedia saat setup).
  Untuk pindah ke MariaDB jalankan sebagai root lalu uncomment DB_* di `.env`:

```sql
CREATE DATABASE student_attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'student'@'localhost' IDENTIFIED BY 'student_secret';
GRANT ALL PRIVILEGES ON student_attendance.* TO 'student'@'localhost';
FLUSH PRIVILEGES;
```

## Status

- Skema database lengkap diimplementasikan (migrations).
- MVP selesai: login, CRUD siswa/kelas/jurusan, kartu QR, terminal scanner,
  absensi masuk, monitoring harian, koreksi, export CSV.
- Test Pest lulus untuk alur scan inti.

## Card scanning

- Sistem menerima identifier dari card reader.
- Sistem mencari kartu aktif berdasarkan identifier tersebut.
- Sistem menolak kartu yang belum terdaftar atau dinonaktifkan.
- Sistem mencegah absensi masuk ganda pada hari yang sama.
- Sistem menggunakan waktu server untuk menentukan status.
- Hasil harus ditampilkan segera setelah kartu dibaca.

## Scan result

Sistem menampilkan:

- Foto siswa.
- Nama.
- Kelas.
- Jurusan.
- Waktu kehadiran.
- Status tepat waktu atau terlambat.
- Pesan untuk kartu tidak dikenal dan scan duplikat.
