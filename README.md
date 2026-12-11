# CMS Desa Kabupaten Sinjai

Sistem informasi portal resmi, transparansi anggaran, layanan surat mandiri, dan data mikro kependudukan desa berbasis Laravel 12 dan Filament v4.

## Fitur Utama

- **Profil dan Kelembagaan**: Sejarah, visi misi, karakteristik wilayah, direktori dusun beserta pengurus RW dan RT, aparatur desa dengan bagan organisasi, lembaga desa, potensi desa, dan capaian Indeks Desa multi-tahun.
- **Informasi Publik**: Berita, pengumuman, galeri foto dan video, halaman PPID Pelaksana, serta arsip dokumen dengan filter jenis, klasifikasi informasi, dan tahun.
- **Transparansi dan Statistik**: Realisasi APBDes terintegrasi Siskeudes, statistik indikator dan kependudukan per dusun dan tahun, Open Data, serta publikasi data.
- **Layanan dan Informasi Portal**: Pengajuan surat mandiri dengan pelacakan tiket, verifikasi tanda tangan elektronik, pengaduan warga, buku tamu, halaman kontak, tanya jawab, kebijakan privasi, peta situs, dan pencarian global.
- **Peta Spasial**: Peta interaktif batas dusun berbasis GeoJSON dan sebaran fasilitas umum.
- **Panel Admin**: Pengelolaan konten, data keluarga dan penduduk, sinkronisasi otomatis Kepala Dusun ke aparatur, log audit, serta pencadangan basis data.

## Prasyarat Sistem

- PHP 8.2 atau lebih baru
- Composer 2.x
- Node.js 20+ dan npm
- SQLite untuk pengembangan lokal, atau MySQL 8.0+ / MariaDB 10.6+

## Instalasi Lokal

```bash
composer setup
php artisan migrate:fresh --seed
composer dev
```

Pengujian otomatis:

```bash
composer test
```
