# Checklist Instalasi Website Desa Baru (CMS Desa)

Gunakan daftar periksa ini setiap kali menyiapkan situs desa baru berbasis `cms-desa` di shared hosting (Hostinger atau cPanel).

## 1. Persiapan Server dan Data Desa

- [ ] Aktifkan domain desa dan SSL HTTPS di panel hosting.
- [ ] Pastikan PHP 8.2 atau lebih baru aktif (sesuai lingkungan Hostinger, gunakan `/opt/alt/php83/usr/bin/php`), beserta ekstensi standar Laravel, `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `pdo_mysql`, `xml`, dan `zip`.
- [ ] Buat basis data MySQL 8.0 atau MariaDB 10.6 beserta pengguna khusus dengan hak akses terbatas pada basis data desa tersebut.
- [ ] Pasang SSH key untuk akses deployment otomatis dan catat port, user, host, serta path direktori aplikasi.
- [ ] Kumpulkan data resmi desa sebelum mengisi panel admin:
  - Nama resmi desa, kecamatan, kabupaten/kota, dan provinsi.
  - Alamat kantor desa (cukup jalan dan dusun). Titik koordinat `latitude, longitude` disiapkan hanya jika desa belum tercatat di `database/data/village_profiles.json` (saat ini `26/67` desa sudah terisi).
  - Topografi wilayah hanya jika desa berada di Kecamatan Sinjai Timur atau Sinjai Selatan (`45/67` desa lain sudah terisi otomatis).
  - Daftar dusun (nama, kepala dusun, serta jumlah RW dan RT).
  - Kode pos (`67/67`) dan GeoJSON batas wilayah desa (`67/67`) sudah tersedia di `database/data/village_profiles.json` dan terisi otomatis.
  - Email resmi desa, nomor telepon/WhatsApp, dan tautan media sosial yang masih aktif.
  - Kode desa Siskeudes (`67/67`) sudah tersedia di `database/data/village_profiles.json` dan dipakai otomatis; `SISKEUDES_KD_DESA` di `.env` hanya diperlukan untuk menimpa nilai bawaan.
  - Data Kepala Desa, masa jabatan, dan NIK Kepala Desa yang terdaftar di BSrE (jika fitur TTE diaktifkan).
  - Nomor dan berkas PDF SK Tim PPID Desa (maksimal 5 MB).

## 2. Pemasangan Kode dan Konfigurasi `.env`

- [ ] Clone repositori `cms-desa` (`main`) ke folder aplikasi di server (aset `public/build` sudah dilacak di Git sehingga tidak perlu menjalankan `npm run build` di server).
- [ ] Arahkan document root domain ke folder `public/` aplikasi (atau sesuaikan struktur hosting tanpa mengekspos `.env`, `storage/`, dan `vendor/`).
- [ ] Jalankan pemasangan dependensi produksi:
  ```bash
  /opt/alt/php83/usr/bin/php "$(command -v composer || echo /usr/local/bin/composer)" install --no-dev --optimize-autoloader --no-interaction
  ```
- [ ] Salin `.env.example` menjadi `.env`, lalu isi seluruh variabel produksi di bawah (tanpa menyimpannya ke Git):

  **Aplikasi & Keamanan**
  - [ ] `APP_NAME="Website Desa <Nama Desa>"`
  - [ ] `APP_ENV=production`
  - [ ] `APP_KEY=` *(diisi otomatis lewat `php artisan key:generate`)*
  - [ ] `APP_DEBUG=false`
  - [ ] `APP_URL=https://namadesa.desa.id`
  - [ ] `APP_TIMEZONE=Asia/Makassar`
  - [ ] `APP_LOCALE=id`
  - [ ] `APP_FALLBACK_LOCALE=id`
  - [ ] `APP_FAKER_LOCALE=id_ID`
  - [ ] `APP_MAINTENANCE_DRIVER=file`
  - [ ] `BCRYPT_ROUNDS=12`
  - [ ] `TRUSTED_PROXIES=` *(batasi ke IP reverse proxy tepercaya, jangan biarkan `*` di produksi bila memungkinkan)*
  - [ ] `SEED_ADMIN_USERNAME=` *(username akun awal `super_admin`)*
  - [ ] `SEED_ADMIN_PASSWORD=` *(kata sandi kuat; wajib diisi sebelum `db:seed` di produksi)*

  **Basis Data**
  - [ ] `DB_CONNECTION=mysql`
  - [ ] `DB_HOST=127.0.0.1`
  - [ ] `DB_PORT=3306`
  - [ ] `DB_DATABASE=` *(nama basis data desa)*
  - [ ] `DB_USERNAME=` *(pengguna khusus basis data desa)*
  - [ ] `DB_PASSWORD=` *(kata sandi basis data)*

  **Log, Sesi, Antrean, Cache & Penyimpanan**
  - [ ] `LOG_CHANNEL=stack`
  - [ ] `LOG_STACK=single`
  - [ ] `LOG_LEVEL=error` *(atau `warning`; hindari `debug` di produksi)*
  - [ ] `SESSION_DRIVER=database`
  - [ ] `SESSION_LIFETIME=120`
  - [ ] `ADMIN_IDLE_TIMEOUT=30`
  - [ ] `SESSION_ENCRYPT=true` *(disarankan untuk produksi; default `.env.example` `false`)*
  - [ ] `SESSION_PATH=/`
  - [ ] `SESSION_DOMAIN=null`
  - [ ] `FILESYSTEM_DISK=public`
  - [ ] `QUEUE_CONNECTION=database`
  - [ ] `CACHE_STORE=database`

  **Email (SMTP)**
  - [ ] `MAIL_MAILER=smtp` *(biarkan `log` jika belum memakai SMTP)*
  - [ ] `MAIL_SCHEME=` *(sesuaikan `smtps` atau `null` sesuai provider)*
  - [ ] `MAIL_HOST=`
  - [ ] `MAIL_PORT=`
  - [ ] `MAIL_USERNAME=`
  - [ ] `MAIL_PASSWORD=`
  - [ ] `MAIL_FROM_ADDRESS=`
  - [ ] `MAIL_FROM_NAME="${APP_NAME}"`

  **Notifikasi Telegram**
  - [ ] `TELEGRAM_BOT_TOKEN=` *(token bot monitoring)*
  - [ ] `TELEGRAM_CHAT_ID=` *(ID grup atau chat penerima alert)*

  **Cadangan & Google Drive**
  - [ ] `BACKUP_ARCHIVE_PASSWORD=` *(kata sandi enkripsi AES-256 arsip ZIP backup)*
  - [ ] `GOOGLE_DRIVE_CLIENT_ID=` *(opsional, jika backup jarak jauh aktif)*
  - [ ] `GOOGLE_DRIVE_CLIENT_SECRET=`
  - [ ] `GOOGLE_DRIVE_REFRESH_TOKEN=`
  - [ ] `GOOGLE_DRIVE_FOLDER_ID=`

  **Monitoring Telemetri & Sinkron Kecamatan**
  - [ ] `MONITORING_API_KEY=` *(dipakai dasbor monitoring serta `cms-kecamatan` untuk menyinkronkan nama Kepala Desa dari `/api/v1/internal/telemetry`)*

  **TTE BSrE**
  - [ ] `BSRE_BASE_URL=https://tte.sinjaikab.go.id/bridge`
  - [ ] `BSRE_USERNAME=`
  - [ ] `BSRE_PASSWORD=`
  - [ ] `BSRE_TIMEOUT=60`
  - [ ] `BSRE_VERIFY_SSL=true`
  - [ ] `BSRE_MOCK=false` *(wajib `false` di produksi)*
  - [ ] `BSRE_TAG_COORDINATE=#`
  - [ ] `BSRE_X_AXIS=350`
  - [ ] `BSRE_Y_AXIS=180`
  - [ ] `BSRE_WIDTH=85`
  - [ ] `BSRE_HEIGHT=85`

  **Integrasi Siskeudes**
  - [ ] `SISKEUDES_API_URL=https://aplikasi.sinjaikab.go.id/siskeudes-api`
  - [ ] `SISKEUDES_API_KEY=`
  - [ ] `SISKEUDES_KD_DESA=` *(opsional; bila kosong, kode diambil otomatis dari `database/data/village_profiles.json`)*
  - [ ] `SISKEUDES_TIMEOUT=60`
  - [ ] `SISKEUDES_VERIFY_SSL=true`

  **Frontend & Layanan Opsional**
  - [ ] `VITE_APP_NAME="${APP_NAME}"`
  - [ ] Biarkan blok `MEMCACHED_*`, `REDIS_*`, dan `AWS_*` tetap bawaan selama situs berjalan di shared hosting tanpa Redis/S3.

- [ ] Simpan cadangan kredensial `.env` (`APP_KEY`, `BACKUP_ARCHIVE_PASSWORD`, dan akun DB) di pengelola sandi terpisah agar arsip backup tetap dapat dipulihkan jika server diganti.
- [ ] Periksa izin direktori `storage/` (termasuk `storage/app/private` dan `storage/app/public`) serta `bootstrap/cache/` agar dapat ditulis oleh pengguna aplikasi.

## 3. Basis Data, Hak Akses, dan Media Storage

- [ ] Buat `APP_KEY` baru:
  ```bash
  /opt/alt/php83/usr/bin/php artisan key:generate
  ```
- [ ] Jalankan migrasi dan pengisian data inti (karena belum tersedia `database/schema/mysql-schema.sql`, `migrate --force` menjalankan seluruh 95 file migrasi PHP; migrasi WebP lama otomatis melewati proses saat `storage/app/public` masih kosong):
  ```bash
  /opt/alt/php83/usr/bin/php artisan migrate --force
  /opt/alt/php83/usr/bin/php artisan shield:generate --all --panel=admin --option=policies_and_permissions
  /opt/alt/php83/usr/bin/php artisan db:seed --force
  ```
- [ ] Kosongkan atau hapus `SEED_ADMIN_PASSWORD` di `.env` setelah akun awal `super_admin` terbentuk agar kata sandi awal tidak tersimpan permanen.
- [ ] Pastikan peran `super_admin` memiliki seluruh izin dan peran `admin_desa` tidak memiliki izin `user`, `role`, `permission`, `backup`, dan `audit`.
- [ ] Buat akun operator desa dengan peran `admin_desa` melalui panel `/admin`, lalu serahkan akses dengan kata sandi kuat.
- [ ] Siapkan direktori media publik:
  - Gunakan `php artisan storage:link` jika server mengizinkan `symlink()`.
  - Jika `symlink()` diblokir oleh shared hosting, masuk ke `/admin` sebagai `super_admin` lalu buka URL `/init` untuk menyalin `storage/app/public` ke `public/storage` dan membersihkan cache.
- [ ] Aktifkan cache produksi:
  ```bash
  /opt/alt/php83/usr/bin/php artisan permission:cache-reset
  /opt/alt/php83/usr/bin/php artisan optimize:clear
  /opt/alt/php83/usr/bin/php artisan optimize
  /opt/alt/php83/usr/bin/php artisan filament:optimize
  ```

## 4. Otomasi Deployment dan Cron Job

- [ ] Tambahkan baris SSH server desa baru ke array `servers` di berkas lokal `deploy.sh` (berkas ini tidak masuk Git).
- [ ] Tambahkan perintah cron desa baru ke catatan lokal `CRON.md` (berkas ini tidak masuk Git).
- [ ] Pasang satu cron job di hPanel dengan frekuensi `* * * * *` dan tipe **Custom Command**:
  ```bash
  /opt/alt/php83/usr/bin/php /home/USER/domains/namadesa.desa.id/cms-desa/artisan schedule:run
  ```
- [ ] Jangan tambahkan `>> /dev/null 2>&1` di akhir perintah cron agar tidak memicu `RuntimeException` di server Hostinger yang menjalankan cron tanpa shell.
- [ ] Tunggu beberapa menit, lalu pastikan heartbeat `telemetry_last_cron_at` terisi dan antrean `queue:work --stop-when-empty` berjalan tanpa galat.

## 5. Pengaturan Panel Admin (`/admin`)

### Pengaturan → Identitas Desa *(khusus `super_admin`)*
- [ ] Isi `village_name` tanpa awalan kata `Desa` (contoh: `Saotengnga`, bukan `Desa Saotengnga`).
- [ ] Pilih `province_name`, `regency_name`, dan `district_name`.

### Pengaturan → Pemerintahan
- [ ] Isi `village_period_start` dan `village_period_end`.
- [ ] Isi `village_head_greeting` (sambutan Kepala Desa untuk beranda).

### Pengaturan → Kontak & Alamat
- [ ] Isi `village_email` dan `village_phone`.
- [ ] Isi `village_address` hanya dengan jalan dan dusun (contoh: `Jalan Merdeka No. 1, Dusun Tengah`). Jangan ulang nama desa, kecamatan, kabupaten, atau kode pos karena template membentuk alamat lengkap otomatis.
- [ ] Pastikan `village_postal_code` terisi otomatis (`67/67` desa) setelah menyimpan **Identitas Desa**, lalu periksa kesesuaian 5 digitnya.

### Pengaturan → Media Sosial dan Tema
- [ ] Isi hanya akun media sosial yang aktif (`social_facebook`, `social_instagram`, `social_youtube`, `social_tiktok`).
- [ ] Pilih `primary_color` sesuai identitas desa.

### Pengaturan → Surat & TTE
- [ ] Pastikan peringatan mode simulasi BSrE tidak tampil di lingkungan produksi.
- [ ] Isi `tte_village_code` dan sesuaikan `tte_letter_number_format` bila perlu.
- [ ] Isi `tte_default_signer_nik` (16 digit) lalu klik **Cek Sertifikat BSrE** untuk memastikan status sertifikat valid.

### Integrasi Siskeudes (CLI)
- [ ] Setelah **Identitas Desa** tersimpan (atau `SISKEUDES_KD_DESA` terisi di `.env`), jalankan sinkronisasi perdana APBDes (jadwal otomatis berjalan harian antara `05:00`–`05:49` per kode desa, dan ikut menyinkronkan tahun lalu sepanjang Januari):
  ```bash
  /opt/alt/php83/usr/bin/php artisan siskeudes:sync
  ```

### Pengaturan → PPID
- [ ] Isi `ppid_sk_number` dan unggah `ppid_sk_file` (PDF maksimal 5 MB).
- [ ] Isi `ppid_structure`, `ppid_maklumat`, `ppid_sop`, dan `ppid_exempt_info` (tautan portal PPID induk otomatis memakai bawaan `https://ppidkab.sinjaikab.go.id/`).

### Profil Desa
- [ ] Tab **Sejarah & Visi Misi**: isi sejarah (`village_history`), visi (`village_vision`), dan misi (`village_mission`).
- [ ] Tab **Karakteristik Wilayah**: periksa `village_area` (`67/67` otomatis) dan `village_topography` (`45/67` otomatis). Isi `village_topography` secara manual hanya bila masih kosong (desa di Kecamatan Sinjai Timur dan Sinjai Selatan).

## 6. Data Spasial, Fasilitas Umum, dan Konten Awal

- [ ] Tambahkan data **Aparatur Desa** (`Official`) terlebih dahulu, minimal Kepala Desa pada `level = 1` agar tampil sebagai penanda tangan bawaan pada tab Surat & TTE serta terbaca oleh sinkronisasi direktori `cms-kecamatan`.
- [ ] Tambahkan daftar **Dusun** (nama, kepala dusun, serta jumlah RW dan RT).
- [ ] Tambahkan entri **`Kantor Desa <Nama Desa>`** di menu **Fasilitas Umum**:
  - Kategori: `Pemerintahan`.
  - Koordinat `latitude` dan `longitude` memakai tanda titik (`.`) sebagai desimal (pencarian koordinat `/kontak` memprioritaskan nama yang memuat `kantor desa`).
  - Alamat: cukup jalan dan dusun, selaras dengan `village_address`.
- [ ] Pastikan `village_area`, `village_topography`, `village_postal_code`, `village_geojson`, `village_latitude`, dan `village_longitude` sudah terisi otomatis setelah menyimpan **Pengaturan → Identitas Desa** (form memuat ulang otomatis bila ada data baru yang terisi dari `database/data/village_profiles.json`; saat `db:seed` awal, nilai ini baru terisi apabila `district_name` dan `village_name` sudah ada di tabel `settings`):
  - `village_latitude` & `village_longitude` (desimal; isi manual di tabel `settings` bila desa belum memiliki koordinat di `village_profiles.json`).
  - `village_geojson` (`67/67` otomatis dari `village_profiles.json`; perbarui hanya melalui berkas JSON di Git, bukan dari formulir admin).
- [ ] Uji apakah koordinat `Kantor Desa` berada di dalam poligon `village_geojson`, lalu bersihkan cache dengan `php artisan cache:clear`.
- [ ] Lengkapi konten awal agar situs tidak tampak kosong saat rilis: layanan surat dan persyaratannya, lembaga desa, fasilitas umum utama, indikator statistik, berita/pengumuman perdana, dan galeri.

## 7. Verifikasi Sebelum Serah Terima

- [ ] Cek respons HTTP 200 dan tampilan ponsel/desktop pada rute utama: `/`, `/profil`, `/kontak`, `/peta`, `/apbdes`, `/layanan`, `/ppid`, `/berita`, `/statistik`.
- [ ] Pastikan halaman `/kontak` menampilkan peta Leaflet (bukan pesan fallback), pin mengarah ke Kantor Desa, tombol Google Maps membuka tab baru dengan `rel="noopener noreferrer"`, tautan email/telepon berfungsi, dan JSON-LD `hasMap` tidak memuat `&amp;`.
- [ ] Pastikan halaman `/peta` menampilkan poligon batas desa dan penanda fasilitas umum.
- [ ] Cek `/sitemap.xml`, `/robots.txt`, dan `/feed`, lalu pastikan `APP_ENV=production` dan `APP_DEBUG=false` aktif pada respons error.
- [ ] Lakukan satu percobaan login gagal di `/admin` untuk memastikan alert keamanan Telegram masuk ke grup monitoring.
- [ ] Uji satu kali pencadangan basis data:
  ```bash
  /opt/alt/php83/usr/bin/php artisan backup:run --only-db
  ```
- [ ] Pastikan file ZIP backup terbentuk terenkripsi di penyimpanan lokal dan Google Drive (jika diaktifkan), serta notifikasi Telegram masuk.
- [ ] Periksa `storage/logs/laravel.log` untuk memastikan tidak ada galat 500 atau exception integrasi.
- [ ] *(Opsional)* Daftarkan domain desa ke WebMonSinjai bila pemantauan uptime kabupaten aktif (hit `WebMonSinjai` dan `httpx` sudah otomatis disaring oleh `TrackVisitor` agar tidak masuk ke `visitor_logs`).
- [ ] Hapus berkas sementara di `/tmp` yang dibuat selama proses instalasi dan pastikan tidak ada kredensial tertinggal di riwayat terminal atau berkas publik.
