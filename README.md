# Website Desa

Aplikasi CMS pemerintahan desa berbasis Laravel 12 dan Filament v4 untuk pengelolaan informasi publik, transparansi anggaran, layanan surat mandiri, dan data mikro kependudukan.

## Fitur

- **Data Mikro dan Statistik**: Pengelolaan hierarki wilayah dusun, keluarga, dan penduduk serta visualisasi grafik statistik kependudukan dan ekspor laporan.
- **Manajemen Konten dan Profil**: Pengelolaan berita dengan kompresi gambar otomatis, pengumuman, galeri, infografis, aparatur desa, dan lembaga kemasyarakatan.
- **Peta Spasial GIS**: Pemetaan batas wilayah dusun dan titik sebaran fasilitas umum berbasis Leaflet.js.
- **Transparansi dan Repositori Publik**: Publikasi realisasi APBDes terintegrasi Siskeudes, dokumen publik, terbitan desa, dataset terbuka, dan potensi desa.
- **Layanan Mandiri dan Interaksi Warga**: Permohonan surat berbasis NIK dengan pelacakan tiket, tanda tangan elektronik BSrE BSSN, pengaduan online, dan buku tamu.
- **Konfigurasi dan Cadangan**: Pengaturan identitas, tema warna, SEO, hak akses berbasis peran, notifikasi Telegram, serta backup harian otomatis ke lokal dan Google Drive.

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi standar Laravel dan GD
- Composer
- Node.js dan NPM
- Basis data MySQL, MariaDB, PostgreSQL, SQLite, atau SQL Server

## Instalasi Lokal

1. Clone repositori dan masuk ke direktori proyek:
   ```bash
   git clone https://github.com/kalamangna/cms-desa.git
   cd cms-desa
   ```

2. Jalankan skrip setup awal untuk memasang dependensi, menyalin `.env`, membuat `APP_KEY`, menjalankan migrasi, dan membangun aset frontend:
   ```bash
   composer setup
   ```

3. Sesuaikan konfigurasi basis data pada `.env`, lalu isi data awal jika diperlukan:
   ```bash
   php artisan migrate:fresh --seed
   ```

## Perintah Operasional

```bash
composer dev        # Menjalankan server lokal, queue listener, log, dan Vite secara bersamaan
./vendor/bin/pint   # Memformat kode PHP sesuai standar proyek
npm run build       # Mengompilasi aset frontend untuk produksi
```

## Deployment Produksi

Langkah ringkas untuk lingkungan shared hosting atau cPanel:

1. Clone repositori, pasang dependensi produksi, dan siapkan `.env`:
   ```bash
   composer install --no-dev --optimize-autoloader
   cp .env.example .env
   php artisan key:generate
   ```

2. Jalankan migrasi basis data dan optimasi cache:
   ```bash
   php artisan migrate --force
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   ```

3. Arahkan `public_html` ke direktori `public` milik aplikasi:
   ```bash
   ln -s cms-desa/public public_html
   ```

4. Jika fungsi `symlink` dinonaktifkan pada server, login ke panel admin sebagai `super_admin` lalu akses `/init` melalui browser untuk menyalin aset media secara fisik ke folder publik.

5. Atur cron job setiap menit pada server untuk menjalankan penjadwalan sistem:
   ```bash
   /path/ke/php /path/ke/cms-desa/artisan schedule:run
   ```

## Konfigurasi Lingkungan

Seluruh variabel lingkungan utama dan integrasi opsional tersedia pada [.env.example](.env.example), meliputi pengaturan basis data, backup Google Drive, notifikasi Telegram, TTE BSrE BSSN, dan Siskeudes Monitoring API.

Untuk mengaktifkan TTE BSrE BSSN setelah variabel lingkungan terpasang, buka panel admin Filament pada menu **Pengaturan**, submenu **Surat dan TTE**. Untuk mengaktifkan sinkronisasi otomatis APBDes Siskeudes, buka menu **Pengaturan**, tab **Integrasi Siskeudes**, isi **Kode Desa Siskeudes**, lalu uji koneksi sebelum mengaktifkan jadwal sinkronisasi.

## Dokumentasi Terkait

- [GEMINI.md](GEMINI.md) — Arsitektur aplikasi, konvensi kode, dan alur kerja pengembangan
- [DESIGN.md](DESIGN.md) — Sistem desain dan panduan antarmuka Tailwind CSS
- [CHANGELOG.md](CHANGELOG.md) — Catatan riwayat perubahan aplikasi
