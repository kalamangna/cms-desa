# CMS Desa Kabupaten Sinjai

Sistem informasi portal resmi, transparansi anggaran, layanan surat mandiri, dan data mikro kependudukan desa berbasis Laravel 12 dan Filament v4. Setiap instansi desa dijalankan pada basis kode yang sama dengan basis data terpisah.

## Prasyarat Sistem

- PHP 8.2 atau lebih baru dengan ekstensi `mbstring`, `openssl`, `pdo_mysql` atau `pdo_sqlite`, `gd`, `zip`, dan `curl`
- Composer 2.x
- Node.js 20+ dan npm
- MySQL 8.0+ atau MariaDB 10.6+ untuk produksi, atau SQLite untuk pengembangan lokal

## Instalasi Lokal

```bash
composer setup
php artisan migrate:fresh --seed
```

Jalankan server pengembangan:

```bash
composer dev
```

## Perintah Operasional Utama

- `composer dev` — Menjalankan server lokal, antrean pekerjaan, pemantau log, dan Vite secara bersamaan.
- `composer test` — Membersihkan cache konfigurasi dan menjalankan seluruh pengujian PHPUnit.
- `./vendor/bin/pint` — Memformat kode PHP sesuai standar proyek.
- `npm run build` — Mengompilasi aset frontend untuk produksi.
- `php artisan backup:run --only-db` — Mencadangkan basis data ke penyimpanan lokal dan Google Drive.
- `php artisan schedule:run` — Menjalankan jadwal otomatis antrean pekerjaan, backup harian, dan pemangkasan data berkala.

## Konfigurasi Lingkungan Penting

Salin `.env.example` ke `.env` dan sesuaikan variabel berikut pada lingkungan produksi:

- `APP_ENV=production` dan `APP_DEBUG=false`
- `DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`
- `TELEGRAM_BOT_TOKEN` dan `TELEGRAM_CHAT_ID` untuk notifikasi sistem dan laporan backup
- `GOOGLE_DRIVE_CLIENT_ID`, `GOOGLE_DRIVE_CLIENT_SECRET`, `GOOGLE_DRIVE_REFRESH_TOKEN`, dan `GOOGLE_DRIVE_FOLDER` untuk backup Google Drive
- `MONITORING_API_KEY` untuk otorisasi endpoint telemetri ke portal monitoring terpusat

Panduan konfigurasi lanjutan tersedia pada [GEMINI.md](GEMINI.md) dan [DESIGN.md](DESIGN.md).
