# Absensi Sekolah

Sistem absensi sekolah berbasis web menggunakan scan QR code pada kartu
pelajar. Dibangun dengan Laravel fullstack (Blade + vanilla JS).


Buka `http://localhost:8000` untuk area admin,
`http://localhost:8000/terminal` untuk halaman scanner.

Akun seed default: `admin@absensi.test` / `password` (ubah di production).

Halaman terminal menerima scanner USB HID maupun kamera browser. Klik
**Aktifkan kamera** dan izinkan akses kamera. Untuk membuka kamera dari HP
melalui jaringan LAN, gunakan HTTPS; browser hanya mengizinkan akses kamera
pada secure context (localhost atau HTTPS). Script `html5-qrcode` dimuat dari
unpkg CDN, sehingga terminal memerlukan koneksi internet.

## Dokumentasi

- `docs/PRD.md` - kebutuhan produk
- `docs/ARCHITECTURE.md` - desain teknis dan skema database
- `docs/MVP.md` - batasan scope
- `docs/UI_GUIDE.md` - aturan desain
- `docs/CONTEXT.md` - keputusan dan status proyek

## Mode demo QR

Mode 1, USB HID: sambungkan scanner USB dalam mode keyboard, buka `/terminal`,
fokus halaman, pindai QR, lalu tekan Enter. Scanner harus mengirim identifier
dan Enter. Jangan tekan Ctrl/Alt saat scan.

Mode 2, kamera: buka `/terminal` dari `localhost` atau HTTPS, klik
**Aktifkan kamera**, izinkan akses kamera. Untuk HP lewat LAN, gunakan HTTPS.
Buka `/demo/qr-codes` untuk daftar QR kartu dan Quick Test QR. QR dibuat SVG
hitam-putih; gunakan perbesar untuk arahkan webcam.

Hasil scan cek di `/demo/logs`. Tabel menampilkan record hari ini berdasarkan
Asia/Jakarta. Jika belum ada record, halaman menyatakan belum ada.

`/terminal`, `/attendance/scan`, dan `/demo/*` tanpa auth, khusus demo lokal.
Jangan buka endpoint ini ke jaringan publik.

Untuk tes tepat waktu, terlambat, duplikat di luar jam `05:30-09:00` WIB,
gunakan sesi baru pada tanggal hari ini dengan waktu yang diinginkan melalui
database atau tinker. Jangan mengubah `config/attendance.php` saja: jika sudah
ada row `attendance_sessions` untuk tanggal hari ini, config tidak otomatis
menimpa row tersebut. Untuk tes aman, buat database lokal terpisah atau
backup DB lalu ubah row sesi hari ini secara terkontrol. Pulihkan backup setelah
tes. Duplikat diuji dengan scan kartu yang sama pada hari yang sama.
