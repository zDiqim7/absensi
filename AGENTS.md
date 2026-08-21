# AGENTS.md

## Project

Sistem absensi sekolah berbasis kartu QR menggunakan Laravel,
MySQL, Blade, Tailwind CSS, dan Alpine.js.

Sebelum membuat fitur baru, baca:

- `docs/PRD.md`
- `docs/ARCHITECTURE.md`
- `docs/UI_GUIDELINES.md`
- `docs/MVP.md`

## Development rules

- Gunakan Laravel conventions.
- Simpan business logic di service class, bukan di Blade.
- Gunakan Form Request untuk validasi.
- Jangan melakukan query database langsung dari view.
- Gunakan migration untuk semua perubahan database.
- Jangan menambahkan package baru jika fitur dapat dibuat dengan Laravel bawaan.
- Jangan mengubah struktur database tanpa memperbarui `docs/ARCHITECTURE.md`.

## UI rules

- Ikuti `docs/UI_GUIDELINES.md`.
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