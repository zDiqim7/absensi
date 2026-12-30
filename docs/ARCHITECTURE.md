# Architecture

## Stack

- Laravel (Blade + vanilla JS, tanpa build step frontend).
- MariaDB.
- CSS kustom sesuai `docs/UI_GUIDE.md` (asset statis di `public/`, tanpa Vite/npm).
- Package tambahan: `simplesoftwareio/simple-qrcode` untuk generate QR kartu.
  Ini satu-satunya pengecualian aturan "tanpa package baru" karena generate
  QR tidak dapat dibuat dengan Laravel bawaan.

## Hardware

- Kartu pelajar dengan QR code tercetak (bukan NFC/RFID, lihat `MVP.md`).
- USB QR scanner dalam mode HID keyboard.
- Komputer Windows di LAN sekolah.
- Display monitor 1366x768.

## Assumption

Scanner USB beroperasi sebagai HID keyboard: hasil decode dikirim sebagai
keystroke diakhiri Enter. Terminal juga dapat memakai kamera browser untuk
membaca QR kartu melalui `html5-qrcode`; kedua metode mengirim identifier yang
sama ke endpoint scan.

Kamera memerlukan izin pengguna dan secure context (HTTPS, atau localhost).
Saat terminal dibuka dari HP melalui jaringan LAN, server harus diakses lewat
HTTPS. Library kamera dimuat dari unpkg CDN, sehingga browser terminal perlu
koneksi internet untuk mengambil script tersebut.

## Deployment

Sistem berjalan di satu server di LAN sekolah. Terminal scanner dan area
admin diakses via browser.

- Halaman terminal dan endpoint scan TIDAK meminta login (kiosk, LAN only).
- Area admin meminta login (role: admin, petugas).

## Data model

- users: id, name, email, password, role (admin/petugas)
- majors: id, code, name
- classes: id, name, major_id
- students: id, student_number, name, photo_path, class_id, active
- cards: id, student_id, card_identifier, active, registered_at, disabled_at
- devices: id, name, location, active
- attendance_sessions: id, session_date, opens_at, closes_at, late_after_at, status (open/closed)
- attendance_records: id, student_id, card_id, attendance_date, scanned_at, status (present/late), device_id
  - Unique (student_id, attendance_date) untuk cegah absensi masuk ganda.
- attendance_corrections: id, attendance_record_id, old_status, new_status, reason, user_id

Sesi harian dibuat otomatis (lazy) oleh AttendanceSessionService dengan
waktu default dari `config/attendance.php`. Admin dapat menutup/membuka
kembali sesi hari berjalan.

## Scan flow

1. Siswa menunjukkan QR pada kartu pelajar ke scanner.
2. Scanner mengirim identifier sebagai keyboard input + Enter.
3. Halaman terminal menangkap identifier dari HID keyboard atau kamera browser.
4. Browser mengirim POST `/attendance/scan`.
5. AttendanceService memvalidasi kartu dan sesi absensi.
6. AttendanceService menentukan status tepat waktu/terlambat.
7. Data disimpan ke MariaDB.
8. Response JSON berisi identitas siswa dan hasil absensi.
9. Terminal menampilkan hasil selama empat detik.
10. Terminal kembali ke keadaan siap menerima kartu.

## Failure states

- Kartu belum terdaftar.
- Kartu dinonaktifkan.
- Absensi duplikat (kuning).
- Tidak ada sesi terbuka / sesi ditutup.
- Scan di luar jendela waktu sesi.
- Server tidak dapat dihubungi (terminal menampilkan error jaringan).
- Database bermasalah.
- Input reader tidak lengkap (timeout buffer).
