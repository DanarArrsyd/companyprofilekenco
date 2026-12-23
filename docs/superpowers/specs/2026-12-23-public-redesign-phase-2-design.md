# Redesign Website Publik, Tahap 2: Kapabilitas dan Fasilitas

Status: menunggu persetujuan Danar, 2026-12-23
Lanjutan dari: `2026-12-23-public-redesign-phase-1-design.md` (aturan bersama tetap berlaku)

## Tujuan

Calon pelanggan langsung melihat proses dan mesin asli Kenco. Karakter menu ini: foto besar dan sedikit teks, satu proses satu layar.

## Kondisi sekarang

- `/capabilities` memakai empat kartu yang sama persis dengan bagian di Beranda.
- Halaman detail memakai susunan dua kolom biasa. Langkah proses dan data mesin tampil kecil.
- Fabrikasi dan Pengelasan belum punya deskripsi, langkah, dan mesin, sehingga halamannya nyaris kosong dan buntu.
- Fasilitas (`/company#facilities`) menutupi foto pabrik dengan kotak navy berisi tabel kecil.
- Keempat foto proses berukuran 1080x1920 (potret). Foto pabrik 2000x1500 (lanskap).

## Dampak foto potret

Foto potret yang ditarik selebar layar desktop hanya menampilkan sepertiga gambarnya dan menjadi buram. Pada Rekayasa, mata bornya hampir hilang. Karena itu gaya A disesuaikan: panel tetap selebar dan setinggi satu layar, tetapi di desktop foto mengisi sisi kanan dan melebur ke latar navy. Di HP, foto potret memenuhi layar.

## Yang dikerjakan

### 1. Halaman Kapabilitas (`/capabilities`)

```
Beranda > Kapabilitas
Kapabilitas Manufaktur                 (PageIntro, rata kiri)
Kalimat pengantar yang sudah ada.

┌──────────────────────────────────────────────┐
│                           ░▒▓████████████████│
│  Produksi                 ░▒▓██ foto asli ███│
│  Stamping                 ░▒▓████████████████│
│  Ringkasan singkat.       ░▒▓████████████████│
│  Lihat proses             ░▒▓████████████████│
└──────────────────────────────────────────────┘
  lalu Rekayasa, Fabrikasi, Pengelasan
```

- Satu panel per kapabilitas yang published, urutan mengikuti CMS. Panel menempel tanpa jarak.
- Desktop (1024 px ke atas): foto 58% lebar di sisi kanan, tinggi panel 85% layar. Foto selalu di kanan, tidak selang-seling.
- Tablet dan HP: foto memenuhi panel, gradasi navy di bawah, teks di atas gradasi, tinggi 80% layar.
- Seluruh panel bisa diklik; "Lihat proses" menjadi petunjuk yang terlihat.
- Saat disorot kursor, foto membesar sedikit. Tidak ada animasi yang mengunci scroll.
- Setelah panel terakhir ada ruang putih sebelum footer, supaya navy tidak menyatu dengan footer.
- Tanpa foto: panel navy polos dengan teks. Tanpa ringkasan: hanya nama. Belum ada kapabilitas: pesan kosong yang sudah ada.

### 2. Halaman detail (`/capabilities/{slug}`)

Dari atas ke bawah. Bagian tanpa isi tidak ditampilkan.

1. **Pembuka:** panel yang sama dengan halaman daftar, dengan breadcrumb, nama (h1), dan ringkasan. Pengunjung merasa masuk ke panel yang diklik.
2. **Deskripsi:** satu paragraf besar, maksimal 42rem.
3. **Proses:** langkah bernomor berjajar di desktop (maksimal 4 per baris), menurun di HP.
4. **Peralatan:** jumlah unit sebagai angka besar, lalu nama mesin, merek/model, dan kapasitas. Contoh: **22** unit, Production Stamping, 80 - 300 Ton.
5. **Proses lainnya:** tautan ke kapabilitas lain. Ini tambahan dari gw, supaya halaman yang isinya tipis tidak buntu.

- Mesin tanpa jumlah: nama mesin menjadi teks utamanya, tanpa angka karangan.
- Pratinjau draft di admin tetap berfungsi, termasuk pita peringatannya.

### 3. Fasilitas (`/company#facilities`)

- Foto pabrik utuh selebar kolom konten dengan rasio 16:9, tidak lagi tertutup kotak.
- Di bawah foto: nama, lokasi, dan deskripsi di kiri; mesin dengan gaya angka besar yang sama di kanan (22 / 4 / 3).
- Lebih dari satu fasilitas: disusun ke bawah dengan pola yang sama.

## Yang tidak dikerjakan

- Data, URL, input CMS, dan SEO tidak berubah. Tidak ada migrasi dan tidak ada library baru.
- Beranda tetap memakai empat kartu dan kotak fasilitas yang sekarang; dibahas di tahap 3.
- Tidak ada galeri geser untuk Fasilitas, karena hanya ada satu foto pabrik dan mesin belum punya foto.
- Teks CMS tidak gw ubah.

## Yang harus dihindari

- Kembali ke susunan selang-seling lama yang sudah pernah diganti.
- Foto buram atau terpotong di bagian penting.
- Halaman berat: hanya foto panel pertama yang dimuat langsung, sisanya saat mendekati layar.

## Pendekatan

Gaya halaman:

1. **A, satu proses satu layar (dipilih Danar).**
2. B, empat kartu dirapikan: aman, tapi sama dengan Beranda.

Cara menampilkan foto potret pada gaya A:

1. **Foto melebur ke navy (usulan):** memakai foto yang ada, tetap tajam, subjek terlihat.
2. Foto selebar layar penuh: perlu foto lanskap baru, minimal 2000 px, untuk keempat proses.

## Keputusan teknis (usulan)

- `CapabilityPanel` dipakai halaman daftar dan pembuka detail. `MachineFigures` dipakai halaman detail dan Fasilitas.
- `CapabilityShowcase` dan `FacilityFeature` tetap ada untuk Beranda.
- Titik fokus foto diatur sekitar 32% dari atas; cocok untuk keempat foto sekarang. Foto baru dengan subjek di bagian bawah bisa terpotong.
- Controller detail menambah daftar kapabilitas lain yang published (nama dan slug saja).
- Tinggi panel memakai `svh` dengan batas minimum dalam rem, supaya teks panjang tidak terpotong.
- Teks baru masuk `lang/id.json`; ukuran memakai rem dan warna dari palet `DESIGN.md`.

## Selesai bila

- Halaman daftar benar untuk 0, 1, dan 4 kapabilitas, dengan dan tanpa foto.
- Halaman detail benar untuk isi lengkap (Stamping) dan isi tipis (Fabrikasi), dalam Bahasa Indonesia dan Inggris.
- "Proses lainnya" tidak memuat draft maupun kapabilitas yang sedang dibuka (ada test).
- Kontras teks di atas foto memenuhi WCAG AA; semua panel bisa dibuka dengan keyboard.
- Tidak ada geser horizontal di 1440x780, 1366x625, 768, dan 390 px.
- Test PHP, test JS, TypeScript, Pint, dan build lolos.
- Danar menyetujui tampilannya di staging.
