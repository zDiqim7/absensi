# AGENTS.md

baca folder agent/

## Project

Sistem absensi sekolah berbasis kartu QR menggunakan Laravel fullstack.

Sebelum membuat fitur baru, baca:

- `docs/PRD.md`
- `docs/ARCHITECTURE.md`
- `docs/UI_GUIDE.md`
- `docs/MVP.md`
- `docs/CONTEXT.md`

## Development rules

- Gunakan Laravel conventions.
- Simpan business logic di service class, bukan di Blade.
- Gunakan Form Request untuk validasi.
- Jangan melakukan query database langsung dari view.
- Gunakan migration untuk semua perubahan database.
- Jangan menambahkan package baru jika fitur dapat dibuat dengan Laravel bawaan.
- Jangan mengubah struktur database tanpa memperbarui `docs/ARCHITECTURE.md`.

## UI rules

- Ikuti `docs/UI_GUIDE.md`.
- Jangan menggunakan gradient dekoratif.
- Jangan membuat semua elemen menjadi rounded card.
- Gunakan warna hijau hanya untuk absensi berhasil.
- Gunakan warna merah untuk terlambat atau error.
- Prioritaskan keterbacaan pada layar scanner.

## Verification

Setelah melakukan perubahan:

1. Jalankan test yang relevan.
2. Jalankan formatter.
3. Periksa error log Laravel.
4. Jelaskan file yang diubah dan hasil pengujian.

## Structure database

Skema lengkap ada di `docs/ARCHITECTURE.md` bagian Data model.
Ringkasan: majors, classes, students, cards, devices,
attendance_sessions, attendance_records (unique student_id + attendance_date),
attendance_corrections, users (role admin/petugas).

## Assets

CSS dan JS adalah file statis di `public/css` dan `public/js`.
Tidak ada build step (tanpa Vite/npm).