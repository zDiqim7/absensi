# UI Guidelines — High-Contrast Utilitarian Neo-Brutalism

## 1. Design Direction

Tampilan harus terasa seperti **alat operasional fisik yang tegas, cepat, dan berkarakter**:
kontras tinggi, geometri tajam, mudah dibaca dari jarak beberapa meter, dan responsif saat berinteraksi.

- Bukan landing page SaaS generik.
- Bukan dashboard pastel / rounded-card serba abu-abu.
- Bukan dekorasi kosong (tanpa gradien, blur, atau glassmorphism).

Gunakan **light high-contrast** sebagai default kiosk `/terminal` (tahan silau di gerbang sekolah).
Varian **dark charcoal** boleh dipakai untuk panel admin/indoor jika diminta, tetapi **frame QR code wajib selalu `#FFFFFF` murni**.

## 2. Design Tokens (Wajib Dipakai, Jangan Menebak)

### Surface & Border (Light Default)
- `--bg-canvas`: `#F4F4F0` (latar belakang halaman, memisahkan panel putih)
- `--bg-surface`: `#FFFFFF` (panel utama, baris tabel, modal, dan **wajib** untuk container QR)
- `--ink`: `#0B0D10` (teks utama, ikon, dan seluruh border struktural)
- `--ink-muted`: `#3F4652` (label sekunder, tidak boleh terlalu pucat)

### Optional Dark Surface (Non-QR / Indoor Mode)
- `--bg-canvas-dark`: `#0B0D10`
- `--bg-surface-dark`: `#161A20`
- `--ink-dark`: `#F4F4F0` (border dan teks utama)

### Brand & Accent Palette
- `--accent-primary`: `#3B82F6` (aksi utama, fokus aktif, mode siap scan)
- `--accent-primary-soft`: `#D4E7FE` (highlight ringan / row aktif / badge netral)
- `--accent-secondary`: `#F472B6` (hanya penanda utilitas/label non-status di luar layar hasil scan)

### Status Palette (Wajib Kontras + Ikon + Teks)
Selalu gunakan teks `--ink` (`#0B0D10`) di atas blok status terang agar rasio kontras tinggi:
- **Sukses / Tepat waktu:** `#22C55E` (latar tint: `#DCFCE7`)
- **Terlambat / Error:** `#EF4444` (latar tint: `#FEE2E2`)
- **Duplikat / Perhatian:** `#FACC15` (latar tint: `#FEF9C3`)
- **Netral / Ready / Idle:** `#FFFFFF` atau `#D4E7FE` dengan border `#0B0D10`

> **Aturan tabrakan warna:** Jangan pakai `#FACC15` (kuning) sebagai warna dominan atau banner *ready* di `/terminal`. Kuning dikhususkan untuk status duplikat/perhatian agar terbaca instan dari jarak jauh.

### Geometry, Border & Shadow
- `--radius`: `0px` (tajam di semua tombol, input, badge, modal, tabel, panel).
- `--border-thin`: `2px solid #0B0D10` (input, tabel, elemen sekunder).
- `--border-thick`: `3px solid #0B0D10` (tombol utama, banner status hasil scan, modal, kartu QR).
- `--shadow-sm`: `3px 3px 0 #0B0D10` (tombol, badge aktif, input fokus).
- `--shadow-md`: `6px 6px 0 #0B0D10` (panel utama, modal fokus QR, banner hasil scan).
- Dilarang memakai `blur` pada `box-shadow`.

### Typography
- Display / Judul / Status hasil scan: sans-serif geometris tebal (`Space Grotesk`, `Plus Jakarta Sans`, atau fallback system geometric bold; weight `700–800`, letter-spacing `-0.02em`).
- Body / UI / Tabel: sans-serif bersih (`Inter`, `Plus Jakarta Sans`, atau system sans; weight `500–600`).
- **Wajib Monospace** (`JetBrains Mono`, `ui-monospace`, `monospace`) untuk:
  - Jam & timestamp absen (`tabular-nums`)
  - Kode identifier kartu (`ABS-...`)
  - Nomor induk siswa (`student_number`) dan kode HTTP/status teknis.

### Spacing & Sizing
- Skala dasar `4px` (`8 / 12 / 16 / 24 / 32 / 48`).
- Tinggi tombol & input standar: `44px` (target klik/sentuh mantap, bukan mepet).
- Padding panel utama minimal `20px–24px`.

## 3. Ikon & Aset

- **Tanpa emoji sebagai ikon.**
- Gunakan **inline SVG crisp** (`stroke-width: 2.25`–`2.5`, `stroke-linecap: square`, `stroke-linejoin: miter`) agar tetap selaras dengan estetika tajam dan tidak menambah Vite/npm build step.

## 4. Motion & Tactile Feedback

- **Press feedback (tombol):** geser fisik `transform: translate(2px, 2px)` dengan shadow mengecil/hilang (`0px`) saat `:active` — terasa seperti tombol mekanis, bukan efek fade lemah.
- **Hover:** angkat ringan atau pindah aksen warna solid secara instan (`100ms–120ms cubic-bezier(0.2, 0, 0, 1)`).
- **Pergantian state hasil scan (`/terminal`):** snap tegas (`120ms–180ms`), tanpa animasi memantul berlebihan atau transisi lambat.
- Hormati `@media (prefers-reduced-motion: reduce)`.

## 5. Layout Per Layar

### Terminal Kiosk (`/terminal`)
- Optimalkan untuk `1366×768` tanpa scrollbar vertikal utama.
- **Hierarki visual jelas:** header bar tipis (nama sistem, jam monospace besar `tabular-nums`, badge status kamera + link kecil Demo QR / Log) → zona utama instruksi scan & area kamera/hasil → strip ringkas info terakhir/petunjuk USB HID.
- Instruksi scan & status hasil harus terbaca jelas dari jarak **3 meter**.
- Foto siswa (jika tersedia) dibingkai kotak tajam `border-thick` agar mudah diverifikasi petugas.
- Blok hasil scan memakai blok warna status solid + ikon SVG besar + label status huruf kapital + detail siswa/jam monospace.
- Kembali otomatis ke keadaan siap scan setelah **4 detik**.
- Error `419`, `422` (domain vs validasi), `5xx`, dan offline tampil dengan label jujur yang mudah dibedakan.

### Generator QR (`/demo/qr-codes`)
- Grid kartu QR tajam (`0px` radius, `border-thick`, `--shadow-sm`), pencarian & tombol Print jelas di atas.
- Area `<svg>` QR wajib di kotak `#FFFFFF` murni dengan quiet zone lebar (minimal 4 modul).
- Mode fokus/perbesar QR tampil sebagai modal tajam (`--shadow-md`) di atas backdrop solid gelap semi-transparan (tanpa blur kaca).
- `@media print`: hapus shadow offset dan sembunyikan kontrol navigasi/filter/tombol; pertahankan border hitam tipis agar hemat tinta dan rapi digunting.

### Log & Tabel Admin (`/demo/logs` & dashboard admin)
- Sidebar maksimal `240px` dengan border kanan `3px solid #0B0D10`.
- Prioritaskan tabel bergaris tegas dan filter cepat dibanding grafik dekoratif.
- Maksimal 4 blok summary metrik di atas tabel.
- Tombol destructive (hapus/nonaktifkan) memakai `#EF4444` dan wajib ada langkah konfirmasi.
- Empty state selalu menampilkan pesan jelas + satu tombol/tautan tindakan berikutnya.

## 6. Hard Rules (Anti-Slop)

- **No** gradient, glassmorphism, atau neon glow.
- **No** blurry drop shadows (`box-shadow: 0 4px 12px rgba(...)`).
- **No** border abu-abu tipis pudar atau `rounded-xl`/`rounded-full` untuk panel/tombol.
- **No** membungkus setiap baris teks ke dalam card berlapis-lapis (card nesting).
- **No** teks marketing kosong.