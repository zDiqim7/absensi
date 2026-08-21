# Product Requirements Document

## Product summary

Sistem absensi sekolah yang mencatat kehadiran siswa melalui
pemindaian QR pada kartu pelajar.

## Problem

Pencatatan manual lambat, sulit direkap, dan rawan kesalahan.

## Users

### Siswa

Melakukan scan kartu dan melihat hasil absensi.

### Admin

Mengelola siswa, jadwal, scanner, dan laporan.

### Petugas

Memantau hasil scan dan menangani kegagalan.

## Functional requirements

### QR scanning

- Sistem menerima token dari QR scanner.
- Sistem mencari siswa berdasarkan token.
- Sistem menolak QR tidak dikenal.
- Sistem mencegah absensi duplikat.
- Sistem menentukan tepat waktu atau terlambat.

### Scan result

Sistem menampilkan:

- Foto siswa.
- Nama.
- Kelas.
- Jurusan.
- Tanggal dan waktu.
- Status absensi.

### Administration

- Admin dapat mengelola siswa.
- Admin dapat mengganti QR yang hilang.
- Admin dapat mengoreksi absensi.
- Setiap koreksi harus memiliki alasan.

## Non-functional requirements

- Hasil scan muncul maksimal dua detik.
- Tampilan dapat digunakan pada resolusi 1366×768.
- Data penting tidak hilang ketika halaman direfresh.
- Error harus dicatat di log.