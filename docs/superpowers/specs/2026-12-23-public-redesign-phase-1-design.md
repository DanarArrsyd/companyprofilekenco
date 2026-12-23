# Redesign Website Publik, Tahap 1: Fondasi dan Galeri Sertifikasi

Status: disetujui Danar, 2026-12-23

## Tujuan

Semua menu publik terasa satu keluarga, tapi tiap menu punya karakter sendiri seperti astra.co.id, dengan rasa lega dan premium ala Apple. Asumsi alasannya: calon pelanggan otomotif harus cepat percaya pada Kenco.

Tahap 1 menetapkan aturan bersama dan membuktikannya di halaman Sertifikasi. Danar menilai hasilnya di staging sebelum gaya ini dipakai di menu lain.

## Kondisi sekarang

- Judul halaman punya 5 ukuran (40 sampai 76 px di layar 1440). Kapabilitas memakai Montserrat, menu lain Inter.
- Breadcrumb hanya ada di Sertifikasi, Berita, dan Kontak.
- Sertifikat tampil kecil (maksimal 18rem) di dalam kotak, kalah dominan dari label dan tabel data.
- Pratinjau PDF digambar pada skala tetap 1,2, sehingga buram saat dibesarkan di layar retina.

## Yang dikerjakan

### 1. Font judul

- Semua h1, h2, dan h3 di website publik memakai Montserrat. Teks isi tetap Inter.
- Judul Caveat ("Siapa Kami", "What is??") tidak berubah.
- Montserrat bobot 600 ditambahkan ke pemuatan font, karena h3 memakainya.
- Admin tidak berubah.

### 2. Pembuka halaman (`PageIntro`)

Satu komponen untuk semua menu tanpa foto hero:

```
Beranda > Sertifikasi

Sertifikasi                       (h1, ukuran text-h1)
Satu kalimat pengantar.           (text-body-lg, maks. 42rem)
```

- Posisi, jarak, dan ukuran selalu sama. Ada dua perataan: kiri (bawaan) dan tengah.
- Label kecil huruf kapital di atas judul dihapus; breadcrumb menggantikan fungsinya.
- Dipakai di tahap ini: Sertifikasi (tengah), Produk, Mutu, dan Karier (kiri).
- Kapabilitas, Berita, dan Kontak menyusul di tahapnya. Beranda dan Perusahaan tetap memakai foto hero.

### 3. Aturan bentuk

- Kartu dan foto: `rounded-lg`, garis tipis atau tanpa garis, tanpa bayangan tebal.
- Tombol teks: radius 6 px (komponen `Button`). Bulat penuh hanya untuk tombol ikon.
- Gerakan: animasi scroll yang ada dipertahankan. Tidak ada library baru.
- Aturan ini ditulis ke `DESIGN.md`.

### 4. Galeri Sertifikasi: etalase geser

```
              Beranda > Sertifikasi
                  Sertifikasi
           Diakui, diaudit, dan dijaga.

   ┌────┐   ┌──────┐   ┌────────┐   ┌──────┐   ┌────┐
   │    │   │      │   │  ISO   │   │      │   │    │
   │    │   │      │   │  9001  │   │      │   │    │
   └────┘   └──────┘   │        │   └──────┘   └────┘
                       └────────┘
                     ISO 9001:2015
              Americo Quality Standards
            Berlaku sampai 3 Juni 2028

                     <  1 / 5  >
```

- Sertifikat di tengah paling besar; tetangganya lebih kecil dan redup.
- Geser dengan jari, trackpad, tombol panah, atau panah keyboard. Tidak berputar otomatis dan tidak mengulang dari awal.
- Klik sertifikat tengah membuka tampilan besar. Klik tetangga membawanya ke tengah.
- Keterangan di bawah mengikuti sertifikat di tengah: nama, penerbit, nomor, tanggal terbit, dan masa berlaku.
- Tampilan besar memuat sertifikat setajam layar pengunjung, tombol "Buka PDF" (tab baru) bila ada dokumen, dan tombol tutup. Tombol Esc juga menutup.

| Isi CMS | Tampilan |
|---|---|
| 0 | Pesan kosong yang rapi, di tengah |
| 1 | Satu sertifikat besar di tengah, tanpa panah dan hitungan |
| 2 sampai 6 | Etalase geser |
| 7 atau lebih | Dinding galeri: 4 kolom desktop, 3 tablet, 2 HP |

- Urutan mengikuti CMS. Yang kedaluwarsa pindah ke belakang dan diberi label "Kedaluwarsa".
- Bila PDF gagal dimuat, tampil gambar sertifikat. Bila gambar juga tidak ada, tampil lembar bertuliskan nama dan penerbit.
- `prefers-reduced-motion`: perpindahan langsung tanpa animasi.

## Yang tidak dikerjakan

- Data, URL, dan cara input di CMS tidak berubah. Tidak ada migrasi.
- Isi menu selain Sertifikasi tidak dirombak di tahap ini.
- Tidak ada menu Galeri baru dan tidak ada foto stok.

## Yang harus dihindari

- Kesan template atau terlalu ramai. Sertifikat tetap bintangnya.
- Kehilangan ciri Kenco: navy, menu geser, footer maskot, roda nilai, sobekan kertas Visi Misi.
- Halaman menjadi berat. PDF hanya dimuat saat mendekati layar, seperti sekarang.

## Pendekatan

Cara pengerjaan redesign keseluruhan:

1. **Bertahap (dipilih Danar):** fondasi dan Sertifikasi dulu, lalu tiap kelompok menu menjadi PR sendiri. Menu lama dan baru tayang bersamaan untuk sementara.
2. Sekaligus dalam satu rilis: hasil baru terlihat di akhir, mahal bila arahnya meleset.
3. Per halaman tanpa aturan bersama: cepat, tapi kembali tidak seragam.

Gaya galeri:

1. **A, etalase geser (dipilih Danar):** paling dekat ke rasa Apple dan tetap bagus dengan satu sertifikat.
2. B, dinding galeri: kosong bila hanya satu. Dipakai otomatis mulai 7 sertifikat.
3. C, sorotan dengan rak berlatar navy: menempel ke footer yang juga navy.

## Keputusan teknis (usulan)

- Geseran memakai scroll-snap bawaan browser, bukan library.
- Logika murni (urutan, pemilihan tampilan, indeks aktif) dipisah ke `resources/js/lib/certificate-gallery.ts` agar bisa diuji.
- `PdfPagePreview` menggambar sesuai lebar wadah dikali kerapatan layar, dibatasi 2x.
- Teks baru masuk `lang/id.json`; ukuran memakai rem dan warna dari palet `DESIGN.md`.

## Selesai bila

- Keempat menu memakai `PageIntro`, dan semua judul publik memakai Montserrat.
- Galeri benar untuk 0, 1, 5, dan 8 sertifikat, dalam Bahasa Indonesia dan Inggris.
- Bisa dipakai penuh dengan keyboard, dan pembaca layar mengumumkan sertifikat aktif.
- Tidak ada geser horizontal pada halaman di 1440x780, 1366x625, 768, dan 390 px.
- Test PHP, test JS, TypeScript, Pint, dan build lolos.
- Danar menyetujui tampilannya di staging.

## Tahap berikutnya

Masing-masing mendapat dokumen desain sendiri.

2. Kapabilitas dan Fasilitas
3. Beranda dan Perusahaan
4. Mutu, Berita, Produk, Karier, dan Kontak, termasuk tampilan kosong
