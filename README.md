# CMS Desa Kabupaten Sinjai

Sistem informasi portal resmi, transparansi anggaran, layanan surat mandiri, dan data mikro kependudukan desa berbasis Laravel 12 dan Filament v4.

## Fitur Utama

- Publikasi profil desa, aparatur, lembaga, berita, pengumuman, galeri, dan arsip dokumen PPID
- Transparansi realisasi APBDes terintegrasi Siskeudes dan statistik kependudukan per dusun
- Layanan pengajuan surat mandiri warga, pelacakan tiket, dan verifikasi tanda tangan elektronik BSrE
- Peta spasial batas dusun berbasis GeoJSON serta panel admin Filament dengan pencadangan basis data

## Prasyarat Sistem

- PHP 8.2 atau lebih baru
- Composer 2
- Node.js 20 atau lebih baru dan npm
- SQLite untuk pengembangan lokal atau MySQL 8.0 maupun MariaDB 10.6 untuk produksi

## Langkah Instalasi

```bash
composer setup
php artisan migrate:fresh --seed
```

## Perintah Operasional Utama

```bash
# Jalankan server pengembangan lokal dan Vite secara bersamaan
composer dev

# Jalankan pengujian otomatis
composer test

# Kompilasi aset produksi
npm run build

# Sinkronkan data realisasi APBDes dari Siskeudes
php artisan siskeudes:sync
```
