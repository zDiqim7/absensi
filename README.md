# Absensi Sekolah

Sistem absensi sekolah berbasis web menggunakan scan QR code pada kartu
pelajar. Dibangun dengan Laravel fullstack (Blade + vanilla JS).

## Menjalankan

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Buka `http://localhost:8000` untuk area admin,
`http://localhost:8000/terminal` untuk halaman scanner.

Akun seed default: `admin@absensi.test` / `password` (ubah di production).

## Dokumentasi

- `docs/PRD.md` - kebutuhan produk
- `docs/ARCHITECTURE.md` - desain teknis dan skema database
- `docs/MVP.md` - batasan scope
- `docs/UI_GUIDE.md` - aturan desain
- `docs/CONTEXT.md` - keputusan dan status proyek
