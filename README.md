# Absensi Sekolah

Sistem absensi sekolah berbasis web untuk mencatat kehadiran siswa melalui QR pada kartu pelajar.

Proyek ini menggunakan Laravel fullstack, Blade, vanilla JavaScript, dan CSS statis. Data dikembangkan dengan SQLite lokal. MariaDB dicatat sebagai target deployment pada dokumentasi arsitektur.

## Apa yang bisa dilakukan

- Login admin/petugas.
- Kelola siswa, kelas, jurusan, foto, dan status aktif.
- Terbitkan, cetak, ganti, atau nonaktifkan kartu QR siswa.
- Catat absensi masuk melalui terminal kiosk.
- Tentukan tepat waktu atau terlambat dari sesi harian.
- Cegah absensi ganda per siswa per tanggal.
- Pantau absensi harian dan siswa yang belum absen.
- Koreksi status absensi dengan alasan wajib.
- Export absensi ke CSV.
- Jalankan demo QR lokal untuk menguji scanner dan kamera.
- Baca log attendance hari ini pada halaman demo.

## Dual-Mode Opsi 2A

`/terminal` menerima satu identifier dari dua metode:

### Mode 1: USB HID

Scanner USB dalam mode keyboard mengirim identifier sebagai keystrokes, diakhiri Enter.

Alur:

1. Buka `/terminal`.
2. Fokus halaman terminal.
3. Pindai QR kartu.
4. Scanner mengirim identifier + Enter.
5. Browser POST identifier ke `/attendance/scan`.

### Mode 2: Kamera browser

`html5-qrcode` membaca QR melalui kamera perangkat.

Alur:

1. Buka `/terminal`.
2. Klik **Aktifkan kamera**.
3. Izinkan akses kamera.
4. Arahkan kamera ke QR kartu.
5. Browser POST decoded text ke `/attendance/scan`.

Kamera membutuhkan secure context:

- `localhost` aman.
- HTTPS aman.
- HTTP LAN biasa tidak memenuhi secure context browser.

Library camera saat ini dimuat dari vendor lokal `public/js/vendor/html5-qrcode.min.js`, dengan fallback CDN unpkg jika vendor gagal.

## Endpoint scan

Kedua mode mengirim JSON ke:

```text
POST /attendance/scan
```

Payload:

```json
{
  "identifier": "ABS-...",
  "device_id": 1
}
```

Backend:

1. Validasi `identifier` string required max 100.
2. Cari kartu berdasarkan `cards.card_identifier`.
3. Periksa kartu aktif dan siswa aktif.
4. Buat atau ambil sesi harian lazy.
5. Periksa sesi terbuka dan window waktu.
6. Periksa duplikat `(student_id, attendance_date)`.
7. Tentukan present atau late.
8. Simpan `attendance_records`.
9. Kembalikan JSON untuk terminal.

Identifier yang divalidasi adalah `cards.card_identifier`, bukan `student_number` dan bukan `cards.id`.

## Demo lokal

Demo lokal tersedia tanpa login:

- `/demo/qr-codes` — daftar QR kartu aktif/nonaktif dan Quick Test QR.
- `/demo/qr-codes/custom?value=...` — buat QR dari payload custom max 100 karakter.
- `/demo/logs` — lihat attendance_records hari ini dalam Asia/Jakarta.
- `/terminal` — test USB HID dan kamera.

`/terminal`, `/attendance/scan`, dan `/demo/*` tidak memiliki auth atau pembatasan LAN. Jangan buka endpoint tersebut ke jaringan publik.

Untuk demo QR:

1. Buka `/demo/qr-codes`.
2. Pilih QR kartu atau buat Quick Test.
3. Buka `/terminal`.
4. Gunakan USB HID atau kamera.
5. Cek hasil di `/demo/logs`.

## Waktu absensi

`config/attendance.php` saat ini hardcoded:

- Buka: `05:30`
- Terlambat setelah: `07:00`
- Tutup: `09:00`

Nilai ini tidak berasal dari `.env`.

`config/app.php` membaca `APP_TIMEZONE` dengan fallback `UTC`. Untuk operasi sekolah Jakarta, `.env` harus berisi:

```text
APP_TIMEZONE=Asia/Jakarta
```

Jika row `attendance_sessions` sudah ada untuk tanggal hari ini, config tidak menimpa row tersebut. Untuk menguji window berbeda, buat database lokal terpisah atau backup DB lalu ubah row sesi hari ini secara terkontrol.

## Setup lokal

Persyaratan:

- PHP `^8.3`
- Composer
- Laravel 13
- SQLite untuk development lokal

Langkah umum:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Catatan:

- Jika `.env.example` ada, jalankan `cp .env.example .env` sebelum `php artisan key:generate`.
- `.env.example` saat ini terhapus pada snapshot repository. Jika tidak ada, buat `.env` manual dari konfigurasi lokal.
- `.env` harus tetap ignored dan tidak ikut commit.
- `database/database.sqlite` ignored/local.
- Seeder membuat 12 siswa contoh, 12 kartu, 1 device, 3 jurusan, 3 kelas, dan 1 admin.
- Seeder tidak membuat attendance session.
- Admin seed: `admin@absensi.test` / `password`.
- Ganti password sebelum penggunaan nyata.

Jika SQLite belum dibuat:

```bash
touch database/database.sqlite
```

## Verifikasi status

Status proyek saat ini:

- Pre-release / eksperimen demo lokal.
- Belum ditujukan untuk deployment produksi.
- Kamera browser butuh localhost atau HTTPS.
- HTTP LAN biasa tidak memenuhi secure context.
- `/terminal` dan `/attendance/scan` tanpa auth/LAN middleware.
- Automated core scan tests belum tersedia.
- `docs/CONTEXT.md` masih menyebut Pest pass; klaim ini belum terbukti oleh `tests/`.
- `docs/ARCHITECTURE.md` masih menyebut MariaDB, sementara development `.env` menggunakan SQLite.
- `simplesoftwareio/simple-qrcode` generate SVG berhasil pada PHP 8.5, tetapi memunculkan deprecation warnings nullable parameter.

## Dokumentasi

- `docs/PRD.md` — kebutuhan produk.
- `docs/ARCHITECTURE.md` — stack, deployment, data model, scan flow.
- `docs/MVP.md` — batas MVP.
- `docs/UI_GUIDE.md` — aturan UI operational school.
- `docs/CONTEXT.md` — keputusan dan status proyek.
- `docs/AI_AGENT_HANDOFF.md` — handoff context untuk AI agent.
- `docs/audit/AUDIT_REPORT.md` — audit scanning/backend.
- `docs/audit/MVP_AND_REMEDIATION_PLAN.md` — prioritas remediation.
- `docs/audit/AUDIT_LOG.md` — trail audit.
- `docs/UI_AUDIT_REPORT.md` — audit frontend seluruh page.
- `docs/RELEASE_NOTES.md` — release notes verified state.
