# Portal Resmi Website Desa

Aplikasi CMS pemerintahan desa berbasis Laravel 12 dan Filament v4 untuk pengelolaan informasi publik, transparansi anggaran, layanan surat mandiri, dan data mikro kependudukan.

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
composer test       # Membersihkan cache konfigurasi dan menjalankan seluruh suite PHPUnit
./vendor/bin/pint   # Memformat kode PHP sesuai standar proyek
npm run build       # Mengompilasi aset frontend untuk produksi
```

Untuk menjalankan pengujian spesifik:

```bash
php artisan test --filter=StatisticDashboardTest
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

5. Atur cron job sesuai panduan pada [CRON.md](CRON.md). Untuk pembaruan multi-server, gunakan skrip [deploy.sh](deploy.sh) yang sudah disesuaikan dengan kredensial masing-masing server.

## Konfigurasi Lingkungan

Seluruh variabel lingkungan utama dan integrasi opsional tersedia pada [.env.example](.env.example), meliputi pengaturan basis data, backup Google Drive, notifikasi Telegram, dan TTE BSrE BSSN.

Untuk mengaktifkan TTE BSrE BSSN setelah variabel lingkungan terpasang, buka panel admin Filament pada menu **Pengaturan**, submenu **Surat dan TTE**.

## Dokumentasi Terkait

- [GEMINI.md](GEMINI.md) — Arsitektur aplikasi, konvensi kode, dan alur kerja pengembangan
- [AGENTS.md](AGENTS.md) — Struktur modul, standar pengujian, dan panduan kontribusi
- [DESIGN.md](DESIGN.md) — Sistem desain dan panduan antarmuka Tailwind CSS
- [CRON.md](CRON.md) — Konfigurasi cron job untuk shared hosting
- [CHANGELOG.md](CHANGELOG.md) — Catatan riwayat perubahan aplikasi
