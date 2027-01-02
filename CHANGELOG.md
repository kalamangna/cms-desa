# Changelog - Website Desa

Daftar perubahan signifikan pada proyek ini.

## [Unreleased]

## [1.48.2] - 2027-01-02

### Ditambahkan
- **Parameter Telemetri Ringan (`TelemetryController`)**: Tambahkan query `?light=1` pada `GET /api/v1/internal/telemetry` untuk melewati pengecekan cadangan Google Drive dan mengembalikan `backup: null`.

## [1.48.1] - 2027-01-02

### Ditambahkan
- **Kode `adm4_code` & Domain di JSON (`database/data/village_profiles.json`, `VillageProfileData`)**: Satukan kode wilayah Kemendagri `adm4_code` (`67/67` desa) dan `domain` resmi (`67/67` desa) ke `village_profiles.json` (`109 KB`), lalu turunkan kode desa Siskeudes (`XX.YYYY.`) langsung dari `adm4_code`.

### Diubah
- **Integrasi Siskeudes (`SiskeudesService`, `SyncSiskeudesCommand`, `routes/console`, `BudgetRealizationsTable`, `ListBudgetRealizations`)**: Baca fallback kode desa dari `village_profiles.json` bila `SISKEUDES_KD_DESA` kosong, sinkronkan juga tahun sebelumnya sepanjang Januari untuk revisi SPJ akhir tahun, sebar jadwal cron harian antara `05:00`–`05:49` per kode desa, tambahkan `connectTimeout(15)` dan retry `ConnectionException` (`throw: false`), serta perbarui pesan UI dan `CHECKLIST_INSTALASI.md`.
- **Sumber Kode Wilayah BMKG (`PublicWidgetService`)**: Hapus peta duplikat `SINJAI_ADM4_BY_DISTRICT_VILLAGE` dan arahkan `resolveAdm4Code()` ke `VillageProfileData`.
- **Halaman Berita (`posts/index`)**: Selaraskan perbaikan aksesibilitas dan microcopy dengan `cms-kecamatan` (kontras dark mode `dark:text-primary-400`, `text-white` pada kartu pengumuman, `focus-visible:ring-2`, `min-h-11`, `aria-current="page"`, `tabular-nums`, placeholder pencarian, teks tautan `Baca berita`/`Baca selengkapnya`, dan deskripsi empty state).

### Diperbaiki
- **Hitungan `Semua Berita` (`posts/index`)**: Ganti `$posts->total()` menjadi `$categories->sum('posts_count')` agar jumlah total tidak menyusut saat kategori difilter.

## [1.48.0] - 2027-01-02

### Ditambahkan
- **Berkas Data Tunggal Profil & Spasial (`database/data/village_profiles.json`, `VillageProfileData`)**: Satukan luas wilayah BPS (`67/67` desa), topografi (`45/67` desa), kode pos (`67/67` desa), koordinat titik pusat terverifikasi (`26/67` desa), dan poligon GeoJSON (`67/67` desa) dalam satu berkas JSON kompak (`105 KB`).
- **Auto-Fill Seeder & Fallback Kecamatan (`SettingSeeder`, `ManageSettings`)**: Isi bawaan profil/spasial lewat `VillageProfileData::defaultsFor()` tanpa menimpa nilai terisi, muat ulang formulir `Pengaturan` setelah nilai baru terisi otomatis, serta tambahkan fallback lokal 8 kecamatan Kabupaten Sinjai saat API `emsifa.com` gagal.
- **Pimpinan Desa di Telemetri (`TelemetryController`)**: Sertakan field non-breaking `head_official` (`name`, `position` dari `Official` level 1) pada `GET /api/v1/internal/telemetry` untuk sinkronisasi direktori kecamatan.

### Diubah
- **Pengelolaan Dusun (`DusunForm`, `DusunsTable`)**: Hapus input `geojson` dari formulir admin (dikelola melalui berkas JSON di Git), tetap izinkan admin desa mengelola data dusun, tambahkan validasi `maxLength(120)` serta `integer()->minValue(0)` pada jumlah RT/RW, urutkan nama secara bawaan, dan ringkas kueri status GeoJSON serta jumlah warga.
- **Checklist Instalasi (`CHECKLIST_INSTALASI.md`)**: Perbarui daftar persiapan dan pengaturan untuk membedakan kolom otomatis (`village_area`, `village_postal_code`, `village_geojson`, serta `45/67` topografi) dari kolom manual.

## [1.47.13] - 2027-01-02

### Ditambahkan
- **Data Statis Profil Desa BPS (`VillageProfileData`, `ManageSettings`)**: Tambah referensi statis luas wilayah (`67/67` desa, checksum `0,00 km²` pada seluruh 8 kecamatan) dan topografi (`45/67` desa) Kabupaten Sinjai dari publikasi resmi BPS, serta isi otomatis `village_area` dan `village_topography` saat kosong ketika `Identitas Desa` disimpan.

### Diubah
- **Nama Tab & Checklist (`ManageProfile`, `ManageSettings`, `CHECKLIST_INSTALASI.md`)**: Ubah tab `Karakteristik & Wilayah` menjadi `Karakteristik Wilayah`, seragamkan `Kontak & Alamat` dan `Surat & TTE`, serta perbarui panduan tab Profil Desa dan catatan opsional `WebMonSinjai` di checklist instalasi.

## [1.47.12] - 2027-01-02

### Diubah
- **Filter Statistik Pengunjung (`TrackVisitor`)**: Saring User-Agent `webmonsinjai` dan `httpx` agar ping pemantauan serta pemindai otomatis tidak mencemari tabel `visitor_logs`.
- **Tautan PPID Induk (`layouts/app`, `pages/ppid`)**: Arahkan tautan `PPID Sinjai` langsung ke `https://ppidkab.sinjaikab.go.id/` tanpa membaca key `ppid_parent_portal_url` dan `ppid_parent_portal_label`.

### Dihapus
- **Kode & Key Usang (`ManageSettings`, `SettingSeeder`)**: Hapus `unset($data['tte_default_signer_official_id'])`, penghapusan `userway_widget_id`, serta entri bawaan `village_area_unit`.

## [1.47.11] - 2027-01-02

### Diubah
- **Kode Desa Siskeudes (`SiskeudesService`, `SyncSiskeudesCommand`, `SiskeudesSyncTest`)**: Hapus fallback ke `settings.siskeudes_kd_desa` sehingga kode desa dibaca eksklusif dari variabel lingkungan `SISKEUDES_KD_DESA`, dan perbarui pesan peringatan serta pengujian terkait.
- **Satuan Luas Wilayah (`ManageProfile`, `SettingSeeder`, `home`, `pages/profil`, `CHECKLIST_INSTALASI.md`)**: Tetapkan satuan luas wilayah menjadi `km²`, hapus dropdown `village_area_unit`, tambah validasi angka desimal dan konversi titik ke koma saat simpan, serta perbarui default seeder dan checklist instalasi.

## [1.47.10] - 2027-01-01

### Ditambahkan
- **Konfigurasi Kode Desa Siskeudes (`config/services`, `.env.example`, `SiskeudesService`)**: Tambah variabel `SISKEUDES_KD_DESA` beserta helper `resolveKdDesa()` yang memprioritaskan `.env` dengan fallback ke `settings.siskeudes_kd_desa`.

### Diubah
- **Pengaturan Admin (`ManageSettings`, `ListBudgetRealizations`, `SyncSiskeudesCommand`)**: Hapus tab `Integrasi Siskeudes` dan input portal PPID induk, kunci seluruh field pada tab `Identitas Desa` khusus `super_admin` (`disabled` dan `dehydrated(false)`), serta tambah validasi tahun integer (`1945` hingga `2100`, akhir tidak boleh kurang dari mulai) pada `village_period_start` dan `village_period_end`.
- **Halaman PPID & Checklist (`pages/ppid`, `CHECKLIST_INSTALASI.md`)**: Samakan fallback tombol portal PPID induk ke `https://ppidkab.sinjaikab.go.id/` (`PPID Sinjai`) dan perbarui panduan `SISKEUDES_KD_DESA`, akses `Identitas Desa`, serta PPID.

## [1.47.9] - 2027-01-01

### Ditambahkan
- **Helper Media Sosial (`SocialLinkHelper`)**: Pusatkan daftar platform media sosial (`Facebook`, `Instagram`, `YouTube`, `TikTok`), validasi URL `http`/`https`, ikon, dan kelas warna brand untuk footer, halaman `/kontak`, serta JSON-LD `sameAs`.
- **Checklist Instalasi Server Baru (`CHECKLIST_INSTALASI.md`)**: Dokumentasikan tahapan persiapan server, konfigurasi lengkap variabel `.env`, migrasi, seeder, izin akses, cron job, pengaturan admin, data spasial, dan verifikasi akhir.

### Diubah
- **Footer & Halaman Kontak (`layouts/app`, `kontak`)**: Sembunyikan ikon media sosial yang belum diatur pada footer, tampilkan kanal aktif lewat `@foreach` dengan `flex-wrap`, fokus keyboard `focus-visible:ring-2`, `aria-label` menyebut nama desa dan `(buka di tab baru)`, warna ikon `text-slate-200` dengan hover warna brand resmi, serta hapus `mb-6` pada `<address>` saat tidak ada kanal aktif.
- **Validasi Tautan Media Sosial (`ManageSettings`)**: Tambah validasi `->url()->rule('url:http,https')->maxLength(255)` pada input Facebook, Instagram, YouTube, dan TikTok.

### Diperbaiki
- **Seeder Basis Data (`database/seeders/*`)**: Ubah `village_area_unit` bawaan pada `SettingSeeder` dari `Hektar` ke `Ha` agar cocok dengan opsi `ManageProfile`, hapus duplikasi `primary_color` pada `DefaultDataSeeder`, tambah guard `app()->isProduction()` pada `DemoDataSeeder` serta seluruh seeder demo, pertahankan kategori `Pembiayaan` pada `ApbdesSeeder`, bersihkan teks hardcoded `Desa Tompobulu`/`WIB`/`2024` pada `ArticleSeeder`, hapus penghapusan `PublicFacility` dan tautan video Rickroll pada `GalleryAndPotentialSeeder`, hapus penghapusan `Dusun` pada `VillageProfileSeeder`, dan perbaiki pesan galat `PopulationSeeder`.

## [1.47.8] - 2027-01-01

### Diubah
- **Petunjuk Alamat Fasilitas Umum (`PublicFacilityForm`)**: Tambah placeholder generik `Jalan Merdeka No. 1, Dusun Tengah` dan teks bantu agar admin cukup mengisi jalan dan dusun tanpa mengulang nama desa, kecamatan, kabupaten, atau kode pos.

## [1.47.7] - 2027-01-01

### Diperbaiki
- **Koordinat Peta Kontak (`AppServiceProvider`)**: Kirim `$office_facility` ke `pages.kontak` (sebelumnya hanya ke `layouts.app`) agar peta interaktif tampil meski `village_latitude`/`village_longitude` kosong.
- **Prioritas Kantor Desa (`AppServiceProvider`)**: Prioritaskan fasilitas bernama `kantor desa` pada cache `office_facility_coords` agar pin tidak mengarah ke kantor instansi lain.
- **URL `hasMap` JSON-LD (`layouts/app`)**: Render URL Google Maps memakai `json_encode` agar query string tidak berubah menjadi `&amp;`.

## [1.47.6] - 2027-01-01

### Ditambahkan
- **Helper Format Alamat (`AddressHelper`, `AddressHelperTest`)**: Pusatkan format alamat singkat (`formatShort`) untuk footer dan kop PDF serta format wilayah dan kode pos (`formatRegion`) untuk footer dan halaman kontak, termasuk normalisasi awalan `Desa`, `Kelurahan`, `Kec.`, dan `Kab.`/`Kota`.

### Diubah
- **Top Bar & Footer (`layouts/app`)**: Ganti alamat pada top bar menjadi tautan email (`mailto:`) dan telepon (`tel:`), pindahkan alamat lengkap dua baris ke kolom kiri footer tanpa deskripsi berulang di bawah logo, ubah judul nama desa menjadi `<h2>`, dan ubah email serta telepon di kolom Kontak Kami menjadi tautan ramah sentuh (`min-h-10 sm:min-h-0`).
- **Peta & Halaman Kontak (`kontak`)**: Ganti iframe Google Maps menjadi Leaflet + OpenStreetMap dengan koordinat `$office_facility`, pin SVG dinamis, dark mode khusus tile, fallback saat peta gagal dimuat atau koordinat kosong, serta tombol sejajar **Buka Peta**/**Cari Lokasi** dan **Petunjuk Arah** ke Google Maps. Tampilkan alamat dua baris dalam `<address>`, sembunyikan kanal media sosial yang belum diatur, tambah `sr-only` pada tautan eksternal, naikkan kontras label ke `text-slate-600`, dan rapikan teks hero serta empty state.
- **Aturan Rilis (`GEMINI.md`)**: Jadikan langkah `pint` dan `phpunit` opsional sebelum `push`/`deploy`.

### Diperbaiki
- **JSON-LD & Validasi Kontak (`layouts/app`, `kontak`)**: Arahkan `hasMap` dan `geo` ke koordinat `$office_facility` tanpa duplikasi awalan `Kabupaten Kabupaten`, bersihkan `name` pada JSON-LD dengan `$mapOfficeTitle`, konsistenkan cek `postalCode` memakai `trim() !== ''`, validasi tautan `mailto:` dengan `FILTER_VALIDATE_EMAIL`, dan cek `$waNumber !== ''` sebelum membuat tautan `wa.me`.

## [1.47.5] - 2027-01-01

### Diubah
- **Format Kode Pos (`layouts/app`, `service-letter`, `statistics/index`)**: Tampilkan kode pos dengan label `Kode Pos` pada footer dan kop surat PDF dan kop PDF statistik, sama seperti halaman kontak.

## [1.47.4] - 2027-01-01

### Diperbaiki
- **Contoh Isian Alamat dan Kode Pos (`ManageSettings`)**: Ganti placeholder `Alamat Kantor` dan `Kode Pos` dengan contoh generik, karena placeholder lama memuat alamat dan kode pos nyata satu wilayah.

## [1.47.3] - 2027-01-01

### Diubah
- **Petunjuk Alamat Kantor (`ManageSettings`)**: Tambah teks bantu pada kolom `Alamat Kantor` yang meminta admin mengisi jalan dan dusun saja. Admin mengatur nama desa, kecamatan, dan kabupaten di tab `Identitas Desa`.

## [1.47.2] - 2027-01-01

### Ditambahkan
- **Field Kode Pos (`ManageSettings`, `kontak`, `layouts/app`, `service-letter`, `statistics/index`)**: Tambah input opsional `village_postal_code` (`Kode Pos`, validasi `digits:5`, `inputmode="numeric"`) pada tab `Kontak & Lokasi`, serta tampilkan di halaman kontak, footer, kop surat PDF, kop PDF statistik, dan JSON-LD `PostalAddress.postalCode` saat terisi.

## [1.47.1] - 2027-01-01

### Diubah
- **Penyeragaman Copy & Format Notifikasi Telegram (`AppServiceProvider`, `bootstrap/app.php`, `HasTelegramNotification`, `TelegramHelper`, `BackupNotificationAggregatorTest`)**: Ganti baris emoji saja dengan label singkat (`Pengguna:`, `Peran:`, `IP:`, `Perangkat:`, `Akun:`, `Oleh:`, `Jenis:`, `Lokasi:`, `Pesan:`, `Alamat:`, `Dihapus:`, `Tersimpan:`, `Berkas:`, `Ukuran:`); format slug peran dengan `Str::headline()`; seragamkan judul (`BERHASIL MASUK`, `GAGAL MASUK`, `AKUN BARU`, `AKUN DIHAPUS`, `GANGGUAN SISTEM`, `PEMBERSIHAN BERHASIL`, `BACKUP ... BERHASIL`, `Lokal`); sesuaikan zona waktu footer dengan `config('app.timezone')`.

### Diperbaiki
- **Keamanan HTML & Anti-Spam Telegram (`AppServiceProvider`, `bootstrap/app.php`, `SystemMonitorNotification`, `HasTelegramNotification`)**: Escape seluruh nilai dinamis dan judul dengan `e()` sebelum dikirim ke `parse_mode: HTML`; ganti `substr()` dengan `mb_substr()`; strip karakter kontrol `\x00-\x1F`/`\x7F` dari username `login_failed`; ganti `request()->fullUrl()` dengan `request()->url()` agar query string tidak bocor; tambah cooldown `login_failed` per IP (`180` detik via `Cache::add()`); catat kegagalan kirim Telegram dengan `Log::warning()`.

## [1.47.0] - 2027-01-01

### Ditambahkan
- **Ekspor CSV & JSON Audit Log (`ListAuditLogs`, `AuditLogResource`)**: Tambah tombol header `Ekspor` (`Unduh CSV`, `Unduh JSON`) khusus `super_admin` yang mengikuti filter dan pencarian aktif, memakai stream `cursor()`, BOM UTF-8, sanitasi formula CSV (melewati `'-'` tunggal), snapshot `$maxId`, notifikasi `Data ekspor kosong`, dan log audit `exported_audit_log` (`Ekspor Audit`).
- **Filter & Retensi Audit Log (`AuditLog`, `AuditLogResource`)**: Tambah trait `Prunable` (`RETENTION_DAYS = 180`), keterangan `Riwayat 180 hari terakhir.`, label zona waktu (`Waktu (WIB)`/`WITA`/`WIT`), serta filter `Pengguna`, `Aksi`, dan `Rentang Tanggal` lengkap dengan indikator tanggal bahasa Indonesia.
- **Cakupan & Keamanan Audit (`Setting`, `Official`, `Service`, `AppServiceProvider`, `Auditable`)**: Pasang trait `Auditable` pada `Setting`, `Official`, dan `Service`; sensor nilai `Setting` sensitif (`[disembunyikan]`); catat percobaan `login_failed` (`Gagal Masuk`) tanpa karakter kontrol `\x00-\x1F`/`\x7F`; tambahkan `Log::warning()` pada kegagalan tulis log.

### Diubah
- **Penyederhanaan Tabel & Copy Audit Log (`AuditLogResource`, `Auditable`, `LetterDocumentService`, `ServiceRecapPdfService`, `AppServiceProvider`)**: Hapus modal detail beserta `detail.blade.php`; tampilkan `Alamat IP` (`FontFamily::Mono`) dan `Perangkat` secara default; simpan rincian `old_values`/`new_values` pada kolom toggleable `Perubahan`; seragamkan label `Aksi` (`Tambah Data`, `Ubah Data`, `Hapus Data`, `Masuk`, `Gagal Masuk`, `Keluar`, `Buat Draf`, `Ekspor Rekap`, `Ekspor Audit`, `TTE Berhasil`, `TTE Gagal`); pusatkan `MODEL_LABELS` dan `FIELD_LABELS` pada `AuditLog`; selaraskan teks auth dan tanda tangan elektronik (`uji coba`, `Gagal tanda tangan elektronik`); tampilkan `-` pada kolom `Deskripsi` untuk `login`/`logout`.
- **Pembersihan Logika Cabut TTE (`ServiceRequest`, `LetterDocumentService`, `ServiceRecapPdfService`, `LetterVerificationController`, `ServiceRequestController`, `tte-status`, `layanan`, `verifikasi-surat`, `ServiceRequestTteTest`)**: Hapus konstanta `TTE_REVOKED`, atribut dan relasi `revoked_*`, method `revoke()`, status `Dicabut` di tampilan verifikasi/layanan/admin, serta skenario tes pencabutan TTE. Migrasi database lama tidak diubah.

### Diperbaiki
- **Penulisan Audit Log Fail-Safe (`LetterDocumentService`, `ServiceRecapPdfService`)**: Bungkus seluruh `AuditLog::create()` pada proses surat, TTE, dan rekap ke helper `recordAudit()` dengan `try/catch (Throwable)` dan `Log::warning()` agar kegagalan tulis log tidak menghentikan proses utama.
- **Ketat Hak Akses Audit Log (`AuditLogResource`)**: Batasi `canViewAny()` hanya untuk peran `super_admin` dan tambahkan pengecekan `abort_unless(..., 403)` pada aksi ekspor.

## [1.46.3] - 2026-12-31

### Ditambahkan
- **Penanganan Gangguan Server BSrE (`BsreException`, `BsreService`, `EditServiceRequest`, `ServiceRecapAction`)**: Memisahkan kegagalan koneksi, batas waktu (`connectTimeout` maks. 10 detik), respons HTTP `>= 500`, dan respons non-PDF melalui penanda `isServerUnavailable`. Menampilkan notifikasi persisten berisi tombol `Buka Draf PDF` atau `Buka PDF Manual` agar petugas tetap dapat mencetak manual untuk tanda tangan basah, serta menyembunyikan teks HTML gateway mentah dan pesan `Throwable` internal.
- **Pratinjau Otomatis Setelah TTE (`EditServiceRequest`)**: Membuka berkas `signed` di tab baru otomatis setelah penandatanganan surat berhasil dan menambahkan tombol `Lihat Surat` pada notifikasi sukses sebagai cadangan bila browser memblokir popup.

### Diubah
- **Penyeragaman Kop, Kartu Tanda Tangan, & Footer PDF (`service-letter`, `service-recap`, `statistics/index`)**: Menyelaraskan dimensi kartu spesimen (`80px` QR cell, `72×72px` gambar QR), gaya amber mode simulasi, margin bawah aman `1.0cm`, serta format ekspor `jsPDF` A4 Landscape tabel statistik agar mengikuti kop surat resmi.
- **Pembersihan Penanda Draf & Duplikasi Tanggal PDF**: Menghapus teks `Belum TTE` pada footer, menghapus teks `Draf belum bertanda tangan elektronik` agar ruang `58px` siap cetak tanda tangan basah, menghapus tanggal ganda di bawah nama penanda tangan, dan menghapus CSS mati pada `.draft-signature-space`.
- **Peringkasan Copy Mode Simulasi BSrE**: Menyingkat peringatan simulasi di footer PDF (`SIMULASI TTE: Tanpa sertifikat resmi BSrE/BSSN.`), label kartu (`Simulasi TTE (uji coba):`), modal TTE/Rekap, tab `Surat TTE`, Pengaturan, dan halaman verifikasi rekap.
- **Penghapusan Aksi `Cabut TTE` di UI (`EditServiceRequest`, `ServiceRequestsTable`, `LetterDocumentService`)**: Menghapus tombol `Cabut TTE` dari halaman edit permohonan dan menyesuaikan pesan penghapusan massal serta penandatanganan ganda (data historis `revoked` tetap terbaca).
- **Pemusatan Helper Status & Guard Permohonan (`ServiceRequest`, `ServiceRequestsTable`, `ServiceRequestForm`, `tte-status`)**: Memusatkan `STATUS_LABELS`, `TTE_STATUS_LABELS`, `statusColor()`, `tteStatusLabel()`, dan `tteStatusColor()`; mewajibkan `admin_response` saat status `Ditolak`; mengunci `status` di server saat `isTteSigned()`; menambahkan peringatan status `Selesai` manual di modal `Tandatangani`.

### Diperbaiki
- **Nomor Halaman `Halaman 1 dari 0` & Alignment Footer (`LetterDocumentService::stampPageNumbers()`)**: Mengganti CSS `counter(pages)` pada `position: fixed` dengan `canvas->page_script()` dan menyelaraskan baseline vertikal nomor halaman (`- 9.75pt`) agar sejajar tepat dengan baris bawah footer pada surat maupun rekap.
- **Tepi Kartu Ringkasan Rekap (`service-recap.blade.php`)**: Mengganti `border-spacing: 6px 0` dengan `border-collapse: collapse` dan `.summary-card-cell` agar tepi luar kartu `TOTAL` dan `SUDAH TTE` sejajar dengan tabel data.
- **Transisi Status & Audit Nomor Surat (`LetterDocumentService`, `ServiceRequest`)**: Memajukan `status` `Menunggu` ke `Diproses` saat membuat draf, memakai `$freshRequest` pada `signWithBsre()` agar `AuditLog` mencatat nomor surat terbaru, dan mencegah pesan WA `DICABUT` menimpa status `Diproses`/`Ditolak` pada data historis `revoked`.

## [1.46.2] - 2026-12-31

### Diubah
- **Nama Berkas PDF Rekap & Surat (`ServiceRecapPdfService`, `ServiceRecapPdfController`, `LetterDocumentService`)**: Mengganti slug modul Inggris pada nama unduhan rekap menjadi bahasa Indonesia beserta rentang tanggal dan akhiran `-tte` sebelum `.pdf` (mis. `rekap-permohonan-layanan-20261201-20261231-tte.pdf`), serta memangkas tanda hubung berlebih hasil `Str::limit()` pada nama surat layanan.

## [1.46.1] - 2026-12-31

### Diubah
- **Placeholder Form Publik & Pencarian (12 halaman)**: Menghapus contoh teks umum pada form buku tamu, pengaduan, PPID, survei IKM, dan pengajuan layanan; menyeragamkan format NIK (`16 digit angka`) dan email (`nama@email.com`); menyeragamkan pencarian menjadi `Cari <objek>`; serta menaikkan kontras ke `placeholder-slate-500 dark:placeholder-slate-400`.
- **Placeholder Form Panel Admin (31 berkas Filament)**: Menghapus contoh umum, angka, rupiah, dan kata sandi pada form kependudukan, pengaturan, profil, login, layanan, dan konten; mempertahankan format khusus (telepon, NIK, RT/RW, ID PLN, email, URL, kode, nomor surat, GeoJSON, koordinat, dan `published_at`) serta label `Pilih ...` pada `Select`.

## [1.46.0] - 2026-12-31

### Ditambahkan
- **Rekap PDF per Layanan dengan TTE BSrE**: Menambahkan tombol `Rekap PDF` di 5 halaman daftar menu Layanan (`ServiceRequests`, `Complaints`, `InformationRequests`, `ServiceSurveys`, `GuestBooks`) dengan filter rentang tanggal, pratinjau inline A4 landscape (maks. 500 baris), penyamaran NIK/telepon/email sesuai UU PDP, indikator SLA PPID dan skor IKM, serta pencatatan log audit `exported_recap`.
- **Arsip & Verifikasi Rekap TTE**: Menambahkan tabel `service_recap_documents`, model `ServiceRecapDocument`, opsi tanda tangan elektronik BSrE dengan passphrase tanpa penyimpanan, arsip PDF privat per dokumen, serta dukungan verifikasi QR publik di `/verifikasi/{token}` tanpa data pribadi pemohon.

### Diubah
- **Format & Penulisan PDF**: Menyelaraskan kop surat, ringkasan, tabel, spesi TTE, dan penomoran halaman pada `service-recap.blade.php`; menambahkan `page-break` guard, `alt` logo dinamis, perbaikan kontras cetak, dan penyederhanaan kalimat aktif di `service-letter.blade.php`, `service-recap.blade.php`, `keluarga.blade.php`, serta `penduduk.blade.php`.
- **Halaman Verifikasi Publik (`verifikasi-surat.blade.php`)**: Menambahkan dukungan verifikasi rekap, label zona waktu (`WIB`/`WITA`/`WIT`), peringatan mode simulasi BSrE, `break-words` untuk nama panjang, dan `select-all` pada hash SHA-256.
- **Label Log Audit (`AuditLogResource.php`)**: Memetakan event `exported_recap` menjadi label `Ekspor Rekap` dengan lencana `info`.

### Diperbaiki
- **Penanganan Galat & File Orphan Rekap TTE**: Menghapus berkas PDF privat secara otomatis di `ServiceRecapPdfService::signWithBsre()` bila penyimpanan ke basis data gagal, serta menyembunyikan pesan galat internal pada notifikasi `ServiceRecapAction`.

## [1.45.1] - 2026-12-31

### Diperbaiki
- **Kedip Border & Shadow Saat Ganti Tema (`layouts/app.blade.php`)**: Menambahkan class sementara `html.theme-switching` (`transition: none !important`) selama pergantian tema di `toggleTheme()` dengan *reflow* dan pelepasan setelah 2 `requestAnimationFrame` agar warna latar, border, dan shadow berubah serentak tanpa animasi tertinggal.

## [1.45.0] - 2026-12-31

### Ditambahkan
- **Indeks `audit_logs` (`2026_12_31_171000_add_indexes_to_audit_logs_table`)**: Menambahkan indeks `created_at` dan `event` pada tabel `audit_logs` untuk mempercepat pengurutan dan pemfilteran log audit.
- **Aksesibilitas Grafik Publik (`home`, `apbdes`, `statistics`)**: Menambahkan `role="img"` dan `aria-label` deskriptif pada kontainer grafik ApexCharts.

### Diubah
- **Optimasi Performa Panel Admin Filament**:
  - `FamiliesTable`: Menambahkan `withCount('citizens')` dan memakai `citizens_count` untuk menghilangkan N+1 `2N` query per halaman.
  - `CitizenForm`: Menghapus `preload()` pada `family_id` agar daftar KK dicari secara asinkron.
  - `ListCitizens`: Mengganti loop pembaruan `family_member_count` pasca-impor menjadi satu query agregat `GROUP BY family_id` dan batch parameterized `UPDATE ... CASE id` per 200 KK.
  - `AdminPanelProvider`: Mengambil `brandName()` dari cache `site_settings_all` dengan fallback query saat cache kosong.
  - `VisitorChartWidget`, `VisitorStatsOverviewWidget`, `VisitorDeviceChartWidget`: Mengganti loop query per hari menjadi agregat `whereBetween` + `GROUP BY visit_date`, mengganti `whereYear`/`whereMonth` ke `whereBetween` agar indeks terpakai, memakai `toBase()`, menyetel cache 5 menit, dan menambahkan `$maxHeight = '320px'` pada grafik tren kunjungan.
  - `ManageSettings`: Menambahkan helper `fetchWilayahJson()` yang hanya meng-cache respons sukses tidak kosong (24 jam) dan memakai ulang cache provinsi/kabupaten mentah.
  - `ServiceRequestsTable`: Memeriksa digit nomor telepon langsung pada `visible()` tombol WhatsApp agar tidak memanggil `buildWhatsAppNotification()` dua kali per baris.
- **Responsivitas Panel Admin Filament**:
  - Menjadikan kolom sekunder `toggleable(isToggledHiddenByDefault: true)` pada `ServiceRequestsTable`, `ServiceSurveysTable`, `InformationRequestsTable`, `DusunsTable`, `BudgetRealizationsTable`, `OfficialsTable`, dan `VillageIndicesTable`.
  - Menambahkan `labeled-from="sm"` pada tombol `Lihat Website` di topbar (`AdminPanelProvider`), menaikkan `min-height` tautan WhatsApp di `ServiceRequestForm` menjadi `44px`, dan menyetel `columns(['default' => 1, 'sm' => 2])` pada `CheckboxList` di `FamilyForm` serta `CitizenForm`.
- **Perapian Grafik & Tombol Tema (`apbdes`, `statistics`, `home`, `layouts/app`)**:
  - Menambahkan `MutationObserver` (`attributeFilter: ['class']`) pada grafik `apbdes` dan `statistics` agar mengikuti perubahan dark mode, menyetel `color` eksplisit untuk label `Total` APBDes, mengekstrak `formatRupiahShort()`, menyetel tinggi eksplisit `380` pada `statistics`, memakai warna tetap kontras pada mode `compareYear`, menambahkan `defer` pada script CDN ApexCharts, dan mengganti `parseInt(val)` dengan `Number(val)`.
  - Menghapus animasi `active:scale-95 transition-all duration-200` pada tombol switch dark/light mode desktop dan mobile di `layouts/app.blade.php`.

### Diperbaiki
- **Bug Unit Tooltip & XSS Tabel Statistik (`statistics/index.blade.php`)**: Menggunakan `opts.dataPointIndex` saat menampilkan satu tahun atau mode perbandingan pada grafik bar/line, serta menambahkan `escapeHtml()` dan validasi warna hex `safeColor()` sebelum menyisipkan data ke `innerHTML`.
- **Antrean Callback Loader ApexCharts (`home.blade.php`)**: Menyimpan callback `loadApexCharts()` dalam antrean `apexChartsCallbacks` hingga `script.onload` selesai dan mereset state saat `script.onerror`.

## [1.44.1] - 2026-12-31

### Diperbaiki
- **Ikon Switch Dark Mode (`layouts/app.blade.php`)**: Mengganti kontrol tampil/sembunyi `x-show`/`x-cloak` pada ikon matahari dan bulan dengan CSS `html.dark` (`theme-icon-light`, `theme-icon-dark`) agar ikon tidak berkedip saat berpindah halaman dan tidak tertimpa aturan `display` Font Awesome.
- **Sinkronisasi State & Label Tombol Tema (`layouts/app.blade.php`)**: Memindahkan state `dark` dan fungsi `toggleTheme()` (dengan `try/catch` pada `localStorage`) ke `<nav x-data>` agar `aria-label` dan `title` tombol desktop serta mobile tetap sinkron saat ukuran layar berubah.

## [1.44.0] - 2026-12-31

### Ditambahkan
- **Pengaturan Kelembagaan PPID (`ManageSettings`, `PageController`, `ppid.blade.php`)**: Menambahkan tab `PPID` untuk SK Tim PPID (nomor dan berkas PDF maks 5 MB), tautan portal PPID induk dinamis, profil/struktur PPID, maklumat pelayanan, SOP permohonan/keberatan/sengketa, serta daftar informasi dikecualikan dan ringkasan uji konsekuensi. Halaman `/ppid` kini menampilkan ringkasan dokumen DIP dan status permohonan tahun berjalan tanpa data pribadi pemohon.
- **SLA 10 Hari Kerja PPID (`InformationRequest`, `InformationRequestsTable`, `InformationRequestController`)**: Menambahkan perhitungan jatuh tempo `dueAt()` (10 hari kerja), status keterlambatan `isOverdue()`, kolom badge `Jatuh Tempo SLA` di panel admin, dan field `due_at`/`is_overdue` pada respons lacak tiket.
- **Persetujuan Privasi Eksplisit (`layanan.blade.php`, `ppid.blade.php`, `ServiceRequestController`, `InformationRequestController`)**: Menambahkan checkbox `privacy_consent` wajib dengan validasi `accepted`, `aria-invalid`, dan pesan galat di bawah kolom terkait.
- **Audit Trail Aman UU PDP (`Auditable`, `Citizen`, `Family`, `ServiceRequest`, `Complaint`, `InformationRequest`)**: Mengaktifkan pencatatan `Auditable` pada data kependudukan, layanan, pengaduan, dan PPID sekaligus menyaring kolom sensitif (`nik`, `kk_number`, `head_nik`, `phone`, `applicant_*`, `email`, `address`, `electricity_id`, `photo_kk`, `form_data`, `letter_payload`, token/hash TTE, serta awalan `illness_*`, `disability_*`, dan `income_*`).
- **Kategori Potensi `BUMDes` (`VillagePotential`)**: Menambahkan kategori dan gaya lencana `BUMDes` pada direktori Potensi Desa.

### Diubah
- **Penyimpanan Privat Berkas Jawaban PPID (`InformationRequestForm`, `InformationRequestController`, `InformationRequest`)**: Memindahkan unggahan baru `response_file` ke disk `local` (`private`) dengan fallback baca disk `public` untuk berkas lama, header `Cache-Control: no-store, private` serta `X-Content-Type-Options: nosniff`, dan penghapusan berkas fisik saat record dihapus.
- **Tautan Footer & Aksesibilitas Tab PPID (`layouts/app.blade.php`, `ppid.blade.php`)**: Menautkan link PPID footer ke pengaturan portal PPID induk (fallback tetap ke `PPID Sinjai`), menambahkan teks `sr-only` `(buka di tab baru)` pada 5 tautan eksternal footer, serta melengkapi tab PPID dengan `id`, `aria-controls`, `role="tabpanel"`, `aria-labelledby`, `tabindex`, dan navigasi panah keyboard.
- **Sinkronisasi `sitemap.xml` & `robots.txt` (`SitemapController`, `sitemap.blade.php`)**: Menambahkan `/agenda` dan `/survei`, memakai `lastmod` aktual untuk `/pengumuman` dan `/publikasi`, serta menambahkan `Disallow` untuk `/verifikasi/`, `/cari`, dan endpoint lacak/unduh.

### Diperbaiki
- **Anonimisasi & Hardcode Ekspor Dataset (`DatasetController`, `DatasetForm`)**: Menghapus kolom `rt_rw` dan `disability_type` (sekaligus bug atribut tidak ada di `Citizen`) serta menyaring ulang kolom dataset lama dengan whitelist, menghapus default `Kalamang` dan segmen nama file ganda `desa_desa`, serta menjadikan tahun default dan kop Excel dinamis.
- **Hardcode Portal PPID Daerah (`ppid.blade.php`)**: Menghapus tautan hardcoded `Portal PPID Sinjai` pada halaman `/ppid` dan menggantinya dengan tautan dinamis dari pengaturan.
- **Pembaruan Tes Otomatis (`tests/Feature/*`)**: Menyesuaikan `InformationRequestTest`, `DatasetTest`, `AuditLogTest`, `SEOTest`, `ServiceStandardizationTest`, `ServiceRequestTteTest`, `ServiceRequestAttachmentTest`, dan `PublicFormSecurityTest`.

## [1.43.6] - 2026-12-31

### Diubah
- **Penyesuaian Tampilan & Kejelasan Halaman Publik (`resources/views/`)**: Menyeragamkan target sentuh minimal `44px` (`min-h-11`), kontras WCAG AA `4.5:1`, angka `tabular-nums`, viewport `dvh`, escaping deskripsi kartu, serta teks tombol, tab, empty state, dan breadcrumb di seluruh halaman publik.
- **Standarisasi Meta Description**: Menyesuaikan panjang deskripsi SEO seluruh halaman publik ke rentang 120 sampai 155 karakter.
- **Panel Admin Filament (`app/Filament/`, `AdminPanelProvider`, `resources/views/filament/`)**: Membuat seluruh grid, tab, dan `CheckboxList` responsif di layar ponsel, menambahkan `tel()` dan `inputmode` yang sesuai, menghapus 184 `helperText` dan 29 deskripsi section redundan, menerjemahkan status `AuditLogResource` ke bahasa Indonesia, serta menyeragamkan label `Draf`, `Username`, `Alamat IP`, `RT/RW`, dan badge ketersediaan berkas `Dataset`.
- **Komponen Reusable**: Memperbarui `page-header`, `empty-state`, `success-modal`, `public-info-widget`, `agendas/partials/card`, `attachments-list`, dan `tte-status` agar memiliki semantik heading berurutan, fokus keyboard, pengumuman `aria-live`, dan teks yang lebih ringkas.
- **Dokumentasi & Penyederhanaan Prosa**: Merapikan prosa `CRON.md`, `DESIGN.md`, `GEMINI.md`, serta menghapus filler, kalimat pasif, dan em-dash pada teks antarmuka publik dan admin.

### Diperbaiki
- **Bug Scroll-Lock Modal Potensi & Lembaga Desa (`potensi.blade.php`, `institutions/index.blade.php`)**: Mengikat `x-effect` pengunci scroll pada `modalOpen` agar halaman kembali bisa digulir setelah modal ditutup, menambahkan pemulihan fokus keyboard, serta memakai `aspect-video` murni di modal potensi desa.
- **Rasio & Fokus Modal Lainnya (`officials/index`, `galleries/index`, `home`, `pages/layanan`)**: Menambahkan pengembalian fokus pada seluruh dialog dan lightbox, memakai `object-contain` di lightbox aparatur, melonggarkan tinggi video pada layar ponsel landscape, dan membenahi penutupan blok JS modal pengajuan layanan.
- **Ikon & Tautan Rusak di Admin (`FamilyForm`, `ServiceRequestForm`, `ComplaintForm`, `InformationRequestForm`)**: Mengganti tag Blade `<x-filament::icon>` mentah di `HtmlString` dan ikon Font Awesome yang tidak dimuat di Filament dengan helper `renderPhotoLink()` serta gaya warna `color-mix` / `light-dark` ramah mode gelap dengan `rel="noopener noreferrer"`.
- **Default Tingkat Jabatan Aparatur (`OfficialForm`)**: Menghapus `default(4)` pada `Tingkat Jabatan` agar admin memilih tingkat secara eksplisit karena Kepala Dusun disinkronkan dari menu Dusun.
- **Keamanan Login & Sesi Idle (`Login`, `AdminPanelProvider`)**: Menghapus `tabindex="1"` positif, mengganti placeholder `admin`, menambahkan `autocomplete="username"`, menambahkan peringatan `?timeout=1` saat logout idle di sisi klien, dan mencegah duplikasi awalan `Desa ` pada judul panel.
- **Aset Tidak Terpakai & Skrip Aksesibilitas**: Menghapus `public/img/bupati_wakil_sinjai.png` dan `public/img/meta.png`, menghapus gerakan hover yang mengganggu pada tombol dan tautan, serta mengunci SHA commit skrip `a11y-sinjaikab`.

## [1.43.5] - 2026-12-30

### Ditambahkan
- **Mode *Merge* Impor Excel Keluarga & Penduduk (`ImportMergeHelper`, `ListFamilies`, `ListCitizens`)**: Menambahkan toggle **Pertahankan data lama jika kolom kosong** (aktif bawaan) pada modal `Import Excel` agar pembaruan berdasarkan `No KK`/`NIK` melewati kolom yang tidak ada atau sel kosong di Excel tanpa menimpa data lama admin (termasuk mencegah reset angka ke `0`, `null`, `family_member_count`, dan `status`). Dilengkapi unit test `ImportMergeHelperTest`.

### Diperbaiki
- **Pesan Validasi Unggahan Berkas Bahasa Indonesia (`lang/id/validation.php`, `VillagePotentialForm.php`)**: Menambahkan terjemahan `mimetypes`, `file`, `uploaded`, dan `dimensions` yang sebelumnya hilang agar pesan kesalahan tidak tampil mentah sebagai `validation.mimetypes`, serta memperjelas pesan dan petunjuk format foto (`JPG, PNG, atau WebP`, maksimal `2 MB`) pada unggahan foto Potensi Desa. Dilengkapi pengujian `test_mimetypes_validation_message_is_translated_in_indonesian`.

## [1.43.4] - 2026-12-28

### Diperbaiki
- **Jarak & Struktur Wrapper Beranda (`home.blade.php`)**: Memindahkan `<x-public-info-widget />` dan section **Sinergi Program** ke luar wrapper `<div>` **Galeri** (menjaga lightbox modal di dalam `x-data` galeri) agar tombol **Semua Galeri** memiliki padding bawah normal sebelum **Informasi Terkini** dan menghilangkan *double padding* sebelum footer.

## [1.43.3] - 2026-12-28

### Diperbaiki
- **Direktif `meta_robots` & Perlindungan Indeksasi (`layouts/app.blade.php`, `verifikasi-surat.blade.php`, `errors/404.blade.php`, `posts/index.blade.php`)**: Membaca `@yield('meta_robots')` pada layout utama (default `index, follow`) agar halaman pencarian `/cari` memakai `noindex, follow`, menambahkan `noindex, follow` saat filter `?search=` aktif pada `/berita`, serta menambahkan `noindex, nofollow` pada halaman token verifikasi surat dan halaman `404` beserta `meta_description`.

### Ditambahkan
- **Ikon Aplikasi & Warna Tema Browser (`layouts/app.blade.php`)**: Menambahkan `<link rel="apple-touch-icon">` serta `<meta name="theme-color">` terpisah untuk mode terang (tervalidasi hex dari `primary_color`, fallback `#10b981`) dan mode gelap (`#020617`).

## [1.43.2] - 2026-12-28

### Diubah
- **Standarisasi Kode Model & Controller (`app/Models/*`, `app/Http/Controllers/*`)**: Memisahkan deklarasi multi-trait menjadi satu baris per trait pada 13 model, mengekstrak `Agenda::utcTimeRange()` untuk menghapus duplikasi rentang waktu kalender pada URL Google Calendar dan ekspor `.ics`, serta menambahkan tipe kembalian eksplisit dan tipe parameter `string $slug` pada 16 controller.
- **Sistem Desain & Dokumentasi (`DESIGN.md`, `.impeccable/design.json`)**: Menulis ulang `DESIGN.md` dengan frontmatter YAML token aktual (`Poppins`, `Inter`, aksen dinamis `emerald`, netral `slate`), delapan bagian kanonik, dan sidecar `.impeccable/design.json` berisi snippet komponen terisolasi.

### Diperbaiki
- **Aksesibilitas, Kontras, & Performa UI (`resources/css/app.css`, `resources/views/*`)**: Menambahkan tautan *skip-to-content* (`#main-content`), `alt="Logo Kabupaten Sinjai"`, aturan `@media (prefers-reduced-motion: reduce)`, pin versi `@alpinejs/intersect@3.14.1`, `loading="lazy"` pada gambar konten dan modal, `alt="" aria-hidden="true" fetchpriority="high"` pada latar hero berita, serta cincin fokus keyboard dan `:aria-pressed` pada tombol tipe grafik di `/statistik`.
- **Kontras & Skala Tipografi (`resources/views/*`, `resources/css/app.css`)**: Menaikkan 86 pasangan teks kontras rendah (`text-slate-400 dark:text-slate-500` menjadi `text-slate-500 dark:text-slate-400`), menaikkan 113 teks mikro (`text-[8px]` hingga `text-[10px]`) menjadi `text-[11px]`, dan memindahkan warna hex `.prose` ke token `var(--color-slate-*)`.
- **Responsivitas Layar Sentuh & Bahasa UI (`public-info-widget`, `galleries`, `home`, `layouts/app`, `agendas`, `apbdes`, `pengaduan`)**: Mengubah grid jadwal shalat ponsel menjadi `grid-cols-3 sm:grid-cols-5`, mencegah zoom otomatis Safari iOS pada input dengan `text-base sm:text-sm`, menampilkan caption galeri di layar sentuh tanpa perlu hover, memperbesar target sentuh tautan footer mobile, menyeragamkan label `Dasbor`, `Keluar`, `Masuk`, dan `Statistik Desa`, menghapus jargon `Siskeudes` di empty state APBDes, memadatkan pesan status pengaduan, serta menambahkan tombol reset pencarian pada empty state agenda.
- **Ketahanan Widget Jadwal Shalat (`PublicWidgetService`, `PublicWidgetTest`)**: Menaikkan batas waktu permintaan API MyQuran dari 2 detik ke 5 detik dan menyimpan cadangan jadwal terakhir selama 7 hari agar kartu Jadwal Shalat tetap tampil saat API sempat timeout.
- **Tes Otorisasi Agenda (`AgendaTest`)**: Menambahkan verifikasi akses `/admin/agendas` dan penegakan izin `AgendaPolicy` untuk pengguna terotorisasi maupun tanpa izin.

## [1.43.1] - 2026-12-19

### Ditambahkan
- **Jadwal Pemantauan Kesehatan Backup (`routes/console.php`)**: Menambahkan jadwal harian `backup:monitor` pukul 06:00 WITA (`withoutOverlapping`) menggunakan `Schedule::call` setelah backup database (02:00) dan file mingguan (Minggu 03:00) agar kegagalan atau keterlambatan arsip terdeteksi otomatis.

### Diperbaiki
- **Detail Masalah Notifikasi Backup Kritis (`HasTelegramNotification`)**: Menampilkan daftar kegagalan pemeriksaan dari `$this->event->failureMessages` pada notifikasi `UnhealthyBackupWasFoundNotification` ke Telegram serta menambahkan `htmlspecialchars` pada teks masalah dan pesan pengecualian untuk mencegah error format HTML.

## [1.43.0] - 2026-12-17

### Ditambahkan
- **Modul Agenda & Kalender Kegiatan (`Agenda`, `AgendaResource`, `AgendaController`, `/agenda`)**: Menambahkan manajemen agenda dan kalender kegiatan desa pada panel admin Filament serta halaman publik `/agenda` dengan tampilan kalender bulanan interaktif, daftar agenda, filter agenda tahunan, pencarian, status waktu (`Berlangsung`, `Akan Datang`, `Selesai`), ekspor iCalendar (`.ics`), tautan Google Calendar, bagikan WhatsApp, dan blok **Agenda Terdekat** di beranda.

### Diubah
- **Perapian Kartu Dokumen (`Document`, `documents/index.blade.php`)**: Memindahkan mapping gaya file, ukuran berkas, dan badge klasifikasi PPID ke model `Document`, merapikan badge kartu agar maksimal 2 pill, serta menambahkan tombol pratinjau **Lihat** untuk berkas PDF.

## [1.42.3] - 2026-12-16

### Diubah
- **Standarisasi Dokumentasi (`README.md`)**: Menyelaraskan struktur `README.md` menjadi empat bagian baku yaitu `Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi`, dan `Perintah Operasional Utama`.

## [1.42.2] - 2026-12-16

### Ditambahkan
- **Auto Logout Idle Panel Admin (`AdminIdleTimeout`, `AdminPanelProvider`, `config/session.php`, `AdminIdleTimeoutTest`)**: Menambahkan middleware batas waktu idle sesi admin (`ADMIN_IDLE_TIMEOUT=30` menit), pemantau aktivitas lintas tab berbasis `localStorage` di sisi klien, serta notifikasi `Sesi admin berakhir` saat otomatis keluar ke halaman login.

## [1.42.1] - 2026-12-16

### Ditambahkan
- **Media Sosial TikTok (`ManageSettings`, `app.blade.php`, `kontak.blade.php`)**: Menambahkan pengaturan `TikTok URL` (`social_tiktok`) di panel admin, ikon footer, halaman kontak, serta pembaruan `sameAs` skema JSON-LD agar menyertakan YouTube dan TikTok.
- **Video Facebook & YouTube Shorts di Galeri (`Gallery`, `GalleryForm`, `GalleryVideoTest`)**: Menambahkan dukungan tautan video Facebook (`facebook.com` dan `fb.watch`), YouTube Shorts (`youtube.com/shorts/...`), validasi sumber tautan video, serta unggahan thumbnail opsional untuk video.

### Diperbaiki
- **Filter & Tampilan Galeri (`GalleryController`, `galleries/index.blade.php`, `home.blade.php`)**: Mengubah filter `Semua`, `Foto`, dan `Video` di `/galeri` menjadi filter sisi server (`?type=foto` dan `?type=video`) agar akurat lintas halaman paginasi, memusatkan ekstraksi URL embed di model `Gallery`, menghapus `text-[10px]`, serta menyeragamkan tombol filter.

## [1.42.0] - 2026-12-14

### Ditambahkan
- **Formulir Permohonan Informasi PPID (`/ppid`)**: Menambahkan modul pengajuan permohonan informasi publik daring (`InformationRequest`, `InformationRequestController`, tabel `information_requests`), pelacakan status tiket `PPID-YYYYMMDD-XXXXXX` tanpa mengekspos data pribadi pemohon, pengunduhan berkas jawaban digital, serta resource admin Filament `InformationRequestResource` di grup Layanan (`InformationRequestTest`).

### Diperbaiki
- **Halaman PPID & Arsip Dokumen (`ppid.blade.php`, `documents/index.blade.php`)**: Menempatkan formulir permohonan dan pelacakan di atas klasifikasi informasi, menambahkan pengingat pemeriksaan `Arsip Dokumen` sebelum mengisi formulir, menambahkan baris ajakan `Ajukan Informasi` menuju `/ppid` di bawah daftar dokumen, menghapus ukuran teks arbitrer, serta menyempurnakan tampilan mode gelap.
- **Konsistensi Tombol Publik**: Menyeragamkan tombol aksi utama pada halaman `ppid`, `buku_tamu`, `pengaduan`, `layanan`, `cari`, `faq`, dan `dokumen` (`min-h-11`, `rounded-xl`, `text-sm font-bold`, `disabled:cursor-not-allowed`, dan `focus-visible:ring-offset-2`).

## [1.41.1] - 2026-12-14

### Ditambahkan
- **Daftar & Filter Status Pengaduan Publik (`/pengaduan`)**: Menambahkan tab `Daftar Pengaduan` lengkap dengan ringkasan jumlah dan filter status (`Semua`, `Menunggu`, `Diproses`, `Selesai`), pagination, serta penyembunyian identitas dan nomor tiket pelapor demi privasi (`ComplaintController`, `pengaduan.blade.php`, `ComplaintFilterTest`).

### Diperbaiki
- **Halaman Lihat Survei Kepuasan (`ServiceSurveyInfolist`)**: Memperbaiki tata letak section agar tampil lebar penuh di Filament v4 (`columns(1)` + `columnSpanFull()`), menambahkan badge `Nilai IKM`, serta pewarnaan skor 9 unsur pelayanan.
- **Form Publik & Validasi Survei (`layanan.blade.php`, `survei.blade.php`, `buku_tamu.blade.php`, `ServiceSurveyController`)**: Merapikan responsivitas tab, menyeragamkan catatan privasi, menghapus ukuran teks arbitrer, menyederhanakan copy modal pengajuan, serta mewajibkan pilihan layanan pada form survei (hanya `Saran dan Masukan` yang opsional).
- **Filter Notifikasi Error CLI (`bootstrap/app.php`)**: Mengecualikan error dari sesi CLI interaktif (`tinker` dan `php -r`) agar tidak mengirim alert `SYSTEM ERROR` palsu ke Telegram.

## [1.41.0] - 2026-12-14

### Ditambahkan
- **Survei Kepuasan Masyarakat (`/survei`)**: Menambahkan modul SKM standar 9 unsur PermenPAN-RB Nomor 14 Tahun 2017 lengkap dengan perhitungan Nilai IKM, Mutu Pelayanan (`A` sampai `D`), profil responden (`Usia`, `Pendidikan Terakhir`, `Pekerjaan`, `Jenis Kelamin`), serta resource admin Filament `ServiceSurveyResource` di grup Layanan.
- **Widget Informasi Harian Beranda**: Menambahkan widget Cuaca BMKG (pemetaan statis kode wilayah `adm4` 80 desa dan kelurahan di Kabupaten Sinjai), Gempa Terkini BMKG (`WITA`), dan Jadwal Shalat Kabupaten Sinjai melalui endpoint asinkron `/api/widgets/public-info` dengan cache server.

### Diperbaiki
- **Navigasi Publik & Peta Situs (`app.blade.php`, `peta_situs.blade.php`)**: Menambahkan `aria-current="page"` pada tautan aktif desktop, menyelaraskan tinggi tombol dropdown (`py-2`), memperbaiki label tombol tema desktop (`Mode Gelap atau Terang`), serta menautkan `/survei` di menu Layanan dan Peta Situs.

## [1.40.8] - 2026-12-12

### Ditambahkan
- **Tombol Reset Zoom Peta (`peta.blade.php`)**: Menambahkan tombol kontrol `Reset Zoom` (`fa-expand`) di pojok kiri atas peta dan helper `fitDefaultBounds()` agar pengguna dapat kembali ke zoom batas wilayah default.

## [1.40.7] - 2026-12-12

### Diperbaiki
- **Prioritas Zoom Awal Peta (`peta.blade.php`)**: Memprioritaskan `villageBoundaryLayer` sebelum marker fasilitas pada `fitBounds` awal (serta membatasi `maxZoom: 16` pada fallback marker) agar garis batas luar desa tetap terlihat saat poligon dusun belum tersedia.

## [1.40.6] - 2026-12-12

### Diperbaiki
- **Kontras Peta Mode Gelap (`peta.blade.php`)**: Menyesuaikan warna garis batas luar desa secara dinamis (`#f8fafc` di mode gelap, `#0f172a` di mode terang) lewat `MutationObserver`, serta menambahkan tema gelap untuk kontrol zoom/layer, attribution, dan tooltip Leaflet.

## [1.40.5] - 2026-12-12

### Diperbaiki
- **Proporsi Ukuran Popup Peta (`peta.blade.php`)**: Menyesuaikan ukuran popup peta dusun dan fasilitas umum (`maxWidth: 260`, `min-w-44`, margin `.leaflet-popup-content` `12px 16px`, judul `text-sm`, dan teks isi `text-xs`) agar nyaman dibaca.

## [1.40.4] - 2026-12-12

### Diperbaiki
- **Penyeragaman Peta Spasial dan Perapian Popup (`peta.blade.php`)**: Menghapus kartu `Detail Wilayah` yang menduplikasi isi popup, menyatukan alur klik polygon dan klik daftar wilayah via `selectDusun()`, menambahkan tooltip *hover*, efek sorot, `scrollWheelZoom` pintar, auto-scroll daftar serta peta mobile, dan memperkecil ukuran popup (`maxWidth: 230`).

## [1.40.3] - 2026-12-12

### Diperbaiki
- **Outline Polygon Peta (`peta.blade.php`)**: Menyembunyikan kotak outline fokus bawaan Chrome pada polygon batas dusun saat diklik di halaman `/peta`.

## [1.40.2] - 2026-12-11

### Diperbaiki
- **Label Tingkat Jabatan Aparatur (`OfficialForm`)**: Mengubah label tingkat 3 menjadi `Tingkat 3 - Kasi atau Kaur` agar sesuai struktur pemerintahan desa tanpa istilah `Kabag`.
- **Modal Struktur Organisasi (`officials/index.blade.php`)**: Mengaktifkan tombol bagan di layar mobile, memasang handler *drag-to-pan*, melengkapi `aria-labelledby`, menambahkan state `isExporting` pencegah klik ganda ekspor PDF, serta merapikan tata letak header modal mobile dan pemisah judul `Periode`.
- **Responsivitas Halaman Publik (`idm.blade.php`, `faq.blade.php`, `404.blade.php`)**: Menambahkan penjelasan singkat IDM dan SDGs Desa serta perapian tabel riwayat mobile pada `/idm`, mengubah filter kategori `/faq` menjadi 1 baris geser horizontal di mobile, serta menyederhanakan tampilan halaman 404 dengan ikon Font Awesome Free (`fa-compass`).

### Dokumentasi
- **Pembaruan Daftar Fitur (`README.md`)**: Menambahkan Indeks Desa, PPID Pelaksana, Tanya Jawab, Kebijakan Privasi, Peta Situs, dan Pencarian Global.

## [1.40.1] - 2026-12-11

### Diubah
- **Pengalihan Global Form Admin (`AdminPanelProvider`, `CreateVillageIndex`, `EditVillageIndex`)**: Menetapkan pengalihan otomatis ke halaman tabel (`index`) setelah membuat atau mengubah data di seluruh resource Filament melalui `resourceCreatePageRedirect('index')` dan `resourceEditPageRedirect('index')`, serta menghapus override `getRedirectUrl()` yang redundan pada modul Indeks Desa.

### Diperbaiki
- **Ikon & Format Perangkat Notifikasi Telegram (`AuditLogResource`, `AppServiceProvider`, `AuditLogTest`)**: Menambahkan `AuditLogResource::deviceIcon()` agar notifikasi Telegram menampilkan ikon `📱` untuk perangkat seluler (`Android`, `iPhone`, `iPad`) dan `🖥` untuk desktop, serta memperbarui format `parseUserAgent()` menjadi `OS • Browser`.

## [1.40.0] - 2026-12-11

### Ditambahkan
- **Modul Multi-Year Indeks Desa (`VillageIndex`, `VillageIndexPolicy`, `VillageIndexResource`, `idm.blade.php`, `PageController`, `AppServiceProvider`, migrasi `create_village_indices_table`, `GlobalSearchAndComplianceTest`)**: Menambahkan pengelolaan capaian Indeks Desa Membangun dan SDGs Desa multi-tahun di grup menu `Profil` (beserta normalisasi input desimal berkoma/bertitik dan redirect ke daftar tabel) serta halaman publik `/idm` yang terintegrasi ke menu `Profil`, `/peta-situs`, dan `/sitemap.xml`.

### Diperbaiki
- **Pemetaan Perangkat Notifikasi Login Telegram (`AuditLogResource`, `AppServiceProvider`, `AuditLogTest`)**: Menggunakan `AuditLogResource::parseUserAgent()` pada notifikasi Telegram login berhasil dan gagal agar menampilkan nama browser dan platform secara ringkas (`Browser di Platform`), termasuk deteksi `Opera`, `CriOS`, dan `FxiOS`.

## [1.39.1] - 2026-12-11

### Diperbaiki
- **Responsivitas Footer, Input Pencarian Mobile, dan Perapian Copywriting (`layouts/app.blade.php`, `faq.blade.php`, `cari.blade.php`, `kebijakan_privasi.blade.php`, `ppid.blade.php`, `FaqData`)**: Merapikan tata letak bottom bar footer pada layar mobile dan tablet (`lg:flex-row`), mencegah zoom otomatis pada input pencarian mobile (`text-base sm:text-sm`), mereset item accordion saat mengetik kata kunci, serta menyeragamkan copywriting halaman Kebijakan Privasi, Tanya Jawab, dan PPID agar lebih ringkas dan langsung ke inti.

## [1.39.0] - 2026-12-11

### Ditambahkan
- **Halaman Tanya Jawab, Peta Situs, RSS Feed, dan PPID Pelaksana (`FaqData`, `faq.blade.php`, `peta_situs.blade.php`, `feed.blade.php`, `ppid.blade.php`, `PageController`, `SearchController`, `SitemapController`, `AppServiceProvider`, `layouts/app.blade.php`, `sitemap.blade.php`, `GlobalSearchAndComplianceTest`)**: Menambahkan halaman `/faq` dengan skema `FAQPage` dan integrasi pencarian global `/cari`, halaman `/peta-situs` untuk navigasi pengunjung, endpoint `/feed` berformat RSS 2.0, serta halaman `/ppid` untuk klasifikasi informasi publik dan alur permohonan informasi.

## [1.38.1] - 2026-12-09

### Diperbaiki
- **Penanganan Pesan Error Request Panel Admin (`AdminPanelProvider`)**: Menambahkan notifikasi error khusus per kode status HTTP (`403`, `404`, `413`, `419`, `500`, `503`, serta fallback default) agar pesan kendala saat menyimpan atau memuat data Livewire lebih informatif dan solutif.

## [1.38.0] - 2026-12-08

### Diubah
- **Standarisasi Kategori Potensi Desa (`VillagePotential`, `VillagePotentialForm`, `potensi.blade.php`, migrasi `merge_umkm_potential_categories_in_village_potentials_table`)**: Menggabungkan kategori `UMKM` dan `Industri Kreatif` menjadi `UMKM & Ekonomi Kreatif`, menambahkan kategori `Perikanan & Kelautan`, serta menampilkan tab kategori secara dinamis berdasarkan data yang tersedia.
- **Penghapusan Urutan Form Layanan (`ServiceForm`)**: Menghapus kolom `sort_order` yang tidak diperlukan pada form layanan.

### Diperbaiki
- **Placeholder Formulir Admin (`Login`, `PublicFacilityForm`, `EditServiceRequest`)**: Menambahkan contoh placeholder riil pada kolom kata sandi login, alamat fasilitas umum, dan alasan penolakan permohonan layanan.

## [1.37.1] - 2026-12-08

### Diperbaiki
- **Skala Tipografi Heading & Subjudul Pencarian (`home.blade.php`, `page-header.blade.php`, `apbdes/index.blade.php`, `cari.blade.php`)**: Menyeragamkan ukuran heading section beranda ke `text-3xl sm:text-4xl md:text-5xl`, menurunkan header `h1` halaman dalam ke `text-3xl sm:text-4xl lg:text-5xl`, `h2` APBDes ke `text-2xl sm:text-3xl md:text-4xl`, serta meringkas subjudul hero halaman `/cari`.

## [1.37.0] - 2026-12-08

### Ditambahkan
- **Pencarian Global, Sinergi Program, & Estimasi Waktu Layanan (`SearchController`, `cari.blade.php`, `home.blade.php`, `layanan.blade.php`, `Service`, `ServiceForm`, `ServicesTable`, migrasi `add_estimated_time_to_services_table`, `GlobalSearchAndComplianceTest`)**: Menambahkan halaman pencarian global `/cari` beserta tautan di navigasi, section `Sinergi Program` di beranda, kolom `estimated_time` pada layanan, penegasan layanan gratis, serta tabel **Waktu Penyelesaian Layanan** di `/layanan`.

## [1.36.4] - 2026-12-08

### Diperbaiki
- **Penyeragaman Input Jadwal Publikasi & Pengurutan Berita (`AppServiceProvider`, `PostForm`, `AnnouncementForm`, `DocumentForm`, `ServiceRequestForm`, `PostsTable`, `AnnouncementsTable`, `HomeController`, `PostController`, `AnnouncementController`)**: Menyeragamkan seluruh komponen `DatePicker` dan `DateTimePicker` ke picker bawaan browser (`seconds(false)` pada `DateTimePicker`), menambahkan kolom badge status tayang (`Tayang`, `Terjadwal`, `Draft`) pada tabel berita dan pengumuman, serta mengurutkan penayangan publik berdasarkan `published_at`.

## [1.36.3] - 2026-12-08

### Diperbaiki
- **Tampilan Badge Jabatan Panjang (`officials/index.blade.php`)**: Mengubah badge jabatan menjadi `rounded-xl` dengan `leading-snug`, `max-w-full`, dan `break-words` agar jabatan panjang tetap rapi pada kartu grid mobile maupun desktop.

## [1.36.2] - 2026-12-08

### Diperbaiki
- **Tata Letak Direktori Dusun (`pages/profil.blade.php`)**: Menghapus subjudul ekstra di bawah judul section agar konsisten dengan section lain, serta menambahkan `items-start` dan grid 2 kolom saat jumlah dusun tepat 4 agar kartu tidak meregang tidak rata.

## [1.36.1] - 2026-12-08

### Diperbaiki
- **Responsivitas Modal, Navigasi Mobile, & Format Tanggal (`profil.blade.php`, `potensi.blade.php`, `institutions/index.blade.php`, `layanan.blade.php`, `layouts/app.blade.php`, `documents/index.blade.php`, `statistics/index.blade.php`, serta pemanggilan `translatedFormat`)**: Menyamakan section Direktori Dusun di `/profil`, memperbaiki responsivitas modal (`max-h-[90dvh]`, `min-h-0`, `break-words`, tombol tutup `w-11 h-11`), menghapus sorotan aktif pada tombol induk menu mobile, menghapus header ganda di luar card grafik `/statistik`, serta menambahkan `->locale('id')` pada seluruh pemformatan tanggal Indonesia.

## [1.36.0] - 2026-12-08

### Ditambahkan
- **Sinkronisasi Kepala Dusun & Direktori Dusun, RW, dan RT (`Dusun`, `Official`, `DusunForm`, `DusunsTable`, `PageController`, `profil.blade.php`, migrasi `add_source_to_officials_table` & `add_directory_columns_to_dusuns_table`, `DusunOfficialSyncTest`)**: Menambahkan sinkronisasi otomatis `head_name` dusun ke aparatur tingkat 4 (`source = 'dusun'`) serta kolom `head_phone`, `rt_rw_directory`, `show_public_contacts`, dan tampilan direktori Dusun, RW, dan RT di `/profil`.

### Diubah
- **Penyederhanaan Tampilan APBDes (`apbdes/index.blade.php`)**: Menghapus tombol accordion `Sembunyikan`, badge `Siskeudes` berulang di kartu ringkasan, sub-header ganda, dan kartu bertumpuk per pos anggaran menjadi daftar ringkas per kategori.
- **Pengaturan Identitas Desa (`ManageSettings`)**: Menambahkan timeout request wilayah `emsifa.com`, reset kolom wilayah turunan via `afterStateUpdated`, serta menggunakan placeholder contoh umum.

### Diperbaiki
- **Sambutan Kades, Empty State, & Dropdown Dokumen (`home.blade.php`, `documents/index.blade.php`, `buku_tamu.blade.php`)**: Memperbaiki fallback konten sambutan kades di beranda dengan pemeriksaan HTML kosong, menghapus subjudul empty state statistik yang mengulang judul, memperbaiki tampilan panah dropdown di `/dokumen`, serta menyeragamkan placeholder `Dinas Kominfo` di buku tamu.

## [1.35.14] - 2026-12-08

### Diubah
- **Penataan Menu, Skrip Deploy, & Teks Publik (`PublicFacilityResource`, `AdminPanelProvider`, `deploy.sh`, `home.blade.php`, `layouts/app.blade.php`, `components/page-header.blade.php`)**: Memindahkan `Fasilitas Umum` ke grup `Master`, menambahkan skip cache rebuild di `deploy.sh` saat tidak ada commit baru, menyamakan deskripsi footer dengan `meta_description`, menyelaraskan styling section `Akses Layanan Cepat`, memperlebar kontainer judul hero (`max-w-5xl`), serta menyamakan `meta_description` subhalaman dengan subjudul hero.

### Diperbaiki
- **Empty State & Placeholder Sambutan (`ManageSettings`, view publik)**: Mempersingkat teks empty state statistik, menghapus subjudul empty state yang mengulang judul, serta mempersingkat placeholder sambutan kades.

## [1.35.13] - 2026-12-08

### Diubah
- **Meta Description Beranda (`home.blade.php`, `SEOTest`)**: Mengubah `meta_description` beranda menjadi `Portal Informasi dan Layanan Digital Desa ..., Kecamatan ..., Kabupaten ....` serta memperbarui pengujian `SEOTest`.

## [1.35.12] - 2026-12-07

### Perbaikan
- **Empty State Indikator Statistik (`statistics/index.blade.php`)**: Menampilkan `x-empty-state` (`Indikator Statistik Belum Tersedia`) ketika kategori statistik belum tersedia alih-alih merender dropdown dan sidebar kategori kosong.

## [1.35.11] - 2026-12-07

### Perbaikan
- **Placeholder Sambutan Kades (`ManageSettings`)**: Menambahkan placeholder contoh isian pada kolom `Isi Sambutan Kades`.

## [1.35.10] - 2026-12-07

### Perbaikan
- **Pengaman Kata Sandi Seeder Production (`DefaultDataSeeder`)**: Mewajibkan `SEED_ADMIN_PASSWORD` pada `.env` saat membuat akun `super_admin` baru di lingkungan `production` agar tidak menggunakan kata sandi acak yang tidak terduga.
- **Pesan Error Gagal Login (`Login`)**: Memperbarui pesan error kegagalan autentikasi menjadi `Username atau kata sandi salah.` karena key translasi `filament-panels::pages/auth/login.messages.failed` tidak tersedia di Filament v4.

## [1.35.9] - 2026-12-07

### Perbaikan
- **Cooldown Notifikasi Error Telegram (`SystemMonitorNotification`, `bootstrap/app.php`)**: Menambahkan pembatasan frekuensi notifikasi `SYSTEM ERROR` berbasis berkas lock di `storage/framework/cache/` (jeda 5 menit per exception identik) agar gangguan koneksi database sementara tidak membanjiri Telegram.

## [1.35.8] - 2026-12-07

### Perbaikan
- **Perataan Bagan SOTK (`officials/index.blade.php`)**: Mengubah `.sotk-zoom-wrapper` ke `display: flex`, `.sotk-zoom-content` ke `margin: auto` dengan `transform-origin: top center`, serta memusatkan posisi gulir horizontal saat modal bagan struktur organisasi dibuka.

## [1.35.7] - 2026-12-07

### Perbaikan
- **Generalisasi Placeholder Formulir (`ManageSettings`, `ManageProfile`, `DusunForm`, `FamilyForm`, `CitizenForm`, `PublicFacilityForm`, `VillagePotentialForm`)**: Mengganti seluruh placeholder yang menyebut nama desa atau dusun tertentu (`Tompobulu`, `pemdes.tompobulu`, `Karawa`) menjadi contoh umum.

## [1.35.6] - 2026-12-07

### Perbaikan
- **Penghapusan Notifikasi Perubahan Pengaturan (`AppServiceProvider`, `SettingChangeNotifier`)**: Menghapus pengiriman notifikasi Telegram `PENGATURAN DIUBAH` beserta layanan `SettingChangeNotifier` dan listener `Setting::updated`.

## [1.35.5] - 2026-12-06

### Perbaikan
- **Perapian Isi Notifikasi Telegram Backup (`HasTelegramNotification`)**: Menghapus baris label tipe yang berulang di bawah judul notifikasi ketika cakupan backup (`Backup Database`, `Backup Berkas`, atau `Backup Lengkap`) sudah tercantum pada judul pesan.

## [1.35.4] - 2026-12-06

### Perbaikan
- **Konteks Notifikasi Telegram Backup (`BackupNotificationAggregator`, `HasTelegramNotification`, `AppServiceProvider`)**: Membedakan judul dan label tipe pada notifikasi Telegram berdasarkan cakupan `backup:run` (`--only-db` menjadi `Backup Database`, `--only-files` menjadi `Backup Berkas`, dan backup penuh menjadi `Backup Lengkap`) agar jadwal backup harian dan mingguan mudah dibedakan.

## [1.35.3] - 2026-12-06

### Perbaikan
- **Format Bulan Notifikasi Telegram (`TelegramHelper`)**: Menggunakan `locale('id')->translatedFormat('d M Y, H:i')` pada footer notifikasi Telegram agar nama bulan tampil dalam bahasa Indonesia.

## [1.35.2] - 2026-12-05

### Fitur
- **Notifikasi Telegram Backup Gabungan (`BackupNotificationAggregator`, `HasTelegramNotification`, `config/backup.php`)**: Mengaktifkan notifikasi Telegram saat backup berhasil dan menggabungkan laporan disk `local` serta `google` menjadi satu pesan ringkasan Telegram (`BACKUP SUKSES`, `BACKUP SEBAGIAN GAGAL`, atau `BACKUP GAGAL`).

## [1.35.1] - 2026-12-05

### Perbaikan
- **Kompatibilitas `composer.lock` PHP 8.3**: Mengunci ulang `composer.lock` menggunakan PHP 8.3 (`spatie/laravel-backup` 10.3.3, `spatie/db-dumper` 4.1.1, dan paket `symfony/*` 7.4.x) agar `composer install` pada skrip `deploy.sh` di server Hostinger (`/opt/alt/php83/usr/bin/php`) berjalan tanpa konflik versi PHP.

## [1.35.0] - 2026-12-05

### Keamanan
- **Penguatan Header & Proxy (`public/.htaccess`, `SecurityHeaders`, `bootstrap/app.php`)**: Menghapus header CSP duplikat dari `public/.htaccess`, menerapkan header keamanan non-CSP pada `/admin*` dan `/livewire*`, serta menambahkan konfigurasi `TRUSTED_PROXIES`.
- **Pembaruan Dependensi & Kredensial Seeder (`composer.lock`, `DefaultDataSeeder`)**: Memperbarui `filament/*` (`4.17.4`), `dompdf/dompdf` (`3.1.6`), `laravel/framework` (`12.75.0`), `ueberdosis/tiptap-php`, dan `symfony/*` hingga 0 advisori `composer audit`, serta menghapus kata sandi bawaan hardcoded di `DefaultDataSeeder`.
- **Sanitasi HTML Server-Side (`HtmlSanitizer`, Blade views)**: Menambahkan `App\Support\HtmlSanitizer` berbasis `symfony/html-sanitizer` dan menerapkannya pada seluruh tampilan publik yang merender konten `RichEditor`.

## [1.34.7] - 2026-12-05

### Perbaikan
- **Perapian Label Pengaturan (`ManageSettings`)**: Mengubah label tab `Tampilan & Tema` menjadi `Tema` dan label warna `Emerald Bawaan` menjadi `Emerald`.

## [1.34.6] - 2026-12-05

### Perbaikan
- **Standarisasi Form Card Filament (19 berkas `*Form.php`)**: Menyeragamkan seluruh form admin dengan membungkus form polos ke dalam `Section::make(...)->columnSpanFull()`, melengkapi `->columnSpanFull()` pada `DusunForm` dan `StatisticCategoryForm`, serta menghilangkan card bersarang di dalam `Tabs` menggunakan `->contained(false)` pada `CitizenForm`, `FamilyForm`, `ServiceRequestForm`, dan `ServiceForm`.

## [1.34.5] - 2026-12-05

### Perbaikan
- **Penanda Tangan TTE Otomatis Kepala Desa (`LetterDocumentService`, `ManageSettings`, `EditServiceRequest`)**: Menghapus dropdown manual Pejabat Penanda Tangan pada tab Surat dan TTE sehingga penanda tangan TTE otomatis mengambil Kepala Desa aktif (`level = 1`).

## [1.34.4] - 2026-12-05

### Perbaikan
- **Widget Aksesibilitas Sinjai Statis (`ManageSettings`, `layouts/app.blade.php`, `SettingSeeder`, `A11yWidgetTest`)**: Menghapus switch dan pengaturan posisi widget aksesibilitas dari halaman Pengaturan sehingga skrip `a11y-sinjaikab` selalu dimuat statis di posisi `bottom-left`.

## [1.34.3] - 2026-12-03

### Perbaikan
- **Otorisasi Pratinjau Livewire (`routes/web.php`, `LivewirePreviewTest`)**: Menghapus fallback tanpa autentikasi pada `/livewire/preview-file/{filename}` sehingga unggahan sementara di `livewire-tmp/` hanya dapat diakses dengan URL bertanda tangan sah atau sesi pengguna terautentikasi.
- **Kebijakan CSP Mode Produksi (`SecurityHeaders.php`, `SecurityHeadersTest`)**: Membatasi sumber dev Vite (`http://*:5173`, `ws://*:5173`, `wss://*:5173`, dan `http:`) agar hanya aktif pada lingkungan `local`.
- **Format Kode Policy (`app/Policies/*Policy.php`)**: Merapikan urutan impor, spasi baris kosong, dan akhir berkas pada 25 berkas policy sesuai standar Laravel Pint.

## [1.34.2] - 2026-12-03

### Perbaikan
- **Metadata Paket Proyek (`composer.json`, `package.json`, `package-lock.json`)**: Memperbarui nama dan deskripsi paket proyek dari bawaan template ke identitas `cms-desa`.
- **Aset Gambar Pimpinan Daerah (`public/img/bupati_wakil_sinjai.png`)**: Menambahkan aset gambar potret pimpinan daerah Kabupaten Sinjai.

## [1.34.1] - 2026-12-03

### Fitur
- **Tautan Terkait Pemerintah Kabupaten Sinjai di Footer (`resources/views/layouts/app.blade.php`)**:
  - Menambahkan kolom **Tautan Terkait** pada footer yang memuat tautan ke **Pemkab Sinjai**, **Humas Sinjai**, **PPID Sinjai**, dan **Satu Data Sinjai** dengan atribut keamanan `rel="noopener noreferrer"` serta menyesuaikan grid desktop footer menjadi 6 kolom.

## [1.34.0] - 2026-12-03

### Fitur
- **Bagian Bupati dan Wakil Bupati di Beranda (`home.blade.php`, `public/img/bupati_sinjai.webp`, `public/img/wakil_bupati_sinjai.webp`)**:
  - Menambahkan bagian pimpinan daerah **Bupati & Wakil Bupati** pada halaman Beranda setelah menu Akses Layanan Cepat dan sebelum Sambutan Kepala Desa.
  - Menyediakan dua aset potret WebP teroptimasi beserta nama lengkap dan jabatan resmi dalam tata letak responsif 1 kolom di ponsel dan 2 kolom di layar lebih lebar dengan dukungan mode gelap.

## [1.33.5] - 2026-12-03

### Perbaikan
- **Rendering Hero Safari iOS (`home.blade.php`, `page-header.blade.php`)**: Menghapus elemen dekorasi latar `blur-3xl` pada hero beranda dan komponen header halaman guna mencegah munculnya artefak kotak hitam GPU compositing pada peramban Safari iOS.

## [1.33.4] - 2026-12-03

### Perbaikan
- **Tampilan Pembiayaan dan Deskripsi Hero APBDes (`resources/views/apbdes/index.blade.php`)**:
  - Menghapus pengulangan frasa `tersinkronisasi dari Siskeudes` pada deskripsi hero halaman APBDes.
  - Menyesuaikan tampilan kategori Pembiayaan tanpa realisasi BKU agar menampilkan pagu anggaran dan grafik berbasis anggaran tanpa menampilkan realisasi atau persentase nol.

## [1.33.3] - 2026-12-03

### Perbaikan
- **UI dan Konteks Halaman Publik APBDes (`APBDesController`, `resources/views/apbdes/index.blade.php`)**:
  - Menambahkan informasi tanggal pembaruan sinkronisasi Siskeudes (`$lastSyncedAt`) pada hero halaman APBDes tanpa menambah query basis data.
  - Menyesuaikan teks deskripsi hero, lencana kartu ringkasan (`Siskeudes`), badge kode rekening pada pos rincian, pesan *empty state*, serta penanganan status pos pagu nol atau pembiayaan.

## [1.33.2] - 2026-12-03

### Perbaikan
- **Aktivasi TTE BSrE dan Sinkronisasi Siskeudes Tanpa Switch (`ManageSettings`, `LetterDocumentService`, `SyncSiskeudesCommand`, `SettingSeeder`, `README.md`, `DatabaseSeederTest`, `ServiceRequestTteTest`, `SiskeudesSyncTest`)**:
  - Menghapus toggle `Aktifkan Fitur TTE BSrE` (`tte_enabled`) dan `Aktifkan Sinkronisasi Siskeudes` (`siskeudes_enabled`) dari halaman Pengaturan sehingga kedua fitur selalu aktif selama konfigurasi dan kode desa tersedia.
  - Memperbarui `LetterDocumentService::isGlobalTteEnabled()` agar selalu mengembalikan `true` dan menghapus pemeriksaan `siskeudes_enabled` dari `SyncSiskeudesCommand` beserta penyesuaian seeder, dokumentasi, dan pengujian terkait.

## [1.33.1] - 2026-12-03

### Perbaikan
- **Badge Halaman APBDes (`resources/views/apbdes/index.blade.php`)**: Mengganti teks badge hero `Data Terverifikasi` menjadi `Integrasi Siskeudes`.

## [1.33.0] - 2026-12-03

### Fitur
- **Integrasi Penuh APBDes dengan Siskeudes Monitoring API (`SiskeudesService`, `SiskeudesException`, `SyncSiskeudesCommand`, `routes/console.php`, `ManageSettings`, `ListBudgetRealizations`, `BudgetRealizationResource`, `BudgetCategoryResource`, `SiskeudesSyncTest`)**:
  - Menambahkan `SiskeudesService` beserta `SiskeudesException`, konfigurasi `services.siskeudes` di `config/services.php`, dan variabel lingkungan di `.env.example` untuk menarik dan mengagregasikan rincian anggaran (`4.*`, `5.1.`–`5.4.`, `6.*`) serta realisasi mutasi BKU dari Siskeudes Monitoring API.
  - Menambahkan migrasi `2026_12_03_092500_add_siskeudes_sync_columns_to_budget_realizations_table` (`source`, `external_code`, `synced_at`, dan indeks `budget_realizations_sync_lookup_idx`) beserta pembaruan model `BudgetRealization`.
  - Menambahkan perintah `siskeudes:sync` dan jadwal sinkronisasi otomatis harian pukul `05:00` di `routes/console.php`.
  - Menambahkan tab `Integrasi Siskeudes` pada `ManageSettings` untuk pengaturan `siskeudes_enabled`, `siskeudes_kd_desa`, dan pengecekan koneksi desa, serta tombol `Sinkronkan Siskeudes` di `ListBudgetRealizations`.
  - Menonaktifkan seluruh input, ubah, dan hapus manual pada `BudgetRealizationResource` serta menyembunyikan `BudgetCategoryResource` dari navigasi agar APBDes 100% dikelola melalui sinkronisasi Siskeudes, lengkap dengan cakupan pengujian di `SiskeudesSyncTest`.

### Perbaikan
- **Halaman Publik APBDes dan Seeder (`APBDesController`, `resources/views/apbdes/index.blade.php`, `AppServiceProvider`, `APBDesTest`, `database/seeders/`)**:
  - Menambahkan filter tahun anggaran, dukungan mode gelap, dan pemetaan tema berbasis `slug` pada halaman publik APBDes beserta pembersihan cache per tahun dan pengujian `APBDesTest`.
  - Menyesuaikan berkas seeder agar konsisten dengan struktur kategori dan data APBDes.

## [1.32.14] - 2026-12-02

### Perbaikan
- **Konsistensi UI Halaman Publik (`404.blade.php`, `page-header.blade.php`, `layouts/app.blade.php`, 18 view publik)**:
  - Mengganti seluruh warna statis `emerald-*` pada halaman 404 ke token tema `primary-*`, melengkapi varian dark mode, `active:scale-95`, `focus-visible:ring-2`, serta menyelaraskan judul menjadi `Halaman Tidak Ditemukan`.
  - Mengekstrak blok hero 18 halaman publik menjadi komponen reusable `<x-page-header>` dengan dukungan slot `aside` dan default slot, sekaligus menyinkronkan mode gelap hero pada halaman Layanan.
  - Menambahkan indikator aktif pada seluruh 16 submenu dropdown navigasi desktop dan menyeragamkan warna `Peta Spasial` ke `primary-700`.
  - Menyeragamkan tombol filter kategori (`rounded-xl`, fokus, dan skala aktif) pada halaman Layanan, Peta, dan Potensi, serta menambahkan pencegahan klik ganda pada formulir unduh surat PDF.
  - Mengganti nilai arbitrer `min-h-[44px]`/`min-h-[40px]` ke `min-h-11`/`min-h-10`, menyelaraskan placeholder pencarian dengan contoh riil beserta `aria-label`, dan menghapus tanda kurung pada opsi serta header satuan tabel statistik.
- **Konsistensi UI Panel Admin (`AdminPanelProvider`, `app/Filament/`, `resources/views/filament/`)**:
  - Mengganti badge dan warna teks hex hardcode pada `tte-status.blade.php` dan `attachments-list.blade.php` dengan komponen `<x-filament::badge>` serta token CSS Filament adaptif mode gelap (`light-dark(...)`).
  - Menyelaraskan warna semantik `warning` ke `Color::Amber`, menyeragamkan format `navigationIcon` ke string `'heroicon-o-...'`, menyederhanakan label navigasi grup `Master` (`Dusun` dan `Layanan`), dan menambahkan `defaultSort` pada 6 tabel kronologis.
  - Merapikan copywriting notifikasi import tanpa garis miring dan tanda kurung, menyelaraskan placeholder formulir admin, serta menghapus view tidak terpakai `resources/views/filament/admin/logo.blade.php`.
- **Seeder Kategori Berita (`MasterCategorySeeder`, `DatabaseSeederTest`)**:
  - Menyederhanakan kategori berita bawaan seeder menjadi `Berita Utama` dan `Program Desa`.

### Dokumentasi
- **Pembaruan `README.md` dan `GEMINI.md`**: Memperbarui judul `README.md`, menambahkan ringkasan fitur, menghapus bagian testing dan referensi `deploy.sh`/`CRON.md`, menggabungkan panduan dari `AGENTS.md` ke `GEMINI.md`, serta menegaskan eksekusi pengujian otomatis pada alur pra-push.

## [1.32.13] - 2026-11-29

### Perbaikan
- **Backup Database Tanpa `proc_open` (`PdoMySqlDumper`, `PdoSqliteDumper`, `AppServiceProvider`, `PdoBackupDumperTest`)**:
  - Menambahkan `PdoMySqlDumper` dan `PdoSqliteDumper` berbasis PDO murni PHP sebagai alternatif `mysqldump`/`sqlite3` yang membutuhkan `proc_open`.
  - Mendaftarkan `DbDumperFactory::extend(...)` secara otomatis di `AppServiceProvider` untuk driver `mysql`, `mariadb`, dan `sqlite` ketika `proc_open` tidak tersedia di lingkungan shared hosting.

## [1.32.12] - 2026-11-29

### Perbaikan
- **Konsistensi Copywriting dan UI Panel Admin (`app/Filament/`, `AdminPanelProvider`, `filament-shield`)**:
  - Memperbaiki *parse error* pada `FamilyForm` (`other_land_value` dan `other_building_value`).
  - Menjadikan widget sambutan dasbor (`App\Filament\Widgets\AccountWidget`) tampil selebar penuh (`$columnSpan = 'full'`) dan mengecualikannya di `config/filament-shield.php`.
  - Menyeragamkan format kolom waktu tabel/infolist menjadi `d/m/Y H:i`, melengkapi label Bahasa Indonesia pada `UserInfolist`, serta menghapus tanda kurung, garis miring, dan awalan placeholder basa-basi pada seluruh form dan tabel admin.
- **Penyederhanaan Halaman dan Deskripsi Audit Log (`AuditLogResource`, `Auditable`, `AppServiceProvider`, `LetterDocumentService`, migrasi `2026_11_29_134006_normalize_audit_log_descriptions`)**:
  - Menghapus aksi `Rincian` beserta `infolist()` modal rincian dan tooltip pada tabel Audit Log, membatasi panjang tampilan kolom `Deskripsi Log` (`limit(60)`), serta memindahkan informasi `Perangkat` ke kolom tabel opsional.
  - Mempersingkat format deskripsi log pada `Auditable`, `AppServiceProvider`, dan `LetterDocumentService`, serta menambahkan migrasi untuk menyeragamkan data `audit_logs` eksisting.

## [1.32.11] - 2026-11-29

### Perbaikan
- **Widget Ringkasan Layanan dan Tombol Lihat Website (`AdminPanelProvider`, `ServiceOverviewWidget`)**:
  - Memindahkan tombol `Lihat Website` dari widget dasbor `VisitSiteWidget` ke bilah atas panel admin melalui `PanelsRenderHook::USER_MENU_BEFORE` agar selalu tersedia di seluruh halaman admin.
  - Menambahkan `ServiceOverviewWidget` pada dasbor admin untuk menampilkan ringkasan jumlah `Permohonan Layanan` dan `Pengaduan Warga` beserta rincian status (`menunggu`, `diproses`, `selesai`) yang terhubung langsung ke halaman indeks terkait.
  - Menghapus `VisitSiteWidget` beserta tampilan Blade-nya (`visit-site-widget.blade.php`) dan menambahkan pengujian widget pada `ServiceRequestTteTest`.

## [1.32.10] - 2026-11-28

### Perbaikan
- **Indikator Kependudukan dan Alamat Pemohon Luar Desa (`ServiceRequest`, `ServiceRequestForm`, `ServiceRequestsTable`, `EditServiceRequest`, `LetterDocumentService`)**:
  - Menambahkan relasi `ServiceRequest::citizen()` beserta indikator status kependudukan (`Terdaftar` atau `Belum Terdaftar`) pada kolom tabel (`withExists('citizen')`) dan kolom NIK form edit permohonan.
  - Menyederhanakan card `Data Kependudukan` saat NIK belum terdaftar (otomatis terbuka bila biodata kosong, cukup sampai kolom `Alamat` tanpa `RT`, `RW`, `Dusun`, serta menyembunyikan tombol `Isi Data`) dan merender `{{full_address}}` apa adanya tanpa akhiran nama desa.
  - Memindahkan card `Data Kependudukan` tepat di bawah identitas pemohon, menyeragamkan Tab `Berkas` ke `View::make`, dan memusatkan lookup penduduk melalui `ServiceRequestForm::findCitizenByNik()`.
- **Ikon Layanan Kematian (`Service`)**:
  - Mengganti ikon otomatis layanan `Surat Keterangan Kematian` dari `fa-cross` menjadi `fa-ribbon`.

## [1.32.9] - 2026-11-28

### Perbaikan
- **Migrasi Penyeragaman Kode Klasifikasi Surat (`2026_11_28_203500_sync_permendagri_83_letter_codes`)**:
  - Menyinkronkan kode klasifikasi surat lama bawaan di tabel `services` (`470`, `474.1`, `474.4`, `475`, `472.11`, `472.12`, `474.2`, `503`, `401`, `300`) ke standar Permendagri Nomor 83 Tahun 2022 tanpa menimpa kode kustom desa.
  - Menyesuaikan pengaturan `tte_letter_number_format` yang masih memakai format lama ke `LetterNumberService::DEFAULT_FORMAT` sambil mempertahankan format kustom desa.

## [1.32.8] - 2026-11-28

### Perbaikan
- **Notifikasi WhatsApp, Status Ditolak, dan Catatan Petugas (`ServiceRequest`, `ServiceRequestForm`, `ServiceRequestsTable`, `ServiceRequestController`, `layanan.blade.php`)**:
  - Menyentralisasi pembentukan pesan WhatsApp pada `ServiceRequest::buildWhatsAppNotification()` untuk menangani status `TTE_REVOKED` dan `Ditolak`, serta membaca state `status` dan `admin_response` form terkini sebelum disimpan.
  - Menambahkan opsi status `Ditolak` dan kolom `Catatan Petugas` (`admin_response`) pada form/tabel admin serta menampilkannya pada pelacakan tiket warga di `/layanan/lacak`.
- **Keamanan Alur TTE BSrE dan Pengaturan (`LetterDocumentService`, `BsreService`, `EditServiceRequest`, `ManageSettings`, `config/bsre.php`)**:
  - Menambahkan guard anti double-sign, blokir penandatanganan untuk permohonan berstatus `Ditolak`, guard `revoke()`, pencatatan `AuditLog` event `tte_sign_failed` tanpa membocorkan kredensial, dan validasi unik `letter_number`.
  - Menambahkan peringatan mode simulasi `BSRE_MOCK` pada panel status TTE, modal penandatanganan, dan Pengaturan, serta tombol `Cek Sertifikat BSrE` pada `ManageSettings`.
  - Menghapus parameter `$verificationUrl` yang tidak terpakai di `BsreService::signPdf()` dan konfigurasi koordinat BSrE yang tidak digunakan.
- **Penomoran Draf, Mode Cetak Basah, dan Preset Permendagri Terbaru (`LetterDocumentService`, `LetterNumberService`, `LetterTemplatePresets`, `service-letter.blade.php`)**:
  - Menggunakan pratinjau nomor surat (`previewNextNumber()`) saat `Buat Draf` pada mode TTE aktif sehingga counter `letter_sequences` hanya bertambah ketika surat ditandatangani (atau saat mode cetak basah tanpa TTE).
  - Menyembunyikan teks draf TTE pada PDF ketika fitur TTE global nonaktif agar bersih untuk tanda tangan basah, serta menambahkan tombol `Unduh Draf`.
  - Memperbarui preset kode klasifikasi surat ke standar Permendagri No. 83 Tahun 2022 (`400.12.2`, `400.12.3`, `500.3`, `400.9`, `300.1`) dan format nomor surat bawaan ke Permendagri No. 1 Tahun 2023 (`{kode_klasifikasi}/{nomor_urut}/{kode_desa}/{tahun}`).
- **Perapian 3 Tab Halaman Ubah Permohonan Layanan (`ServiceRequestForm`, `tte-status.blade.php`, `EditServiceRequest`)**:
  - Memindahkan section `Data Kependudukan` terstruktur ke Tab `Permohonan`, mengubah `Isian Tambahan` (`form_data`) menjadi dinamis sesuai `form_fields` layanan, serta menyeragamkan seluruh input tanggal ke `DatePicker` berformat tampilan `d F Y`.
  - Menambahkan badge jumlah lampiran pada Tab `Berkas` dan badge status TTE pada Tab `Surat TTE`, mengganti panel status TTE dari `Placeholder` ke `View::make` dengan `<x-filament::button>` agar tidak terpotong, serta meringkas label tombol aksi.

## [1.32.7] - 2026-11-28

### Perbaikan
- **Ringkasan Notifikasi Perubahan Pengaturan Telegram (`SettingChangeNotifier`, `AppServiceProvider`, `SettingTest`)**:
  - Merangkum seluruh perubahan `Setting` dalam satu request menjadi satu pesan Telegram melalui `SettingChangeNotifier` yang di-flush pada `app()->terminating()` untuk mencegah spam notifikasi saat menyimpan pengaturan.
  - Menyembunyikan nilai key sensitif (`*_nik`, `*_password`, `*_secret`, `*_token`, `*_passphrase`, `*_key`) sebagai `[TERSEMBUNYI]` dan membatasi tampilan maksimal 10 item per pesan.
- **Penempatan Domain Website pada Kop Surat PDF (`service-letter.blade.php`, `ServiceRequestTteTest`)**:
  - Memindahkan tampilan domain website desa dari footer TTE ke baris alamat kop surat (`.address-line`) agar footer hanya menampilkan catatan sertifikat elektronik BSSN.

## [1.32.6] - 2026-11-27

### Perbaikan
- **Standarisasi Meta Title dan Deskripsi SEO Halaman Publik (`app.blade.php`, `home.blade.php`, `404.blade.php`, `profil.blade.php`, serta 9 halaman publik lainnya)**:
  - Menghilangkan double-escape entitas HTML (`&amp;amp;`) pada `title`, `meta_description`, dan `meta_keywords` melalui `html_entity_decode()` terpusat di `layouts/app.blade.php`.
  - Memperbarui format `<title>` homepage menjadi `Desa {nama} | Kabupaten {kabupaten}`, menambahkan normalisasi prefiks wilayah serta fallback bersih saat pengaturan wilayah kosong pada seluruh meta tag dan JSON-LD.
  - Meringkas `<meta name="description">` homepage dan 9 halaman publik lainnya (`statistics`, `apbdes`, `datasets`, `officials`, `peta`, `posts`, `documents`, `announcements`, `institutions`), menghapus tanda kurung `(404)` di halaman 404, serta memperbaiki pengulangan kata di halaman Profil.

## [1.32.5] - 2026-11-27

### Perbaikan
- **Template Surat TTE dan Render PDF (`LetterDocumentService`, `LetterTemplatePresets`, `service-letter.blade.php`, `ServiceForm`)**:
  - Menormalkan prefiks wilayah (`Desa`, `Kecamatan`, `Kabupaten`) pada kop dan isi surat untuk mencegah duplikasi kata wilayah.
  - Memisahkan `form_data` dari `buildDefaultPayload()` dan menyesuaikan urutan penggabungan `letter_payload` agar koreksi petugas tidak tertimpa data mentah warga.
  - Menambahkan placeholder gabungan `{{birth_place_date}}` dan `{{full_address}}`, merapikan preset `kematian`, `pindah`, serta alias `Surat Keterangan Usaha (SKU)`, dan mengaktifkan tombol tabel pada `RichEditor`.
  - Menggunakan logo Kabupaten Sinjai (`public/img/sinjai.png`) pada kop surat, merapikan garis kop ganda dan tata letak PDF A4, menampilkan domain bersih rata tengah pada footer TTE, serta membuat QR Code verifikasi pada PDF dapat diklik.
  - Menambahkan cache statis data URI logo di `LetterDocumentService` untuk efisiensi memori saat render massal.
- **Alur Permohonan Layanan, Pengaduan, dan Buku Tamu di Admin (`ServiceRequestResource`, `EditServiceRequest`, `ServiceRequestForm`, `attachments-list.blade.php`, `tte-status.blade.php`, `ComplaintForm`, `EditComplaint`, `GuestBookForm`)**:
  - Membatasi pembuatan permohonan layanan satu pintu dari halaman publik dengan menonaktifkan aksi dan rute create pada panel admin.
  - Menambahkan sinkronisasi `syncCitizenPayload()` dengan notifikasi peringatan ketika NIK tidak terdaftar di data kependudukan tanpa menimpa isian manual petugas.
  - Memperbaiki pembaruan live setelah klik `Buat Draf PDF` dan perubahan layanan pada `EditServiceRequest`.
  - Merapikan tampilan tab `Berkas` dengan komponen tombol Filament, menghapus tombol `Buka Verifikasi` di panel status TTE, serta merapikan halaman edit Pengaduan (memindahkan tombol WA ke header) dan Buku Tamu.
- **Form Publik dan Hasil Lacak Tiket (`ServiceRequestController`, `ComplaintController`, `GuestBookController`, `layanan.blade.php`, `pengaduan.blade.php`, `buku_tamu.blade.php`, `success-modal.blade.php`)**:
  - Menyederhanakan judul serta deskripsi modal sukses, menyeragamkan pesan validasi nomor WhatsApp, dan menambahkan fallback salin tiket untuk lingkungan non-HTTPS.
  - Merapikan tampilan hasil lacak tiket Layanan dan Pengaduan (menghapus kartu bersarang dan ukuran huruf arbitrer, menyeragamkan masking NIK via `maskedNik()`, serta menyederhanakan blok `Surat Siap Diunduh`).
  - Menambahkan catatan Kebijakan Privasi dan placeholder konteks Diskominfo pada halaman publik Buku Tamu.

## [1.32.4] - 2026-11-26

### Perbaikan
- **Eksekusi Penjadwalan In-Process Tanpa `proc_open` (`routes/console.php`)**:
  - Mengubah penjadwalan `statistics:cleanup-old`, `backup:clean`, `backup:run`, `model:prune`, dan `queue:work` dari `Schedule::command` menjadi `Schedule::call` menggunakan `Artisan::call` agar `schedule:run` tetap berjalan pada lingkungan shared hosting yang menonaktifkan fungsi `proc_open`.

## [1.32.3] - 2026-11-26

### Perbaikan
- **Grid Accordion Layanan dan Konsistensi Modal Halaman Publik (`success-modal.blade.php`, `layanan.blade.php`, `pengaduan.blade.php`, `buku_tamu.blade.php`, `institutions/index.blade.php`, `potensi.blade.php`, `home.blade.php`, `galleries/index.blade.php`, `officials/index.blade.php`)**:
  - Menambahkan `items-start` pada grid kartu layanan agar membuka accordion `Persyaratan` tidak meregangkan tinggi kartu lain yang sebaris.
  - Mengekstrak modal sukses di halaman layanan, pengaduan, dan buku tamu menjadi komponen reusable `<x-success-modal />`.
  - Menyeragamkan seluruh modal publik dengan `z-60` di atas navbar, penguncian gulir latar (`overflow-hidden`), atribut `role="dialog"`, `aria-modal="true"`, serta `aria-label` pada seluruh tombol ikon.

## [1.32.2] - 2026-11-26

### Perbaikan
- **Label Layanan Mandiri dan Deskripsi Hero Kebijakan Privasi (`layanan.blade.php`, `app.blade.php`, `kebijakan_privasi.blade.php`)**:
  - Mengubah label menu navigasi, judul halaman, dan penyebutan publik dari `Permohonan Layanan` menjadi `Layanan Mandiri`.
  - Meringkas deskripsi hero pada halaman `/kebijakan-privasi` agar lebih singkat dan proporsional.

## [1.32.1] - 2026-11-26

### Perbaikan
- **Standarisasi Judul dan Deskripsi Hero Halaman Publik (`18 tampilan Blade publik`)**:
  - Menyelaraskan judul `<title>` dan `<h1>` dengan menu navigasi pada halaman `Berita Desa`, `Publikasi Data`, dan `Permohonan Layanan`.
  - Menyeragamkan kelas tipografi deskripsi hero (`leading-relaxed`), konsistensi pencantuman nama desa pada seluruh 18 halaman publik, serta membersihkan tanda kurung pada `meta_description` di halaman APBDes dan Open Data.

## [1.32.0] - 2026-11-26

### Ditambahkan
- **Klasifikasi Dokumen Hukum dan Informasi Publik (`Document`, `DocumentForm`, `DocumentsTable`, `DocumentController`, `documents/index.blade.php`)**:
  - Menambahkan migrasi `2026_11_26_151500_add_classification_columns_to_documents_table` untuk kolom `category`, `information_classification`, `document_number`, `year`, dan `published_date`.
  - Menambahkan input, badge, dan filter jenis dokumen hukum, klasifikasi informasi publik, nomor dokumen, tahun penetapan, dan tanggal penetapan pada panel admin Filament dan halaman publik `/dokumen`.
- **Halaman Kebijakan Privasi dan Pengingat Privasi Formulir (`PageController`, `kebijakan_privasi.blade.php`, `app.blade.php`, `sitemap.blade.php`, `layanan.blade.php`, `pengaduan.blade.php`)**:
  - Menambahkan halaman publik `/kebijakan-privasi` yang memuat komitmen perlindungan data pribadi warga, larangan publikasi data sensitif, keamanan data, dan kanal permintaan warga.
  - Menambahkan tautan `Kebijakan Privasi` di footer portal, entri pada `/sitemap.xml`, pengingat privasi pada formulir layanan dan pengaduan, serta pengingat unggah berkas di admin dokumen.

### Perbaikan
- **Penguatan Alur Surat TTE (`LetterDocumentService`, `EditServiceRequest`, `ServiceRequestForm`, `ServiceRequestsTable`, `tte-status.blade.php`)**:
  - Menonaktifkan perubahan data pemohon dan aksi hapus pada permohonan yang sudah ditandatangani secara elektronik, menyinkronkan identitas pemohon terbaru saat render draf surat, serta menjaga status surat dicabut saat penandatanganan ulang gagal.

## [1.31.7] - 2026-11-26

### Perbaikan
- **Nama Berkas Unduhan PDF dan Judul Verifikasi TTE (`LetterDocumentService`, `verifikasi-surat.blade.php`)**:
  - Merapikan nama berkas PDF hasil TTE (`{layanan}-{nama}-{tanggal}-tte.pdf`) dan draf (`draf-{layanan}-{nama}-{tanggal}.pdf`) pada unduhan admin dan warga.
  - Mengubah judul status valid pada halaman verifikasi publik dari `Dokumen Sah` menjadi `Dokumen Terverifikasi`.

## [1.31.6] - 2026-11-26

### Perbaikan
- **Tampilan Status dan Tombol Aksi Tab Surat TTE (`tte-status.blade.php`)**:
  - Mengganti kelas CSS eksternal pada panel status TTE dengan gaya terukur langsung agar badge status, nama penanda tangan, dan tombol aksi PDF tampil rapi di panel admin Filament.

## [1.31.5] - 2026-11-26

### Perbaikan
- **Tab Surat TTE Permohonan Layanan (`tte-status.blade.php`, `ServiceRequestForm`)**:
  - Menghilangkan kartu bertumpuk pada panel status TTE dan menyusun status beserta tombol aksi PDF dalam satu baris responsif.
  - Menyembunyikan `Isian Tambahan` bila layanan tidak memiliki kolom tambahan serta merapatkan bagian `Data Kependudukan`.

## [1.31.4] - 2026-11-26

### Perbaikan
- **Tata Letak dan Copy Formulir Admin Layanan (`ServiceForm`, `ServiceRequestForm`)**:
  - Menata ulang formulir edit `ServiceForm` dan `ServiceRequestForm` menjadi 3 tab terarah (`Informasi`, `Berkas`, `Surat TTE` dan `Permohonan`, `Berkas`, `Surat TTE`) dengan pengelompokan bagian terlipat serta label dan placeholder yang singkat dan konsisten.

## [1.31.3] - 2026-11-26

### Perombakan
- **Seeder Instalasi Website Baru (`DatabaseSeeder`, `SettingSeeder`, `MasterCategorySeeder`, `ServiceSeeder`, `DemoDataSeeder`)**:
  - Menghapus konten dummy `Tompobulu` dari `SettingSeeder` dan menggantinya dengan pengaturan dasar netral yang aman dijalankan ulang (`firstOrCreate`).
  - Memisahkan kategori berita dan APBDes dasar ke `MasterCategorySeeder`, serta menjadikan `ServiceSeeder` idempotent tanpa `forceDelete()`.
  - Memfokuskan `DatabaseSeeder` pada 4 seeder inti siap produksi dan memindahkan seeder konten contoh ke `DemoDataSeeder`.

## [1.31.2] - 2026-11-26

### Perbaikan
- **Label dan Isi Persyaratan Layanan (`ServiceForm`, `LetterTemplatePresets`)**:
  - Mengubah label `Panduan dan Prosedur` menjadi `Persyaratan` pada `ServiceForm`.
  - Menyeragamkan isi kolom `requirements` pada 10 layanan standar agar selaras dengan daftar berkas persyaratan masing-masing layanan melalui migrasi `2026_11_26_084800_sync_standard_service_requirements_text`.

## [1.31.1] - 2026-11-26

### Perbaikan
- **Standarisasi Deskripsi, Panduan Prosedur, dan Berkas Persyaratan Layanan (`LetterTemplatePresets`, `ServiceStandardizationService`)**:
  - Menyeragamkan `description`, `requirements` (`STANDARD_PROCEDURE`), dan `requirement_items` pada 10 layanan standar inti desa melalui migrasi sinkronisasi `2026_11_26_084000_sync_standard_service_descriptions_and_requirements` tanpa menimpa template surat kustom maupun layanan lokal desa.

## [1.31.0] - 2026-11-26

### Ditambahkan
- **Standarisasi Master Layanan Desa (`LetterTemplatePresets`, `ServiceStandardizationService`, `ServicesTable`, `layanan.blade.php`)**:
  - Menambahkan kolom `category`, `sort_order`, dan `is_active` pada tabel `services` beserta scope `active()` dan `ordered()`.
  - Memperluas katalog preset menjadi 10 layanan standar inti desa (`Surat Keterangan Domisili`, `Surat Pengantar KTP`, `Surat Pengantar Kartu Keluarga`, `Surat Keterangan Kelahiran`, `Surat Keterangan Kematian`, `Surat Keterangan Pindah Penduduk`, `Surat Pengantar Nikah`, `Surat Keterangan Usaha`, `Surat Keterangan Tidak Mampu`, dan `Surat Pengantar Izin Keramaian`).
  - Menambahkan `ServiceStandardizationService`, perintah `app:standardize-services`, migrasi data idempotent, dan penyelarasan `ServiceSeeder` untuk menormalisasi layanan eksisting sejenis tanpa memutus riwayat permohonan serta menjaga layanan khusus lokal desa.
  - Menambahkan filter kategori layanan pada halaman publik `/layanan` serta filter kategori dan status aktif pada tabel admin `Master Layanan`.

## [1.30.7] - 2026-11-25

### Perbaikan
- **Halaman Verifikasi Surat TTE (`verifikasi-surat.blade.php`)**:
  - Menyederhanakan tata letak halaman verifikasi keaslian surat menjadi satu kartu terpusat tanpa hero besar dan tanpa kartu bertumpuk.
  - Menghapus tampilan NIK pemohon dari halaman verifikasi publik agar data kependudukan lebih terlindungi.

## [1.30.6] - 2026-11-25

### Perbaikan
- **Visibilitas QR Code & Catatan Kaki TTE (`LetterDocumentService`, `service-letter.blade.php`)**:
  - Menampilkan kotak spesimen QR Code dan catatan kaki BSrE beserta alamat website hanya pada dokumen saat/setelah ditandatangani TTE (`signed.pdf`), sementara draf sebelum TTE (`draft.pdf`) tetap bersih tanpa QR Code dan footer BSrE.

## [1.30.5] - 2026-11-25

### Fitur
- **Kotak Spesimen QR TTE Horizontal (`LetterDocumentService`, `service-letter.blade.php`, `BsreService`)**:
  - Merender QR Code verifikasi keaslian dokumen langsung di kotak spesimen tanda tangan PDF surat menggunakan `chillerlan/php-qrcode` dengan tata letak horizontal standar SRIKANDI.
  - Mengirim permintaan tanda tangan ke API BSrE menggunakan mode `invisible` agar tanda tangan kriptografis tetap tertanam penuh tanpa menimpa tata letak kotak spesimen.

## [1.30.4] - 2026-11-25

### Perbaikan
- **Parameter Koordinat dan Ukuran QR BSrE (`BsreService`, `config/bsre.php`)**:
  - Menyesuaikan payload `/api/sign/pdf` dengan spesifikasi bridge e-Sign BSrE dengan mengirimkan parameter `image=false`, `page`, `xAxis`, `yAxis`, `width`, `height`, dan `linkQR`, serta mengekstrak pesan galat teks polos dari respons server BSrE.

## [1.30.3] - 2026-11-25

### Perbaikan
- **Penyederhanaan Modal TTE BSrE (`EditServiceRequest`, `ManageSettings`)**:
  - Memusatkan pemilihan pejabat penanda tangan dan NIK 16 digit pada tab `Surat dan TTE` di `ManageSettings` dengan validasi `digits:16`.
  - Menyederhanakan modal `Tanda Tangani BSrE` di `EditServiceRequest` agar langsung meminta input `Passphrase BSrE` dan menampilkan ringkasan penanda tangan dari pengaturan.

## [1.30.2] - 2026-11-25

### Perbaikan
- **Input NIK Penanda Tangan BSrE (`EditServiceRequest`)**:
  - Menghapus modifier `numeric()` pada `TextInput::make('signer_nik')` dan menggantinya dengan `rule('digits:16')` serta `extraInputAttributes(['inputmode' => 'numeric'])` agar nilai 16 digit NIK tidak terkonversi menjadi notasi ilmiah float saat pengiriman modal TTE.

## [1.30.1] - 2026-11-25

### Perbaikan
- **Catatan Kaki Dokumen TTE (`ManageSettings`, `LetterDocumentService`, `service-letter.blade.php`)**:
  - Mengubah teks catatan kaki BSrE pada dokumen PDF surat menjadi statis melalui konstanta `LetterDocumentService::FOOTER_TEXT` dan menghapus kolom `tte_footer_text` dari tab `Surat dan TTE` di `ManageSettings`.
  - Menambahkan informasi alamat website resmi desa (`Website Resmi`) pada catatan kaki dokumen PDF surat TTE.

## [1.30.0] - 2026-11-25

### Ditambahkan
- **Integrasi Tanda Tangan Elektronik BSrE BSSN pada Layanan Warga**:
  - Konfigurasi API e-Sign BSrE v1 melalui berkas `config/bsre.php` dan variabel lingkungan `BSRE_*` pada `.env.example`, disertai mode simulasi lokal `BSRE_MOCK`.
  - Layanan `BsreService`, `LetterNumberService`, dan `LetterDocumentService` untuk penomoran surat otomatis per tahun dengan `lockForUpdate()`, lookup data penduduk `Citizen`, pembuatan draf PDF otomatis melalui DomPDF, pengiriman tanda tangan `visible` dengan `tag_koordinat` dan `linkQR` ke BSrE tanpa menyimpan passphrase, pencabutan surat TTE, serta pencatatan `AuditLog`.
  - Lima preset template surat desa (`domisili`, `usaha`, `tidak_mampu`, `kelahiran`, `pengantar`) pada `LetterTemplatePresets` beserta dukungan kolom tambahan dinamis per layanan.
  - Tab pengaturan `Surat dan TTE` pada `ManageSettings`, pengelolaan template dan kolom tambahan pada `ServiceForm`, serta panel status TTE dan aksi `Isi Data Warga`, `Buat Draf PDF`, `Tanda Tangani BSrE`, dan `Cabut Surat TTE` pada `ServiceRequestForm` dan `EditServiceRequest`.
  - Formulir kolom tambahan dinamis dan pengunduhan surat PDF TTE dengan verifikasi 16 digit NIK pada halaman `/layanan` serta `/layanan/unduh-surat`, ditambah halaman verifikasi keaslian QR publik `/verifikasi/{token}` tanpa tautan unduh PDF publik.
  - Pengujian fitur `ServiceRequestTteTest` yang mencakup validasi kolom dinamis, penomoran surat, payload multipart BSrE, mode simulasi, otorisasi rute PDF admin, unduhan warga, halaman verifikasi publik, pencabutan surat, dan pembersihan berkas fisik.

## [1.29.8] - 2026-11-23

### Perbaikan
- **Optimasi Performa Backend & Cache (`HomeController`, `AppServiceProvider`, `PostController`)**:
  - Mengonsolidasikan 22 pemanggilan `Cache::remember()` di `HomeController` menjadi 1 payload cache (`home_page_data_{year}`), menghapus 6 query mati, serta menggabungkan agregasi `dusuns` dan `citizens` menjadi masing-masing 1 query.
  - Membatasi invalidasi cache di `AppServiceProvider` per domain model dan memindahkan `visitor_stats` serta `office_facility` ke `View::composer('layouts.app', ...)` dengan seleksi kolom `latitude` dan `longitude` saja.
  - Menghilangkan query ganda kategori di `PostController` dengan memakai koleksi `$categories` dari cache.
- **Optimasi Query Statistik (`StatisticService`)**:
  - Mengubah loop `COUNT(*)` pada `createStaticDusunCategory()`, `queryIndicatorSummary()`, dan `getSecondaryBreakdownCounts()` menjadi query agregasi `GROUP BY` serta memuat daftar `Dusun` sekali per request.
- **Optimasi Frontend & Aset (`app.blade.php`, `home.blade.php`, `statistics/index.blade.php`, `officials/index.blade.php`)**:
  - Menghapus pemuatan bundle JS mati `axios` (`43.4 KB`) dari layout publik, mengganti favicon `sinjai.png` (`111.9 KB`) ke `sinjai.webp` (`5.4 KB`), dan memfokuskan preload FontAwesome hanya pada `fa-solid-900.woff2`.
  - Memuat pustaka ekspor berat (`xlsx`, `jspdf`, `jspdf-autotable`, `html2canvas`) secara dinamis hanya saat tombol ekspor diklik, serta menambahkan atribut `width` dan `height` pada gambar beranda.

## [1.29.7] - 2026-11-23

### Perbaikan
- **Transisi Akordeon Submenu Mobile (`layouts/app.blade.php`)**:
  - Mengganti transisi `x-show` + `x-transition` pada empat grup submenu mobile (`Profil`, `Informasi`, `Transparansi`, `Layanan`) dengan transisi CSS Grid (`grid-rows-[0fr]` ke `grid-rows-[1fr]`, `opacity`, dan `visibility`) agar perpindahan antar submenu berjalan mulus tanpa lonjakan tinggi maupun kedipan `display: none`.

## [1.29.6] - 2026-11-23

### Perbaikan
- **Tinggi Penuh Menu Mobile (`layouts/app.blade.php`)**:
  - Mengatur *drawer* navigasi mobile mengisi penuh sisa tinggi layar (`h-[calc(100dvh-5rem)]`) dengan tombol aksi autentikasi tertata di bagian bawah (`min-h-full flex flex-col justify-between`), sementara tampilan tablet (`md:`) tetap menyesuaikan tinggi konten (`md:h-auto`).

## [1.29.5] - 2026-11-23

### Perbaikan
- **Menu Navigasi Mobile (`layouts/app.blade.php`)**:
  - Mengubah *drawer* menu mobile menjadi *overlay* (`absolute inset-x-0 top-full`) dengan *backdrop* penutup ketuk luar, penguncian scroll latar (`overflow-hidden`), dukungan tombol `Esc`, serta tinggi adaptif `max-h-[calc(100dvh-5rem)]` agar tidak mendorong konten halaman ke bawah atau terpotong *address bar* mobile.
  - Mengelompokkan kategori menu (`Profil`, `Informasi`, `Transparansi`, `Layanan`) menjadi akordeon di layar mobile yang otomatis membuka grup halaman aktif, sembari tetap menampilkan 2 kolom terbuka di tablet (`md:`).
  - Melengkapi `:aria-expanded`, `aria-controls`, tinggi target sentuh `min-h-11`, dan atribut `rel="noopener noreferrer"` pada tautan autentikasi drawer.

## [1.29.4] - 2026-11-23

### Perbaikan
- **Pencegahan Auto-Zoom Peramban Mobile pada Kolom Input**:
  - Mengubah ukuran huruf seluruh kolom `<input>`, `<textarea>`, dan `<select>` pada halaman Layanan, Pengaduan, Buku Tamu, Beranda, Statistik, Berita, Dokumen, dan Open Data menjadi `text-base sm:text-sm` (`16px` pada layar ponsel) agar iOS Safari tidak melakukan *auto-zoom* saat kolom disentuh.

## [1.29.3] - 2026-11-23

### Perbaikan
- **Performa Kueri & Cache**:
  - Menghilangkan N+1 query pada ekspor CSV penduduk dan keluarga di `DatasetController` dengan memuat peta `Dusun::pluck('name', 'id')` sekali di memori sebelum iterasi `cursor()`.
  - Menambahkan `throttle:10,1` pada rute `/dataset/download/{type}` untuk mencegah beban berlebih RAM/CPU di *shared hosting*.
  - Menambahkan observer invalidasi cache `Dataset::saved`/`deleted` pada `AppServiceProvider` serta menggunakan kembali cache `services_list` pada `ServiceRequestController::track()`.
- **Keamanan, Aksesibilitas, & UX Formulir Publik**:
  - Menambahkan header `X-Content-Type-Options: nosniff` dan membatasi penyajian `inline` hanya untuk tipe berkas aman pada rute `livewire.preview-file`, serta mengganti interpolasi mentah GeoJSON di `peta.blade.php` ke `JSON.parse(@json(...))`.
  - Melengkapi atribut `rel="noopener noreferrer"` pada seluruh tautan eksternal (`layouts/app`, `kontak`, `documents`) dan `aria-label` pada ikon media sosial footer.
  - Menambahkan pencegahan klik ganda (`submitting`) dan pesan validasi kontekstual tepat di bawah setiap kolom input pada formulir Pengaduan dan Buku Tamu.

## [1.29.2] - 2026-11-23

### Perbaikan
- **Stabilitas Tinggi Navbar & Responsivitas Tablet (`768px–1024px`)**:
  - Mengunci tinggi *navbar* (`py-2`, logo `h-10`) pada `layouts/app.blade.php` agar tidak berubah saat halaman digulir, menambahkan dukungan klik (`@click` & `@click.outside`) pada dropdown menu desktop untuk tablet sentuh `1024px`, menyusun drawer tablet 2 kolom (`md:grid-cols-2`), serta merapikan *top bar* dan kolom footer di `md:`.
  - Memperbaiki kepadatan layout tablet pada Statistik (geser sidebar & 4 kolom ringkasan ke `lg:` beserta filter dusun di bar atas `<lg`), Peta Spasial (grid 12 kolom dengan sidebar 2 kolom di `md:`), Bagan SOTK (perbaikan *overflow* kiri `.sotk-zoom-wrapper` dan tombol modal `40px`), Berita, Publikasi, Layanan, Dataset, APBDes, Lembaga, Kontak, Potensi, dan skala judul hero (`lg:text-6xl xl:text-7xl`).
- **Responsivitas Layar Besar & Extra Large (`1280px–1920px+`)**:
  - Menambahkan `w-full` pada `#dusunInfoCard` dan tinggi peta adaptif di Peta Spasial, mengganti hero Beranda dari `min-h-screen` ke `lg:min-h-[min(85vh,720px)]`, serta membatasi tinggi dan gulir internal seluruh sidebar *sticky* (Pengumuman Beranda, Kategori Statistik, dan Rincian APBDes) agar tidak terpotong di layar `1280×720`.
  - Mempertahankan grid 2 kolom pada Daftar Berita agar kartu tidak menyempit, melepas batas lebar modal SOTK pada mode `:fullscreen`, menambahkan `tabular-nums` pada nominal APBDes, serta membatasi panjang baris baca pada Profil, Dokumen, dan Pengumuman.

## [1.29.1] - 2026-11-23

### Perbaikan
- **Responsivitas Mobile Halaman Publik (`360px–414px`)**:
  - Memperbaiki *navbar brand* di `layouts/app.blade.php` dengan `min-w-0` dan `truncate` agar nama desa panjang tidak mendorong tombol menu mobile keluar layar.
  - Memindahkan tombol tutup modal ke dalam kartu modal serta menghapus `min-w-[300px]` pada halaman Layanan, Pengaduan, Buku Tamu, Potensi, dan Lembaga agar tidak menimpa kartu di layar ponsel pendek; menyusun tombol aksi modal Layanan secara vertikal di mobile (`flex-col-reverse sm:flex-row`) dan mencegah *overflow* input berkas.
  - Menyesuaikan rasio kartu berita utama (`aspect-[4/3] sm:aspect-video`) pada Beranda dan Daftar Berita agar lencana kategori tidak bertabrakan dengan judul, serta menambahkan `overflow-x-auto break-words` pada isi artikel berita dan `min-w-0` pada kartu timeline Pengumuman.
  - Memperbaiki keterbacaan angka metrik Statistik, lebar kolom tabel *sticky* mobile (`min-w-[130px] sm:min-w-[200px]`), tinggi grafik donat demografi Beranda, serta tata letak nominal Rupiah pada kartu ringkasan dan rincian APBDes (`grid-cols-1 sm:grid-cols-2`).
  - Menyesuaikan tinggi peta mobile pada Peta Spasial dan Kontak agar tidak menjebak gulir vertikal, menyetarakan target sentuh tombol, tab, filter, dan tautan minimal `40px–44px`, merapikan padding kartu bertingkat, serta menyeragamkan skala judul hero mobile (`text-4xl sm:text-5xl md:text-7xl`) di seluruh halaman publik.

## [1.29.0] - 2026-11-23

### Fitur
- **Upload Berkas Persyaratan Terstruktur pada Menu Layanan**:
  - Menambahkan tabel `service_requirements` dan `service_request_attachments` beserta model `ServiceRequirement` dan `ServiceRequestAttachment` untuk mengelola daftar berkas persyaratan per layanan serta lampiran permohonan warga.
  - Menambahkan `ServiceAttachmentService` untuk menyimpan berkas unggahan warga ke disk privat `local`, mengonversi gambar JPG, PNG, dan WebP secara otomatis ke format WebP resolusi tinggi maksimal `1600px`, menjaga validasi *path traversal*, serta menghapus berkas fisik otomatis ketika permohonan dihapus.
  - Menambahkan pengelolaan **Daftar Berkas Persyaratan** berbasis *Repeater* pada formulir Layanan di panel admin Filament lengkap dengan penanda `Wajib Diunggah` dan pengurutan item.
  - Menampilkan pratinjau langsung berkas gambar, tombol **Lihat Berkas**, dan **Unduh Berkas** pada detail permohonan layanan di Filament melalui rute privat terproteksi autentikasi Filament dan otorisasi `ServiceRequestPolicy`, serta menambahkan kolom jumlah berkas pada tabel permohonan.
  - Memperbarui halaman publik `/layanan` dengan ringkasan berkas unggahan pada kartu layanan, slot unggah dinamis beserta validasi ukuran dan format di sisi klien maupun server maksimal `2 MB` per berkas, pencegahan klik ganda saat mengirim, serta daftar nama berkas terlampir pada hasil Lacak Pengajuan tanpa tautan unduh demi menjaga privasi warga.
  - Memperbarui `ServiceSeeder` dengan contoh daftar berkas persyaratan pada layanan bawaan serta menambahkan invalidasi cache `services_list` saat item persyaratan berubah.

### Pengujian
- Menambahkan pengujian fitur `ServiceRequestAttachmentTest` yang memverifikasi pengajuan layanan tanpa berkas, validasi ketat berkas wajib, format, dan ukuran maksimal `2 MB`, penyimpanan privat, respons lacak tiket tanpa eksposur path, proteksi autentikasi dan otorisasi rute pratinjau serta unduh, hingga penghapusan otomatis berkas fisik.

## [1.28.7] - 2026-11-04

### Perbaikan
- **Rute Khusus Pratinjau Berkas Livewire di Lingkungan Hostinger CDN**:
  - Mendaftarkan rute kustom `livewire.preview-file` pada `routes/web.php` untuk menggantikan penanganan bawaan Livewire.
  - Mengatasi kendala pelucutan parameter tanda tangan (*query string signature*) oleh Hostinger CDN pada URL berakhiran gambar statis (`.png`, `.jpg`), dengan memvalidasi keberadaan berkas sementara di direktori `livewire-tmp` dan sesi autentikasi pengguna.
  - Mengirimkan respons berkas pratinjau secara langsung dengan *Content-Disposition: inline* dan *Cache-Control: no-store, private*.

### Pengujian
- Memperluas pengujian `LivewirePreviewTest` dengan validasi akses pratinjau tanpa parameter *query string* (mekanisme fallback proksi/CDN).

## [1.28.6] - 2026-11-04

### Perbaikan
- **Penanganan Pratinjau Gambar Livewire pada Editor Teks**:
  - Mengubah *Content-Disposition* pada respons berkas pratinjau Livewire (`livewire/preview-file/*`) dari `attachment` menjadi `inline` melalui middleware `SecurityHeaders`. Hal ini mengatasi gambar berikon rusak/sobek (*broken image*) di peramban Chromium saat menyematkan foto lewat lampiran (*Attach files*) pada editor konten berita.
  - Mengonfigurasi `$middleware->trustProxies(at: '*')` pada `bootstrap/app.php` untuk memastikan validasi tanda tangan URL sementara (*signed URL*) akurat di balik proksi balik (*reverse proxy* / CDN Hostinger).
  - Memperbarui berkas konfigurasi `public/.htaccess` dengan flag `[QSA,L]` pada front controller rewrite serta aturan bypass `E=noconvert:1` dan `Cache-Control: no-store, private` khusus rute Livewire agar Hostinger CDN (imgproxy) tidak mencegat atau menghapus parameter tanda tangan (*query string*).

### Pengujian
- Menambahkan pengujian fitur `LivewirePreviewTest` untuk memvalidasi header *Content-Disposition* bernilai `inline` pada rute pratinjau berkas sementara.

## [1.28.5] - 2026-11-04

### Fitur
- **Endpoint API Telemetri Monitoring Internal (`/api/v1/internal/telemetry`)**:
  - Menyediakan endpoint data telemetri komprehensif (status aplikasi, database, penggunaan ruang penyimpanan disk, dan statistik agregat) untuk integrasi dasbor pemantauan eksternal.
  - Dilengkapi middleware proteksi `VerifyMonitoringToken` (`monitoring.auth`) melalui Bearer token atau header `X-Monitoring-Key`.
  - Penambahan jadwal heartbeat berkala setiap menit via Laravel scheduler (`routes/console.php`) untuk merekam jejak waktu eksekusi cron (`telemetry_last_cron_at`).
- **Template Berkas Impor Data Kependudukan**:
  - Menyediakan berkas template Excel resmi di direktori `public/templates/` (`template_data_individu.xlsx` dan `template_data_keluarga.xlsx`).

### Perbaikan
- **Optimasi Retensi Backup & Kebijakan Log Server**:
  - Mengoptimalkan ambang batas penyimpanan cadangan (*backup retention*) pada `config/backup.php` agar lebih ramah ruang disk shared hosting.
  - Menyesuaikan retensi rotasi log harian (*daily log retention*) pada `config/logging.php`.
- **Konfigurasi Lingkungan Pengujian PHPUnit**:
  - Menambahkan definisi eksplisit `APP_URL` pada `phpunit.xml` untuk memastikan seluruh pengujian rute dan HTTP client berjalan konsisten.

### Pengujian
- Menambahkan pengujian fitur `TelemetryTest` guna memverifikasi otentikasi kunci monitoring dan struktur payload telemetri sistem.

## [1.28.4] - 2026-09-16

### Diubah
- **Penyederhanaan Tampilan Teks Sidebar & Detail Informasi Peta (`/peta`)**:
  - Merampingkan sidebar wilayah dan fasilitas umum dengan menghilangkan header ganda dan kalimat deskriptif redundan.
  - Memperbarui daftar dusun menjadi format minimalis: indikator titik warna dusun dan nama dusun di sisi kiri, serta jumlah penduduk (`X Jiwa`) di sisi kanan.
  - Menyembunyikan kalimat pengantar panjang pada kartu detail informasi saat item dipilih, langsung menyajikan data statistik esensial kependudukan (Kepala Dusun, Jiwa, KK) serta alamat dan catatan fasilitas publik tanpa deretan angka koordinat desimal mentah yang berlebihan.
- **Penyelarasan Label Sumber Data Kependudukan**:
  - Menyelaraskan label `Data Penduduk (Individu)` menjadi `Data Penduduk` pada form dan tabel admin Kategori Statistik.

### Fitur
- **Penghitungan Jumlah Data Riil pada Kolom Pemetaan Kuesioner**:
  - Menampilkan jumlah data terisi secara dinamis pada setiap opsi *Kolom Pemetaan (Excel / Database)* di formulir Kategori Statistik, misalnya `Jenis Kelamin (2.410 data)`, `Disabilitas Fisik (12 data)`, `Jenis Bantuan Sosial (350 data)`.
  - Menggunakan agregasi kondisional tunggal (*single conditional aggregation query*) pada `StatisticCategory::getColumnDataCounts` untuk performa cepat tanpa menambah query berulang.

### Perbaikan
- **Penanganan Kolom Tipe Boolean vs String pada Kategori Statistik**:
  - Memperbaiki `StatisticCategory::isBooleanColumn` agar tidak memperlakukan `has_digital_wallet` sebagai boolean, sehingga pemetaan kategori pilihan dompet digital tetap berjalan semestinya.

### Pengujian
- Menambahkan unit test `test_get_column_data_counts` pada `StatisticTest` untuk memvalidasi penghitungan jumlah rekaman data kependudukan dan keluarga.

## [1.28.3] - 2026-09-16

### Diubah
- **Penyesuaian Tampilan Peta Spasial pada Kondisi Poligon Kosong (`/peta`)**:
  - Mengatur tab default awal secara otomatis ke **Fasilitas Umum** apabila seluruh poligon dusun belum dipetakan (`$mappedCount === 0`), sehingga pengunjung langsung disajikan sebaran fasilitas publik riil desa.
  - Memastikan seluruh tombol daftar dusun pada tab Wilayah tetap aktif dan interaktif dengan aksen palet warna masing-masing:
    - Menampilkan badge status kependudukan (*Statistik*).
    - Saat tombol dusun diklik, kartu detail informasi di bawahnya langsung memuat statistik kependudukan riil dusun terkait (Kepala Dusun, Jumlah Penduduk, dan Jumlah KK) disertai catatan informatif status pemetaan spasial.
  - Menyembunyikan kotak overlay *Legenda Dusun* yang kosong jika belum ada dusun dengan data poligon GeoJSON terpetakan.
  - Menyederhanakan kontrol layer Leaflet (*Layer Control*) agar hanya mendaftarkan dan memunculkan toggle pada layer yang memiliki data aktif.

### Perbaikan
- **Inisialisasi Komponen Alpine.js pada Halaman Peta Spasial (`/peta`)**:
  - Mengatasi galat `ReferenceError: spatialMapSidebar is not defined` dengan mendaftarkan definisi fungsi `spatialMapSidebar` di `@push('head')` dan mengeksposnya ke objek global `window`, sehingga komponen selalu siap sebelum Alpine.js mengevaluasi direktif `x-data` di DOM.
- **Pembersihan Koordinat Bawaan Seeder**:
  - Menghapus poligon kotak dummy Jawa Barat pada [SettingSeeder.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/database/seeders/SettingSeeder.php) dan menyelaraskan koordinat titik pusat default ke Kabupaten Sinjai (`-5.118103, 120.078078`).

### Pengujian
- Menambahkan pengujian `test_spatial_map_page_is_accessible` pada [FrontendAccessTest.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/tests/Feature/FrontendAccessTest.php) untuk memverifikasi keteraksesan rute `/peta`.

## [1.28.2] - 2026-09-16

### Perbaikan
- **Sinkronisasi Kolom Kosong pada Impor Data Kependudukan (`Family` & `Citizen`)**:
  - Menyesuaikan logika pembaruan (*update/restore*) pada aksi import Excel di [ListFamilies.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Filament/Resources/Families/Pages/ListFamilies.php) dan [ListCitizens.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Filament/Resources/Citizens/Pages/ListCitizens.php) agar nilai kolom yang kosong (`NULL`) pada berkas Excel secara konsisten mereset kolom di basis data menjadi `NULL`, bukan mempertahankan data residu/lama dari rekaman sebelumnya.
  - Menjaga perlindungan berkas foto hunian fisik (`photo_front`, `photo_living_room`, `photo_bathroom`, `photo_kk`) agar tidak terhapus jika kolom foto pada berkas impor Excel tidak disertakan.

### Pengujian
- Menambahkan pengujian `test_family_update_resets_columns_to_null_when_empty_in_import` pada [FamilyCitizenNullHandlingTest.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/tests/Feature/FamilyCitizenNullHandlingTest.php) untuk memverifikasi bahwa kolom-kolom karakteristik bangunan berhasil di-reset menjadi `NULL` saat diperbarui melalui data impor yang kosong.

## [1.28.1] - 2026-09-15

### Diubah
- **Integrasi Widget Aksesibilitas Mandiri Sinjai (`a11y-sinjaikab`)**:
  - Menggantikan widget pihak ketiga UserWay dengan widget aksesibilitas web mandiri Pemerintah Kabupaten Sinjai ([`kalamangna/a11y-sinjaikab`](https://github.com/kalamangna/a11y-sinjaikab)) berbasis Web Component & Shadow DOM tanpa dependensi eksternal.
  - Memuat skrip dari CDN jsdelivr dengan atribut `defer` pada [layouts/app.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php) dengan posisi tombol dinamis (`data-position`), serta membiarkan widget memakai warna bawaan resmi aksesibilitas Sinjai (`#0056b3`) agar konsisten dan tidak terdistorsi warna tema website.
  - Menambahkan petunjuk prefetching `<link rel="dns-prefetch" href="https://sinjaikab.go.id">` di `<head>`.
  - Menghapus konfigurasi `userway_widget_id` dan menggantikannya dengan switch toggle `enable_a11y_widget` serta pilihan posisi `a11y_widget_position` pada tab Tampilan & Tema di panel admin ([ManageSettings.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Filament/Pages/ManageSettings.php)).
  - Menambahkan nilai bawaan pengaturan widget pada [SettingSeeder.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/database/seeders/SettingSeeder.php) serta pembersihan otomatis entri lawas `userway_widget_id` di database saat pengaturan disimpan.

### Pengujian
- Menambahkan `A11yWidgetTest` ([A11yWidgetTest.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/tests/Feature/A11yWidgetTest.php)) untuk memastikan widget `a11y-sinjaikab` aktif secara default, skrip UserWay telah terhapus seutuhnya, serta fungsionalitas toggle aktif/nonaktif dan kustomisasi posisi/warna bekerja sebagaimana mestinya.

## [1.28.0] - 2026-09-11

### Keamanan
- **Perlindungan Anti-Bot: Honeypot Tersembunyi + Time-Gate**:
  - Menambahkan komponen Blade `<x-honeypot />` yang menyisipkan field tersembunyi (`_hp_website`) dan token enkripsi waktu (`_form_time`) ke setiap form publik. Bot yang mengisi field honeypot atau mengirimkan formulir dalam waktu kurang dari 3 detik akan langsung ditolak.
  - Membuat middleware baru `ProtectPublicForm` (`app/Http/Middleware/ProtectPublicForm.php`) yang menangani validasi honeypot dan time-gate, serta mendaftarkan aliasnya sebagai `public.form.protect` di `bootstrap/app.php`.
- **Rate Limiting per IP pada Rute Form Publik**:
  - Menerapkan pembatasan laju `throttle:5,1` (5 pengajuan per menit) pada rute POST form Pengaduan, Permohonan Layanan, dan Buku Tamu.
  - Menerapkan pembatasan laju `throttle:15,1` (15 pencarian per menit) pada rute lacak tiket Pengaduan dan Layanan.
- **Sanitasi Input Anti-XSS (Stored XSS Prevention)**:
  - Menambahkan pembersihan `strip_tags()`, penghapusan tag `<script>`, dan `trim()` pada seluruh input teks (Nama, Judul, Isi, Keperluan, Alamat) di `ComplaintController`, `GuestBookController`, dan `ServiceRequestController` sebelum data disimpan ke basis data.
- **Validasi Input Diperkuat**:
  - NIK pada Permohonan Layanan kini wajib persis 16 digit angka (`numeric|digits:16`) dengan pesan error dalam Bahasa Indonesia.
  - Nomor telepon divalidasi dengan regex `[0-9+\-\s()]{8,25}` yang kompatibel dengan format lokal maupun internasional.
  - Panjang maksimum nomor tiket pada penelusuran dibatasi hingga 30 karakter.
- **Peningkatan Entropi Nomor Tiket (Anti-Brute Force)**:
  - Kode acak pada nomor tiket Pengaduan (`ADV-`) dan Permohonan Layanan (`SRV-`) ditingkatkan dari 4 karakter hex (65.536 kombinasi) menjadi 6 karakter hex (16,7 juta kombinasi per hari) di model `Complaint` dan `ServiceRequest`.

### Perbaikan
- **`HasSlug` Trait Kompatibel dengan Model Tanpa SoftDeletes**:
  - Memperbaiki error `BadMethodCallException: Call to undefined method withTrashed()` yang terjadi saat trait `HasSlug` digunakan pada model yang tidak menggunakan `SoftDeletes` (seperti `Service`).
  - Logika slug kini secara otomatis mendeteksi keberadaan trait `SoftDeletes` sebelum memanggil `withTrashed()`.
- **Tampilan Error Validasi Form Publik**:
  - Menambahkan blok notifikasi error validasi pada form Pengaduan (tab "Kirim Laporan") dan modal Pengajuan Layanan.
  - Modal Pengajuan Layanan kini otomatis terbuka kembali setelah submit yang gagal validasi.

### Pengujian
- Menambahkan `PublicFormSecurityTest` (5 test case, 36 assertions) yang mencakup: penolakan honeypot, penolakan time-gate rusak, sanitasi HTML/XSS pada Pengaduan dan Buku Tamu, serta validasi ketat NIK pada Permohonan Layanan.

## [1.27.0] - 2026-09-09

### Changed
- **Pembaruan Versi Minor Aplikasi (v1.27.0)**:
  - Menaikkan versi minor aplikasi dari `1.26.x` ke `1.27.0` untuk mereset penomoran patch yang telah mencapai 100+ dan merefleksikan standarisasi kependudukan & demografi.
  - Memperbarui nilai versi di `config/app.php` dan sinkronisasi teks fallback footer di `resources/views/layouts/app.blade.php`.
- **Penanganan Nilai Null Komprehensif Data Keluarga (`Family`)**:
  - Memperbarui accessor `getBuildingTypeAttribute` dan `getClosetTypeAttribute` pada model `Family` agar mengembalikan `null` (bukan fallback semu `'Rumah Tinggal Tunggal'` atau `'Tidak Ada'`) ketika nilai kosong atau berupa tanda strip/placeholder (`-`, `--`, `null`, dll.).
  - Menambahkan event hook `saving` pada model `Family` untuk menormalisasi semua kolom string karakteristik fisik bangunan, sanitasi, listrik, bansos, catatan, serta desimal/numerik nullable (`floor_area`, `rental_*`) menjadi `null` saat bernilai kosong atau simbol strip.
  - Memperbarui parser import `ListFamilies` (`parseBuildingType`, `parseOwnershipProof`, `parseFloorMaterial`, `parseWallMaterial`, `parseRoofMaterial`, `parseCondition`, `parseToiletFacility`, `parseClosetType`, `parseFecesDisposal`, `parseWaterSource`, `parseLightingSource`, `parseElectricityPower`, `parseOwnershipStatus`, `parseAssistanceType`, `parseFloorArea`, `cleanNullableNumeric`) agar secara konsisten mengembalikan `null` jika sel kosong atau berupa simbol placeholder.
- **Pengecekan & Pengetatan Nilai Null Data Individu (`Citizen`)**:
  - Memperbarui accessor `getBpjsStatusAttribute` dan `getCitizenshipStatusAttribute` pada model `Citizen` agar tidak memalsukan nilai kosong/strip menjadi status default (`'Tidak Terdaftar'` atau `'Tinggal di Rumah Ini'`).
  - Memperbarui accessor `getGenderAttribute` agar mengembalikan `null` jika nilai kosong dan tidak dapat disimpulkan dari NIK (bukan string `'-'`).
  - Memperluas event hook `saving` pada model `Citizen` untuk membersihkan seluruh atribut kategori kependudukan (`education_level`, `education`, `job`, `job_status`, `school_participation`, `bpjs_status`, `citizenship_status`, `marital_status`, `family_relation`, `domicile_address_type`, `has_digital_wallet`, `place_of_birth`, `religion`, `blood_type`, dan `gender`) ke `null` jika kosong atau simbol strip.
  - Memperbarui parser import `ListCitizens` dengan menambahkan `parseGender` (mencegah simbol `'-'` salah terbaca menjadi `'Laki-laki'`) dan memperketat parser `parseMaritalStatus`, `parseFamilyRelation`, `parseDomicileAddressType`, `parseHasDigitalWallet`, `parseCitizenshipStatus`, dan `parseBpjsStatus` untuk mengembalikan `null`.

## [1.26.102] - 2026-09-09

### Changed
- **Penerapan Empty State Konsisten pada Grafik Demografi Beranda**:
  - Mengganti elemen kosong kustom dengan komponen standar `<x-empty-state :compact="true">` pada kontainer grafik demografi di Beranda (`resources/views/home.blade.php`).
  - Mengintegrasikan transisi JavaScript agar otomatis beralih menampilkan komponen `<x-empty-state>` yang seragam dan informatif saat kategori dropdown yang dipilih (seperti Pekerjaan atau Pendidikan) belum memiliki data terisi.

## [1.26.101] - 2026-09-09

### Changed
- **Penyempurnaan Tampilan Grafik Demografi Beranda**:
  - Menambahkan konfigurasi `noData` pada grafik ApexCharts di Beranda (`resources/views/home.blade.php`) agar menampilkan pesan "Belum ada data tersedia" secara elegan saat kategori yang dipilih (Pekerjaan atau Pendidikan) belum memiliki data terisi.
  - Menyembunyikan label pusat donat saat rangkaian data kosong agar tidak menimpa teks keterangan kosong.

## [1.26.100] - 2026-09-09

### Changed
- **Penyempurnaan Partisipasi Sekolah Kosong (Null)**:
  - Memperbarui accessor `getSchoolParticipationAttribute` pada model `Citizen` agar mengembalikan `null` jika data kosong atau berupa simbol strip.
  - Memperbarui hook `saving` pada model `Citizen` untuk menormalisasi nilai kosong/strip pada kolom `school_participation` menjadi `null`.
  - Menyesuaikan import `ListCitizens` agar mengembalikan `null` untuk `school_participation` jika kolom atau sel kosong.

## [1.26.99] - 2026-09-09

### Changed
- **Penyempurnaan Penanganan Nilai Kosong Data Kependudukan**:
  - Menghapus accessor `getEducationLevelAttribute` pada model `Citizen` yang sebelumnya secara otomatis mengonversi nilai kosong menjadi `'Tidak Punya Ijazah SD'`.
  - Menambahkan normalisasi otomatis pada event `saving` di model `Citizen` sehingga nilai kosong, spasi, maupun tanda strip (`'-'`, `'--'`, `'null'`, `'tidak ada'`, `'kosong'`) pada kolom `education_level`, `education`, `job`, dan `job_status` disimpan sebagai `null`.
  - Memperbarui parser import data kependudukan (`parseEducationLevel`, `parseJob`, `parseJobStatus` di `ListCitizens`) agar mengembalikan `null` saat sel bernilai kosong atau berupa simbol strip/placeholder (bukan fallback ke `'Lainnya'`).
  - Menambahkan filter `where('education', '!=', '')` pada kueri cache diagram pendidikan di `HomeController`.
- **Restrukturisasi & Pembersihan Seeder Basis Data**:
  - Menghapus seeder dusun dan menyisakan 1 seeder aparatur desa (Kepala Desa) pada `VillageProfileSeeder`.
  - Menghapus seeder dummy fasilitas umum, daftar permohonan surat, daftar pengaduan warga, buku tamu, dan data kependudukan dummy (`PopulationSeeder`) dari `DatabaseSeeder`.
  - Menyisakan 1 seeder pop-up infografis aktif pada `PopupInfographicSeeder`.
  - Memisahkan berkas seeder gabungan menjadi lebih modular (`ApbdesSeeder`, `DocumentSeeder`, `GalleryAndPotentialSeeder`, `PopupInfographicSeeder`, `ServiceSeeder`).
- **Penyelarasan Teks & Tampilan Halaman Publik**:
  - Menyelaraskan teks judul, deskripsi meta, dan jumlah total pada halaman Pengumuman, Dokumen, Publikasi, Dataset, serta APBDes.
  - Menyesuaikan tata letak grid kartu APBDes agar adaptif (`md:grid-cols-2` jika 2 kategori dan `lg:grid-cols-3` jika 3 kategori).

## [1.26.98] - 2026-09-09

### Changed
- **Optimasi Performa Kueri & Caching Database**:
  - Menambahkan eager loading `Post::with('category')` pada `PostController::show` untuk mengeliminasi kueri tambahan *lazy-loading* saat membaca artikel berita.
  - Meng-cache hitungan postingan per kategori (`posts_categories_with_count`) di `PostController::index` selama 1 jam.
  - Meng-cache struktur organisasi dan pohon hirarki jabatan aparatur desa (`officials_tree_and_list`) di `OfficialController::index`.
  - Meng-cache daftar lembaga kemasyarakatan desa (`institutions_list`) di `InstitutionController::index`.
  - Memperluas mekanisme *real-time cache invalidation* di `AppServiceProvider` untuk membersihkan cache kategori berita dan lembaga desa secara instan saat data dimutasi di panel admin.
- **Optimasi Pengiriman Aset & Rendering Frontend**:
  - Menambahkan header HTTP `immutable` pada `public/.htaccess` untuk berkas CSS/JS hasil build Vite (`app-[hash].css` dan `app-[hash].js`), mengeliminasi pengiriman kueri HTTP 304 revalidation berulang saat pengguna berpindah halaman.
  - Menerapkan *static memoization* pembacaan manifest Vite (`public/build/manifest.json`) pada `resources/views/layouts/app.blade.php` untuk menghemat operasi I/O disk server.
  - Menambahkan atribut `decoding="async"` pada elemen gambar publik (Beranda, Berita, Pengumuman, Galeri, Aparatur, Lembaga, dan Publikasi) agar peramban merender teks dan tata letak secara *non-blocking*.

## [1.26.97] - 2026-09-09

### Added
- **Pencarian Dokumen Publik**: Menambahkan fitur pencarian dokumen berbasis judul dan deskripsi pada `DocumentController` serta bilah pencarian responsif pada halaman `/dokumen` lengkap dengan tombol pembersih pencarian (*clear*).
- **Pengujian Frontend**: Menambahkan pengujian integrasi pencarian dokumen dan akses halaman galeri dengan deskripsi pada `FrontendAccessTest`.

### Changed
- **Penyempurnaan Tampilan Galeri & Modal Lightbox**:
  - Menyembunyikan teks deskripsi pada *hover overlay* kartu grid galeri agar tampilan kartu lebih bersih dan fokus pada judul serta tanggal.
  - Menampilkan deskripsi galeri secara proporsional di dalam modal *lightbox* pada halaman galeri (`/galeri`) dan cuplikan galeri di Beranda (`/`).
  - Mengubah tata letak modal *lightbox* menjadi *flexbox* kolom (`flex-col`) dengan pembatasan skala video YouTube (`max-h-full` dan lebar proporsional terhadap tinggi layar), mencegah *overlap* antara bingkai video dengan teks informasi (tanggal, judul, deskripsi) serta memastikan kontrol pemutar YouTube tidak terhalang.
- **Perapian Konten Pengumuman**: Menghilangkan duplikasi konten pengumuman pada halaman `/pengumuman` dengan hanya menampilkannya di dalam akordion *dropdown* (`x-collapse`), serta memperpendek label tombol menjadi "Baca Selengkapnya" / "Tutup".

## [1.26.96] - 2026-09-09

### Changed
- **Optimasi Performa Middleware Pelacakan Pengunjung**: Mengonversi `TrackVisitor` menjadi terminable middleware (`terminate()`) sehingga pemrosesan log pengunjung, kalkulasi hash IP, dan pencatatan database berjalan setelah HTTP response dikirimkan ke peramban (*zero TTFB latency delay*). Menambahkan cache geolokasi IP selama 7 hari untuk menghindari pemanggilan outbound API berulang.
- **Optimasi Bootstrap Request & Global Caching**:
  - Meng-cache pengaturan situs (`site_settings_all`) permanen hingga data pengaturan diubah, mengeliminasi pengecekan skema `Schema::hasTable('settings')` dan `Setting::pluck(...)` pada setiap request.
  - Meng-cache ringkasan statistik pengunjung (`visitor_stats_summary`) dan koordinat kantor desa (`office_facility_coords`) untuk skema SEO Schema.org.
  - Memperbaiki dan melengkapi observer pembersihan cache beranda, profil, dan statistik (`$clearHomeCache`).
- **Pembersihan Database Query dari Template Blade**: Menghilangkan query langsung database dari berkas view `layouts/app.blade.php`, `home.blade.php`, `filament/admin/logo.blade.php`, dan widget admin `visit-site-widget.blade.php` sesuai standar arsitektur sistem.
- **Peningkatan Efisiensi Agregasi & Caching Controller**:
  - Mengubah perulangan kalkulasi anggaran APBDes di `HomeController` menjadi 1 query agregasi tunggal dengan `join` dan `groupBy`.
  - Meng-cache pop-up infografis beranda, data APBDes (`apbdes_categories`), peta spasial dusun/fasilitas, daftar layanan, serta sitemap XML dengan pemilihan kolom minimal (`slug`, `updated_at`).
  - Menambahkan version-based caching pada `StatisticService` untuk mereduksi beban query indikator statistik kependudukan.
- **Indeks Database Performa**: Menambahkan migration indeks database pada tabel `citizens` (`status`, `gender`, `dusun_id`, `family_id`, `job_status`, `education`), `visitor_logs` (`ip_hash`), `budget_realizations` (`year`, `budget_category_id`), `posts` (`published_at`, `category_id`), dan `announcements` (`published_at`).

## [1.26.95] - 2026-09-08

### Fixed
- **Perbaikan Bentang Lebar Card Modal Audit Log**: Menambahkan konfigurasi satu kolom (`columns(1)`) pada root skema infolist dan `columnSpanFull()` pada card `Section` di `AuditLogResource` agar card membentang penuh (100%) mengisi seluruh ruang modal dialog tanpa menyisakan kekosongan kolom.

## [1.26.94] - 2026-09-08

### Changed
- **Penyesuaian Lebar & Tata Letak Modal Audit Log**: Menyesuaikan lebar modal aksi rincian pada `AuditLogResource` menjadi ukuran proporsional (`Width::Large` / `lg`) dari sebelumnya ukuran standar yang terlalu lebar (`4xl`). Mengatur ulang tata letak infolist menjadi grid 2 kolom yang rapi dan simetris.

## [1.26.93] - 2026-09-08

### Changed
- **Penyederhanaan Modal Audit Log**: Menghapus bagian rincian tabel perbandingan perubahan data (nilai lama vs baru) pada modal aksi rincian `AuditLogResource`. Modal kini berfokus menampilkan ringkasan informasi utama log audit (waktu, pengguna, aksi, deskripsi, IP address, dan perangkat/browser) secara bersih dan cepat tanpa memuat data atribut besar.

## [1.26.92] - 2026-09-08

### Changed
- **Penyederhanaan dan Pemfilteran Audit Log**:
  - Menyaring atribut internal dan sensitif (`remember_token`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `email_verified_at`, `created_at`, `updated_at`, `deleted_at`) pada trait `Auditable` agar tidak mencatat riwayat perubahan data yang tidak perlu (seperti pembaruan token login).
  - Membersihkan tag HTML dan meringkas konten teks panjang (`strip_tags` dan pemotongan teks maksimal 120 karakter) agar tidak membebani database audit log.
  - Memperbarui antarmuka rincian `AuditLogResource` di Filament: mengganti tampilan blok kode JSON mentah menjadi tabel perbandingan perubahan data (Atribut, Nilai Sebelum, Nilai Sesudah) yang rapi, berlabel bahasa Indonesia, dan mendukung mode gelap.
  - Menyederhanakan tampilan informasi User Agent menjadi format nama peramban dan sistem operasi yang manusiawi (contoh: `Chrome (Windows)`, `Safari (macOS)`).
  - Menyembunyikan bagian tabel perubahan data secara otomatis pada log aktivitas masuk dan keluar (`login`/`logout`).

## [1.26.91] - 2026-09-03

### Fixed
- **PHP FatalError `yield` di luar fungsi pada halaman `/peta`**: Mengganti pemanggilan `@yield()` di dalam blok `@php` pada `resources/views/layouts/app.blade.php` dengan `$__env->yieldContent()`. Penggunaan `@yield()` di dalam blok `@php` dikompilasi menjadi kata kunci `yield` PHP yang hanya valid di dalam fungsi generator, menyebabkan `FatalError: The "yield" expression can only be used inside a function` pada semua halaman yang meneruskan nilai section SEO (title, meta_description, meta_image, dll.) ke layout utama.

## [1.26.90] - 2026-09-03

### Fixed
- **Koneksi Database Produksi**: Mengubah `DB_HOST` dari `localhost` (Unix socket) menjadi `127.0.0.1` (TCP) pada seluruh 5 server produksi (`massaile`, `tompobulu`, `lamattiriattang`, `lappacinrana`, `duampanuae`) untuk mencegah error `SQLSTATE[HY000] [2002] No such file or directory` pada shared hosting Hostinger.
- **Double-escape `&amp;` pada meta tag**: Memperbaiki double HTML-escaping pada `<title>`, `og:title`, `og:description`, `twitter:title`, `twitter:description`, `og:url`, dan `canonical` di `resources/views/layouts/app.blade.php`. Nilai kini disiapkan via blok `@php` dan dirender dengan `{{ }}` sehingga karakter `&` tidak menjadi `&amp;` di SERP Google.
- **H1 tanpa spasi pada halaman beranda**: Mengubah struktur `Desa<br><span>` menjadi dua `<span class="block">` terpisah di `resources/views/home.blade.php` agar crawler membaca teks H1 sebagai `"Desa [Nama Desa]"` bukan `"Desa[Nama Desa]"`.

### Security
- **HSTS Header**: Menambahkan header `Strict-Transport-Security: max-age=31536000; includeSubDomains` pada `SecurityHeaders` middleware untuk memaksa koneksi HTTPS secara permanen.
- **CSP img-src diperkuat**: Menghapus `http:` dari direktif `img-src` pada Content Security Policy guna mencegah celah mixed-content pada gambar.
- **X-XSS-Protection dihapus**: Menghapus header deprecated `X-XSS-Protection: 1; mode=block` karena sudah tidak didukung oleh browser modern dan digantikan oleh CSP.

## [1.26.89] - 2026-09-02

### Changed
- **Notifikasi Backup**: Menonaktifkan pengiriman notifikasi (Telegram & Email) untuk proses backup yang berjalan sukses (`BackupWasSuccessfulNotification`) dan pemeriksaan kesehatan backup yang normal (`HealthyBackupWasFoundNotification`) pada `config/backup.php` guna menjaga efisiensi dan kebersihan saluran notifikasi. Notifikasi kegagalan (`BackupHasFailedNotification`, `UnhealthyBackupWasFoundNotification`, `CleanupHasFailedNotification`) tetap aktif.

## [1.26.88] - 2026-08-29

### Fixed
- **Filter Notifikasi Error Pemindai/Bot Livewire & Klien HTTP**:
  - Menyempurnakan exception handler di `bootstrap/app.php` dengan menyaring semua exception internal dari namespace `Livewire\` (seperti `CannotUpdateLockedPropertyException`, `RootTagMissingFromViewException`, `CorruptComponentPayloadException`, `MethodNotFoundException`, dll.) akibat request manipulasi (*payload tampering/probing*) dari bot scanner liar agar tidak memicu notifikasi `SYSTEM ERROR` palsu ke Telegram.
  - Menambahkan penyaringan token CSRF kedaluwarsa (`TokenMismatchException`) dan seluruh respon HTTP error sisi klien (`HttpExceptionInterface` dengan status code `< 500`).

## [1.26.87] - 2026-08-28

### Fixed
- **Stabilitas Eksekusi Database Backup & Google Drive Resilience**:
  - Memperbaiki deklarasi method `App\Notifications\Backup\HasTelegramNotification::via(): array` (menghapus parameter `$notifiable`) agar kompatibel dengan `Spatie\Backup\Notifications\BaseNotification::via(): array` pada PHP 8.2/8.3 untuk mencegah fatal error bertipe *signature mismatch* (exit code 255) saat notifikasi backup dipicu.
  - Menambahkan konfigurasi `dump` pada koneksi `mysql` dan `mariadb` di `config/database.php` dengan parameter peredam error MySQL 8 (`--no-tablespaces --column-statistics=0 --set-gtid-purged=OFF --skip-comments`) untuk mencegah kegagalan `mysqldump` akibat hak akses `PROCESS` pada shared hosting cPanel/CloudLinux.
  - Membungkus seluruh error operasional Google Drive ke dalam standar exception Flysystem `UnableToWriteFile` dan `UnableToReadFile` pada `App\Services\GoogleDriveAdapterWrapper`.
  - Menambahkan *try-catch guard* dan *fallback adapter* pada inisialisasi driver Google Drive serta event listener `CommandStarting` pada `App\Providers\AppServiceProvider` guna mencegah proses `backup:run` berhenti secara mendadak dengan exit code 255.

## [1.26.86] - 2026-08-28

### Added
- **Modal Carousel Track & Touch Gestures**:
  - Menerapkan arsitektur rel geser horizontal (*GPU-accelerated horizontal carousel track*) `transform: translateX(-[index * 100]%) duration-500 ease-out` pada Popup Infografis Beranda, Lightbox Galeri Beranda, Halaman Galeri (`/galeri`), dan Halaman Aparatur (`/aparatur`).
  - Menambahkan dukungan gestur usap layar sentuh mobile (*touch swipe gesture*) dengan *passive touch event listeners* (`@touchstart.passive` & `@touchend.passive`) dan ambang batas sensitivitas sentuhan.
  - Menambahkan navigasi tombol panah keyboard desktop (`←` / `→`) dengan pengkondisian status modal aktif.

### Changed
- **SEO & Meta Snippet Standarisasi**:
  - Menyeragamkan format judul SEO (2 kata utama) pada seluruh halaman publik (`/profil`, `/potensi`, `/pengaduan`, `/kontak`, `/berita`, `/pengumuman`, `/galeri`, `/dokumen`, `/publikasi`, `/statistik`, `/aparatur`, `/lembaga`).
  - Mengubah judul dan heading APBDes menjadi tahun berjalan dinamis (`APBDes {{ date('Y') }}`).
  - Memperbarui SEO Title dan Meta Description halaman Beranda ke format ringkas (~135 karakter).
- **Penyelarasan UI Modal & Tombol Responsif**:
  - Menstandarisasi skala ukuran tombol modal (Tutup, Panah Navigasi, Counter Badge) menjadi proporsional lintas viewport (`w-10 sm:w-12 md:w-14`).
  - Menghapus garis border semu (`ring-1 ring-white/20`) dan menetapkan dimensi intrinsik gambar `w-auto h-auto object-contain rounded-2xl shadow-2xl` agar pas sempurna tanpa ruang kosong (*letterbox*).
  - Menyeragamkan label tombol autentikasi di Topbar desktop dan Drawer mobile (`Login`, `Logout`, `Dashboard`).

## [1.26.85] - 2026-08-27

### Added
- **Auto-Frame Foto Berita Portrait**:
  - Menambahkan parameter `padPortraitToLandscape` pada `App\Helpers\ImageHelper::convertToWebp` untuk mengonversi gambar bertipe portrait (tinggi > lebar) menjadi kanvas standar 16:9 dengan latar belakang blur alami dari foto asli serta foto utama tetap tajam di tengah.
  - Mengaktifkan fitur auto-frame 16:9 pada model `App\Models\Post` agar foto berita portrait tampil proporsional dan tidak terpotong aneh saat dibagikan ke media sosial (WhatsApp, Facebook, Twitter).
  - Menambahkan pengujian otomatis unit test `test_portrait_post_image_is_auto_framed_to_16_by_9` pada `tests/Feature/CMSContentTest.php`.

### Changed
- **Tampilan Gambar Berita**:
  - Memperbarui rasio container gambar utama berita pada `resources/views/posts/show.blade.php` dari pembatasan rasio kaku 21:9 menjadi fleksibel (`max-h-[550px] object-cover`) agar foto tidak terpotong ekstrem di halaman website.
  - Menghapus perulangan teks judul pada tombol bagikan WhatsApp (`resources/views/posts/show.blade.php`) sehingga hanya mengirimkan tautan URL murni dan membiarkan Open Graph preview merender kartu ringkasan secara bersih.

### Fixed
- **Notifikasi Telegram Saat Pengujian**:
  - Menonaktifkan pengiriman notifikasi Telegram pada event autentikasi (login/gagal), mutasi akun admin, mutasi pengaturan, dan system error saat pengujian otomatis berlangsung (`app()->runningUnitTests()` / `app()->environment('testing')`) atau jika kredensial bot Telegram kosong.
  - Mengosongkan variabel `TELEGRAM_BOT_TOKEN` dan `TELEGRAM_CHAT_ID` pada `phpunit.xml`.

## [1.26.84] - 2026-08-15

### Changed
- **Notifikasi Backup**: Menonaktifkan pengiriman notifikasi Telegram dan email saat proses pembersihan backup (*cleanup*) berhasil tanpa error (`CleanupWasSuccessfulNotification`) pada `config/backup.php` guna menghindari notifikasi harian yang tidak diperlukan. Notifikasi untuk kegagalan cleanup (`CleanupHasFailedNotification`) tetap dipertahankan.

## [1.26.83] - 2026-08-14

### Changed
- **Optimalisasi Strategi Backup & Penyesuaian Notifikasi Telegram**:
  - Mengubah jadwal pencadangan rutin pada `routes/console.php` menjadi **Backup Database Harian** (`backup:run --only-db`) setiap pukul 02:00 WITA dan **Backup File Mingguan** (`backup:run --only-files`) setiap hari Minggu pukul 03:00 WITA untuk mencegah beban I/O tinggi dan error batas temporary file `ZipArchive` di shared hosting.
  - Mengimplementasikan `App\Services\Backup\CustomCleanupStrategy` untuk melacak jumlah file dan kapasitas penyimpanan yang dibersihkan/dihapus secara akurat.
  - Memperbarui format notifikasi Telegram pada `App\Notifications\Backup\HasTelegramNotification` untuk menampilkan informasi ruang yang dihapus (`Ruang Dihapus`) dan sisa kapasitas penyimpanan (`Sisa Penyimpanan`), serta menghapus bagian daftar file terbaru yang redundan saat proses pembersihan arsip (*cleanup*).

## [1.26.82] - 2026-08-13

### Fixed
- **Perbaikan Integrasi Google Drive & Optimasi Ukuran Backup**:
  - Memperbarui kredensial OAuth 2.0 (refresh token & client secrets) untuk integrasi remote backup Google Drive.
  - Mengecualikan folder riwayat backup lama (`storage/app/private`), cache npm (`.npm-cache`), log (`storage/logs`), dan repositori git (`.git`) dari aturan arsip `config/backup.php`.
  - Mengurangi ukuran file zip backup secara drastis dari ~250MB–1GB menjadi 4MB–18MB per desa sehingga pengunggahan harian menjadi sangat cepat dan efisien.

## [1.26.81] - 2026-08-11

### Fixed
- **Stabilitas & Ketahanan Database (Layout)**: Membungkus pencarian lokasi kantor desa (`PublicFacility`) pada Schema Markup JSON-LD di [`app.blade.php`](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php) menggunakan blok `try-catch` dan pengecekan `Schema::hasTable()`. Hal ini mencegah kegagalan total tampilan halaman (`ViewException`) ketika koneksi MySQL server pada hosting terbatas atau mengalami kendala jaringan sesaat.

## [1.26.80] - 2026-08-07

### Fixed
- **Aksesibilitas (A11y)**: Meningkatkan rasio kontras warna pada label statistik (`text-slate-500`) dan *heading* beranda (`text-primary-700`) agar memenuhi standar kepatuhan warna aksesibilitas (lolos Lighthouse).

## [1.26.79] - 2026-08-07

### Changed
- **UI/UX**: Mengubah warna teks nama desa (*brand name*) pada *navbar* di Mode Gelap menjadi putih murni (`dark:text-white`) untuk meningkatkan kontras visual dan aksesibilitas keterbacaan.

## [1.26.78] - 2026-08-07

### Fixed
- **Konfigurasi Sistem**: Sinkronisasi variabel internal `'version'` di `config/app.php` agar mencerminkan versi rilis *changelog* yang sebenarnya secara akurat.

## [1.26.77] - 2026-08-07

### Changed
- **Penyempurnaan Komponen Interaktif (UI)**:
  - **Efek Aktif Tombol**: Menambahkan kelas utilitas `active:scale-95` dan `disabled:opacity-50` secara merata pada tombol-tombol kustom di halaman Statistik (opsi chart, dropdown ekspor) dan halaman Aparatur (tombol modal struktur SOTK) guna memberikan ilusi sentuhan (*tactile feedback*) yang nyata di perangkat seluler.
  - **Validasi Formulir Visual**: Merombak tampilan *input text* pada halaman Buku Tamu dan Layanan Pengaduan agar merespons secara individual terhadap validasi *error*. Garis batas (*border*) dan cincin fokus (*ring*) akan menyala merah (`border-rose-500`) secara eksklusif hanya pada kotak yang gagal melewati filter validasi *backend*.

## [1.26.76] - 2026-08-07

### Added
- **Standard Operating Procedure (SOP)**: Merapikan panduan alur kerja rilis dan kompilasi CSS di dalam berkas dokumentasi sistem (`GEMINI.md`) agar selaras seratus persen dengan memori pengembangan terbaru.

## [1.26.75] - 2026-08-07

### Changed
- **Penyempurnaan Ekstra Mode Gelap (Dark Mode)**:
  - **Prose Invert Global**: Memperluas cakupan utilitas `dark:prose-invert` ke seluruh halaman yang merender teks dari *WYSIWYG editor* (Profil, Potensi, Layanan, Lembaga, Pengumuman) agar elemen *heading*, *list*, dan tulisan tebal tidak hilang tertelan latar belakang gelap.
  - **Efek Seamless Hero Section**: Menambahkan transisi latar belakang pada komponen *Hero Section* (baik di Beranda maupun di 15 halaman internal lainnya) dari `bg-slate-900` (mode terang) menjadi `dark:bg-slate-950` (mode gelap). Ini menciptakan ilusi kanvas tanpa batas (*borderless/seamless blend*) antara *Hero* dan sisa halaman saat mode gelap diaktifkan, serta mengurangi silau efek pendar cahaya (*blur orbs*).
  - **Responsivitas Grafik Beranda**: Menyelamatkan grafik ApexCharts di Beranda dari warna teks statis yang tak terlihat di mode gelap dengan warna variabel dinamis (`isDark`), serta menambahkan `MutationObserver` khusus agar grafik otomatis di-*re-render* secara instan tiap kali sakelar tema ditekan tanpa perlu memuat ulang halaman.

## [1.26.74] - 2026-08-06

### Changed
- **Penyempurnaan Mode Gelap (Dark Mode) Ekstensif**:
  - **Toolbar ApexCharts (Statistik)**: Menyuntikkan CSS khusus pada halaman statistik untuk memperbaiki tampilan *toolbar* dan menu *dropdown* ApexCharts yang sebelumnya tidak memiliki penyesuaian untuk mode gelap.
  - **Tabel Hover Dinamis (Statistik)**: Memperbaiki utilitas Tailwind pada tabel indikator dari `dark:hover` menjadi `dark:group-hover` agar warna *sticky column* tersinkronisasi saat satu baris di-*hover*.
  - **Prose Invert (Berita)**: Menambahkan utilitas `dark:prose-invert` pada *WYSIWYG* detail berita agar elemen *list/bullet* dan tabel ikut berubah terang di latar gelap.
  - **Info Pengumuman (Berita)**: Menjinakkan warna gradien terang pada kartu Pengumuman Resmi menjadi skema *dark slate* elegan saat mode gelap aktif, sambil membalikkan tombolnya menjadi *primary* (CTA).
  - **Peta Pintar (Kontak)**: Menerapkan CSS Filter mutakhir (`dark:invert dark:hue-rotate-180 dark:opacity-90`) pada Google Maps iframe sehingga otomatis menjelma menjadi *Dark Map* yang ramah mata.
  - **Tombol Terkamuflase (Dokumen)**: Memperbaiki tombol "Unduh Dokumen" (`bg-slate-900`) yang sebelumnya tersembunyi karena membaur dengan warna latar kartu di mode gelap.

## [1.26.73] - 2026-08-05

### Added
- **Mode Gelap Halaman Publik**: Menerapkan varian `dark:` pada tujuh halaman yang sebelumnya belum didukung, sesuai Poin 2 `DESIGN.md`:
  - **Detail Berita** (`posts/show`), **Galeri** (`galleries/index`), **Potensi Desa** (`pages/potensi`), **Layanan Mandiri** (`pages/layanan`), **Pengaduan** (`pages/pengaduan`), **Aparatur Desa** (`officials/index`), dan **APBDes** (`apbdes/index`).
- **Mode Gelap Paginasi**: Menerapkan varian `dark:` pada berkas paginasi bersama (`vendor/pagination/tailwind`) yang dipakai enam halaman daftar (Pengumuman, Dataset, Dokumen, Galeri, Berita, Publikasi), mencakup tombol seluler (termasuk kondisi nonaktif), teks jumlah data, tombol navigasi, nomor halaman, dan pemisah elipsis.

### Changed
- **Grafik APBDes Adaptif**: Warna teks dan tema *tooltip* ApexCharts kini mengikuti mode gelap yang aktif saat halaman dimuat. Palet seri data tetap statis sesuai pengecualian Poin 2 `DESIGN.md`.
- **Cincin Progres APBDes**: Mengganti `stroke` bernilai heksadesimal tetap menjadi `currentColor` agar mengikuti kelas tema.
- **Modal Bagan Aparatur**: Menambahkan padanan mode gelap khusus untuk kerangka modal (latar, tajuk, tombol, petunjuk). Elemen bagan (`.oc-*`) sengaja dibiarkan terang karena dikloning apa adanya saat ekspor PDF, sehingga warna gelap akan ikut terbawa ke dokumen hasil.

## [1.26.72] - 2026-08-05

### Fixed
- **Perbaikan Fatal Error JSON-LD**: Memperbaiki sintaks `@context` pada `resources/views/announcements/index.blade.php` dengan menambahkan *escape* ganda (`@@context`) agar tidak dibaca sebagai *Blade directive* yang menyebabkan `syntax error, unexpected end of file`.

## [1.26.71] - 2026-08-04

### Added
- **Optimasi SEO & Peta Spasial (Google Search Snippet)**:
  - Menambahkan variasi ejaan dinamis pada JSON-LD Schema.org (`alternateName`) untuk mengatasi perbedaan penulisan nama desa (termasuk variasi ejaan spasi/tersambung untuk Desa Tompobulu / Tompo Bulu, Lappacinrana / Lappa Cinrana, dan Lamatti Riattang / Lamattiriattang).
  - Menambahkan tipe lembaga resmi `GovernmentOffice` pada Schema.org untuk meningkatkan otoritas peringkat pencarian lokal (Local SEO).
  - Mengintegrasikan properti `hasMap` dan `GeoCoordinates` secara otomatis dari fitur Peta Spasial (`PublicFacility`) jika koordinat lokasi kantor desa diinput oleh admin.
  - Menambahkan `SpecialAnnouncement` JSON-LD Schema.org pada modul pengumuman publik.

### Changed
- **Formulasi Meta Tags Beranda**:
  - Memperbarui Title Tag Halaman Beranda menjadi `Desa [Nama Desa] - Portal Resmi Pemerintah Desa` untuk pembobotan kata kunci utama yang lebih tinggi pada algoritma Google.
  - Memperbarui Meta Description Beranda dengan menyertakan nama Desa, Kecamatan, dan Kabupaten tanpa singkatan untuk meningkatkan relevansi pencarian wilayah.
  - Menambahkan variasi kata kunci geografis pada tag HTML `meta_keywords`.

## [1.26.70] - 2026-08-01

### Changed
- **Penyempurnaan Antarmuka Premium (UI/UX)**: Menyelaraskan sisa 100% halaman publik statis (Statistik, Publikasi, Open Data, Layanan Mandiri, Pengaduan, Buku Tamu, Kontak, Peta, Profil, Potensi) untuk sepenuhnya mengadopsi standar desain Premium Enterprise.
- **Tipografi Halaman Minor**: Memperbesar dan menebalkan ukuran seluruh teks judul (*heading*) dan *counter* data (*font-black tracking-tight*) pada halaman Statistik, Open Data, Layanan, Pengaduan, Buku Tamu, Peta, Profil, dan Potensi.
- **Efek Kedalaman Global**: Menerapkan kelas utilitas pembungkus kartu `shadow-lg shadow-slate-200/50` secara konsisten pada setiap kotak informasi dan modal publik (termasuk halaman Kontak, Layanan, Pengaduan, Buku Tamu, dan Peta Spasial).
- **Tipografi Modal Sukses**: Mempertegas notifikasi modal (*success alert popup*) pada halaman Layanan, Pengaduan, dan Buku Tamu.
- **Cinematic Lightbox Infografis**: Merombak tampilan modal popup infografis di beranda dari kotak bergaris (*boxed modal*) menjadi antarmuka *borderless fullscreen* dengan teks melayang (persis seperti desain galeri).
- **Responsivitas Perangkat Seluler (Mobile)**: Mengoptimalkan grid pada kartu Statistik dan Layanan Cepat, serta ukuran *font hero* di beranda agar tampil sempurna (*stacking* satu kolom) pada perangkat ponsel berlayar sempit tanpa memotong teks.
- **Tipografi Hero Beranda**: Memperbaiki judul utama hero beranda agar mengalir lebih natural (*natural wrap*) tanpa paksaan baris baru (sebelum akhirnya dikembalikan menjadi dipisah baris sesuai instruksi), namun tetap mempertahankan efek teks bergradasi emas (`bg-gradient-to-r from-primary-400 to-primary-600`) tanpa *italic*, serta bayangan dramatis (`drop-shadow-2xl`) agar terasa lebih eksklusif.
- **Penyelarasan Vertikal Lightbox Spesifik Modul**: Menerapkan pengaturan bantalan (*padding*) yang berbeda pada setiap modal Cinematic Lightbox agar ukuran media maksimal sesuai rasio masing-masing:
  - **Beranda (Infografis)**: Bantalan bawah sangat luas (`pb-40`) untuk poster tinggi vertikal, dan bantalan atas ditekan seminimal mungkin (`pt-12`) agar visual tetap berukuran raksasa.
  - **Galeri**: Mengurangi ketebalan bantalan atas (`pt-12`) dan bantalan samping (`px-16`) secara signifikan agar foto lanskap dan terutama pemutar video (YouTube) bisa memuai *ultra-lebar* mencapai batas maksimal layar.
  - **Foto Aparatur**: Bantalan sedang dengan ruang atas cukup renggang (`pt-16`) dan bawah leluasa (`pb-32`) agar proporsi pas foto tegak (rasio *3:4* atau *4:5*) tampil penuh wibawa dan tidak berdesakan dengan bingkai.

## [1.26.69] - 2026-08-01

### Changed
- **Desain UI Premium (Beranda & Tata Letak Utama)**: Melakukan perombakan total halaman Beranda (`home.blade.php`) dan tata letak utama (`app.blade.php`) menjadi desain kelas atas (Glassmorphism, tipografi tebal `font-black`, bayangan kedalaman `shadow-2xl`, dan animasi interaktif).
- **Tipografi Hero Global**: Mengelevasi seluruh teks judul (`<h1>`) pada area pahlawan (*Hero Section*) di belasan halaman publik (Profil, Layanan, Kontak, Berita, APBDes, dst) menjadi `text-5xl md:text-7xl font-black tracking-tight drop-shadow-2xl` agar terlihat jauh lebih megah dan solid.
- **Lightbox Sinematik**: Mengubah modal pratinjau Galeri menjadi antarmuka *borderless fullscreen* dengan resolusi kaku ganda (*video & photo locked canvas*) serta peletakan teks keterangan yang melayang secara absolut.
- **Manajemen Galeri (Filament)**: Merapikan urutan kolom tabel Galeri (Thumbnail dipindah ke sisi terkiri dan diubah menjadi bentuk persegi besar), serta memperbaiki ketidakcocokan data Seeder `photo` menjadi `foto` agar lencana tabel berfungsi.
- **Pengaturan Profil Desa**: Menghapus konfigurasi "Judul Sambutan Kepala Desa" (karena pendekatan minimalis) dan merelokasi "Isi Sambutan" ke tab *Pengaturan -> Pemerintahan*.
- **Teks Seeder Default**: Menyingkat teks sambutan bawaan Kepala Desa pada berkas `SettingSeeder.php` agar tampil proporsional pada *layout* kartu yang padat.

## [1.26.68] - 2026-08-01

### Changed
- **Sistem Desain (UI/UX)**: Menambahkan status interaksi mutlak (`active:scale-95`, `focus:ring-2`) pada beberapa tombol minor (menu *mobile*, tombol keluar/masuk, tombol *reset filter*) agar selaras dengan aksesibilitas Poin 6 `DESIGN.md`.
- **Merek & Ikon Sosial**: Menerapkan warna asli/merek (biru untuk Facebook, merah untuk YouTube, hijau untuk WhatsApp, dll.) pada ikon sosial media secara statis (bawaan) pada *Footer*, halaman Kontak, dan tombol Berbagi di *detail* Berita, sesuai pengecualian warna pada Poin 2 `DESIGN.md`.

## [1.26.67] - 2026-08-01

### Changed
- **Sistem Desain (UI/UX)**: Menyelaraskan kelas utilitas Tailwind yang tersisa (seperti mengubah `tracking-[0.2em]` menjadi `tracking-widest` dan `rounded-[32px]` menjadi `rounded-3xl`) pada halaman kategori Transparansi (APBDes, Statistik, Dataset, Publikasi) dan Layanan (Layanan Mandiri, Pengaduan, Buku Tamu, Kontak, Peta) agar sepenuhnya patuh pada pedoman `DESIGN.md`.

## [1.26.66] - 2026-08-01

### Changed
- **Notifikasi Telegram**: Memperjelas dan merapikan format pesat notifikasi Telegram untuk *Cleanup* arsip backup (`📂 Backup Terbaru:`) agar lebih mudah dibaca.

## [1.26.65] - 2026-07-31

### Changed
- **Tampilan Galeri**: Menghapus *badge* logo YouTube pada antarmuka kartu galeri (video) di halaman beranda.

## [1.26.64] - 2026-07-31

### Changed
- **Notifikasi Telegram**: Menonaktifkan pesan peringatan saat akun admin baru dibuat, admin dihapus, atau pengaturan krusial diubah, jika aksi tersebut dilakukan oleh `super_admin`.

### Fixed
- **Konfigurasi CSS**: Memperbaiki *bug* variabel warna rekursif pada `--color-primary-500` ke atas di berkas `app.css`.

## [1.26.63] - 2026-07-31
- **Penyelarasan Total Sistem Desain (DESIGN.md)**:
  - Merapikan dan menyelaraskan 15+ halaman publik (Beranda, Pengumuman, APBDes, Dataset, Dokumen, Galeri, Kontak, Layanan Mandiri, Pengaduan Warga, Peta Spasial, Potensi Desa, Berita, Publikasi Data, Statistik, dan Buku Tamu) mengacu pada pedoman `DESIGN.md`.
  - Mengubah Hero Section, Breadcrumbs, dan aksen warna statis `emerald` di seluruh halaman publik menjadi token warna tema dinamis `primary` (`primary-500` / `primary-600` / `primary-400`).
  - Menyelaraskan elevasi kontainer dan kartu statis menjadi `border border-slate-200/80 shadow-lg shadow-slate-200/50` atau `shadow-xs` tanpa efek melayang (*no floating hover on static cards*) sesuai Poin 6.3 DESIGN.md.
  - Memastikan seluruh tombol aksi interaktif mendukung 6 kondisi antarmuka (`hover`, `focus-visible:ring-2`, `active:scale-95`, `disabled`, `loading`).
  - Menyempurnakan Modal Popup Sukses (pada Layanan, Pengaduan, dan Buku Tamu) dengan tombol silang penutup (X) di luar modal.

## [1.26.62] - 2026-07-31

### Added
- **Resiliensi Seeder & Anti Path-Traversal**: Mengimplementasikan logika *generator* PDF mandiri (*raw byte string*) dan modifikasi *copy* berkas gambar pada kelas Seeder, demi mencegah galat tautan terputus (404/403) dan blokade keamanan *Path Traversal* dari Flysystem saat `migrate:fresh --seed` dieksekusi pertama kali.

### Changed
- **Pembersihan Arsip Dokumentasi**: Menghapus seluruh folder `docs/` lama untuk dipersiapkan restrukturisasi ulang.
- **Penyuntingan Aturan (*Rules*)**: Merapikan daftar pedoman `GEMINI.md` secara terpusat, mengapitalisasi secara otomatis, dan mengadopsi prinsip antarmuka (*Natural UI*) menjadi aturan global.
- **Notifikasi Telegram**: Menonaktifkan pesan peringatan sukses *login* secara khusus bagi `super_admin` untuk mencegah *spam* di grup pemantauan (*System Monitor*).

### Fixed
- **Tautan Unduhan Publikasi**: Memperbaiki rujukan kolom dari yang sebelumnya `file_path` menjadi `pdf_file` pada halaman publikasi, sehingga fungsi unduh berjalan normal.

## [1.26.61] - 2026-07-30

### Fixed
- **Optimasi Download PDF SOTK**: Memperbaiki masalah unduhan PDF Struktur Organisasi yang *stuck* di lingkungan produksi dengan mengaktifkan opsi `useCORS` dan menerapkan `imageTimeout` maksimal 15 detik pada pustaka `html2canvas`.

## [1.26.60] - 2026-07-30

### Changed
- **Standarisasi UI & Audit Keamanan**:
  - Menyelaraskan kelengkungan desain antarmuka (*border-radius*) menjadi konsisten 100%: seluruh form/kontainer utama menggunakan `rounded-[32px]`, dan seluruh komponen modal/pop-up menggunakan `rounded-[28px]`.
  - Merapikan pemformatan pedoman pengembangan internal dan instruksi pedoman keamanan (*Security Rules*) pada `GEMINI.md`.
  - Kompilasi ulang aset CSS menggunakan Vite.

## [1.26.59] - 2026-07-30

### Changed
- **Penyempurnaan Halaman Lembaga Desa & Seeder**:
  - Mengubah struktur form dan database `Institutions` (menghapus `motto`, menggantinya dengan array JSON `management` menggunakan komponen `Repeater` pada Filament Admin).
  - Merombak UI publik halaman Lembaga Desa menggunakan desain kartu simetris dengan Modal Lightbox beranimasi (identik dengan Potensi Desa) lengkap dengan badge ikon pintar berdasarkan jabatan.
  - Memastikan *safe migration* untuk kolom `management` dan `motto` yang kompatibel jika dieksekusi di *production* tanpa risiko bentrok.
  - Mengubah penamaan file gambar (PDF/PNG) seeder pada `DocumentAndPublicationSeeder` dan `StatisticAndPopupSeeder` agar sesuai dengan konteks lokal.
  - Memperbaiki nama *class seeder* dari `AdditionalModuleSeeder` menjadi `GalleryAndFacilitySeeder` agar lebih semantik.

## [1.26.58] - 2026-07-30

### Changed
- **Penyederhanaan UI & Penghapusan CTA Publik**:
  - Mengubah judul "Daftar Dokumen" menjadi "Semua Dokumen" di halaman Dokumen.
  - Menghapus 3 sub-heading penjelas di halaman Profil Desa.
  - Menambahkan cuplikan (snippet) potongan isi berita di card berita pada halaman Beranda.
  - Menghapus card/banner CTA "Data Statistik Lengkap" di halaman Profil Desa.
  - Menghapus card/banner CTA "Profesional, Akuntabel, dan Transparan" di halaman Aparatur.
  - Menghapus card/banner CTA "Bersama Membangun Desa" di halaman Lembaga.
  - Menghapus card/banner CTA "Punya Pertanyaan Mengenai Anggaran?" di halaman APBDes.
  - Menyesuaikan proporsi ukuran form pencarian pada fitur Lacak Layanan agar seragam dan konsisten dengan form Lacak Pengaduan (lebar maksimal proporsional).

### Changed
- **Penyederhanaan UI Halaman Layanan, Pengaduan, dan Buku Tamu**:
  - Mengubah desain navigasi tab pada form pelacakan & pengajuan menjadi model klasik (*border-bottom*) yang di-tengah (centered) agar lebih rapi.
  - Mengurangi keramaian visual dengan menghapus teks sub-judul dan peringatan deskriptif berlebihan.
  - Mengubah notifikasi berhasil (inline success alert) menjadi Modal Pop-up bergaya elegan dan konsisten pada halaman Buku Tamu.
  - Mempersingkat *Flash Session* notifikasi sukses dari controller menjadi satu kata kunci tegas (`"Terkirim!"`) demi menghindari judul modal yang kepanjangan.
  - Menyesuaikan lebar kotak modal konfirmasi (`w-fit` dan `max-w-md`) pada ketiga halaman tersebut agar lebih proporsional mengikuti teks konten di dalamnya.

## [1.26.56] - 2026-07-30

### Optimized
- **Peningkatan Umur Cache (Cache TTL) pada CDN**:
  - Mengunci versi Alpine.js ke spesifik versi `@3.14.1` (dari sebelumnya dinamis `@3.x.x`) pada file `layouts/app.blade.php`. Hal ini memungkinkan CDN jsDelivr memberikan kebijakan *Cache-Control* maksimal selama 1 tahun (sebelumnya hanya 7 hari karena penggunaan tag dinamis), sehingga menyelesaikan peringatan Lighthouse *"Use efficient cache lifetimes"*.

## [1.26.55] - 2026-07-29

### Fixed & Optimized
- **Optimasi Lanjutan Lighthouse & PageSpeed Insights**:
  - Mengubah pemuatan CSS utama kembali ke render-blocking (`<link rel="stylesheet">`) namun tetap menyertakan `<link rel="preload">` untuk menghindari FOUC (Flash of Unstyled Content) saat pertama kali halaman dimuat, dengan menambahkan header cache 1 tahun pada `.htaccess` untuk mengimbangi dampaknya.
  - Menambahkan deklarasi eksplisit `@font-face` dengan `font-display: swap` untuk FontAwesome di inline CSS guna membatalkan deklarasi `font-display: block` bawaan dari CDN, menghemat FCP latency ~60ms.
  - Memecah rantai dependensi sekuensial (Network dependency tree) dengan me-preload langsung tiga berkas `woff2` milik FontAwesome dari CDN Cloudflare di `<head>` halaman.
- **Perbaikan Dimensi & Skalabilitas WebP**:
  - Menambahkan dukungan per-konteks (`$maxDimension` opsional) pada `ImageHelper::convertToWebp` agar gambar bisa di-resize mendekati ukuran sebenarnya.
  - Mengatur target lebar ukuran file foto aparatur menjadi maksimal 500px dan gambar infografis maksimal 700px.
  - Membuat dan menjalankan script migrasi (`2026_07_29_233200_resize_existing_images_to_display_dimensions.php`) untuk melakukan proses crop/resize ulang terhadap file `.webp` lama agar lebih optimal.
- **Perbaikan Bug Variabel JS**:
  - Memperbaiki error ganda pendefinisian peubah `let currentPopChart` di `home.blade.php` yang mengakibatkan `Uncaught SyntaxError`.

## [1.26.54] - 2026-07-29

### Optimized & Fixed
- **Optimasi LCP Breakdown & Preload Image Discoverability**:
  - Mengubah wrapper `<template x-if="isOpen">` menjadi `<div x-show="isOpen">` pada popup infografis [home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php) agar gambar LCP terdeteksi langsung oleh Preload Scanner sejak awal dokumen HTML diparse.
  - Menghapus atribut `loading="lazy"` dan delay `setTimeout` pada modal popup beranda, serta menyisipkan `<link rel="preload" as="image" fetchpriority="high">` pada `<head>` untuk mengeliminasi *Resource Load Delay* (2.500 ms menjadi 0 ms).
- **Pengurangan Unused JavaScript & CSS**:
  - Menerapkan *dynamic IntersectionObserver loading* untuk library ApexCharts (~172 KiB savings) di [home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php), script baru di-download ketika section grafik berada di area viewport.
  - Menerapkan *interaction-based lazy loading* untuk Widget Aksesibilitas UserWay (~27 KiB savings) di [layouts/app.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php).
  - Menggunakan `requestIdleCallback` untuk pemuatan stylesheet FontAwesome (~18 KiB savings) agar terbebas dari *blocking critical rendering path*.

## [1.26.53] - 2026-07-29

### Fixed & Optimized
- **Optimasi Autoresize WebP & Aksesibilitas Tombol Navigasi Seluler**:
  - Menambahkan fitur auto-resize dimensi maksimal `800px` pada [ImageHelper.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Helpers/ImageHelper.php) untuk mengompres ukuran file WebP baru hingga ~70% lebih kecil guna mempercepat pemuatan LCP perangkat seluler.
  - Menambahkan 3 lapis teks aksesibel (`aria-label`, `title`, dan `<span class="sr-only">`) pada tombol Hamburger Menu Seluler di [layouts/app.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php) untuk menuntaskan nilai Accessibility 100/100 Sempurna.

## [1.26.52] - 2026-07-29

### Fixed & Optimized
- **Pembaruan Sintaks Content Security Policy (CSP) untuk Vite Dev Server & Aksesibilitas ARIA**:
  - Memperbarui format direktif CSP pada [SecurityHeaders.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Http/Middleware/SecurityHeaders.php) dan [.htaccess](file:///Users/abedzul/Desktop/htdocs/desa-cms/public/.htaccess) menggunakan aturan `http://*:5173` & `ws://*:5173` agar kompatibel dengan Vite Dev Server tanpa menimbulkan peringatan sintaks *invalid IPv6 source* di browser.
  - Menambahkan relasi `aria-labelledby` dan atribut dimensi eksplisit gambar infografis pada [home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php) & [galleries/index.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/galleries/index.blade.php) untuk mengoptimalkan skor Lighthouse Mobile.

## [1.26.51] - 2026-07-29

### Optimized
- **Optimasi Resource Hints & Preload Prioritas Font**:
  - Menambahkan atribut `fetchpriority="high"` pada preloading Font Google (`Inter` & `Poppins`) serta menambahkan `preconnect` ke CDN FontAwesome/Google Static di [layouts/app.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php) untuk mempercepat waktu render awal (*First Contentful Paint* & *LCP*).

## [1.26.50] - 2026-07-29

### Fixed & Whitelisted
- **Penambahan Domain UserWay Widget pada Content Security Policy (CSP)**:
  - Mendaftarkan `https://cdn.userway.org` dan `https://api.userway.org` ke dalam direktif CSP (`script-src`, `style-src`, `font-src`, `img-src`, `frame-src`, `connect-src`) pada middleware `SecurityHeaders` ([SecurityHeaders.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Http/Middleware/SecurityHeaders.php)) dan konfigurasi web server ([.htaccess](file:///Users/abedzul/Desktop/htdocs/desa-cms/public/.htaccess)).
  - Mencegah pemblokiran skrip Widget Aksesibilitas UserWay oleh aturan keamanan browser.

## [1.26.49] - 2026-07-29

### Fixed & Configured
- **Konfigurasi Header Content-Security-Policy (CSP) Web Server LiteSpeed (.htaccess)**:
  - Menyisipkan aturan `Header set Content-Security-Policy` pada berkas [public/.htaccess](file:///Users/abedzul/Desktop/htdocs/desa-cms/public/.htaccess) dengan direktif `'unsafe-eval'` & `'unsafe-inline'` agar server LiteSpeed/Apache di hosting tidak lagi menimpa atau memblokir eksekusi skrip Alpine.js v3.

## [1.26.48] - 2026-07-29

### Optimized & Fixed
- **Pemuatan Dinamis Embed Player YouTube (`Conditional Iframe Rendering`)**:
  - Mengubah pemuatan `<iframe>` YouTube pada modal Lightbox Galeri Beranda ([home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php)) dan Galeri Utama ([galleries/index.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/galleries/index.blade.php)) menggunakan kondisi reaktif `x-if="lightboxOpen && currentItem.type === 'video'"`.
  - Mengeliminasi *request* koneksi latar belakang dan *third-party cookie issues* pada muatan awal (*initial page load*), mempercepat kecepatan muat halaman, dan menghilangkan peringatan Chrome DevTools.

## [1.26.47] - 2026-07-29

### Added & Fixed
- **Content Security Policy (CSP) Header & Aksesibilitas ARIA**:
  - Membuat middleware `App\Http\Middleware\SecurityHeaders` untuk mengirimkan header HTTP **`Content-Security-Policy`** yang memperbolehkan `'unsafe-eval'` secara khusus untuk runtime Alpine.js v3 tanpa mengorbankan keamanan.
  - Menambahkan header keamanan web pendukung: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `X-XSS-Protection`, dan `Referrer-Policy`.
  - Memperbaiki aksesibilitas ARIA pada modal Infografis Beranda ([home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php)) dengan atribut `aria-labelledby="popup-infographic-title"` agar ramah pembaca layar (*screen reader*).
  - Meningkatkan kontras warna teks judul modal ke `text-emerald-700` untuk memenuhi rasio kontras WCAG AAA.

## [1.26.46] - 2026-07-29

### Fixed & Optimized
- **Optimasi Privasi & Performa Embed YouTube (`youtube-nocookie.com`)**:
  - Memperbarui domain iframe embed video YouTube pada Halaman Utama Galeri ([galleries/index.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/galleries/index.blade.php)) dan Beranda ([home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php)) dari `www.youtube.com` menjadi `www.youtube-nocookie.com`.
  - Menghilangkan *third-party cookies* pelacak YouTube, meningkatkan skor Lighthouse/Speed Best Practices, dan memastikan keamanan data pengunjung.

## [1.26.45] - 2026-07-29

### Added
- **Migrasi Penanganan Gambar Terlanjur Upload di Production**:
  - Membuat berkas migrasi baru `2026_07_29_220500_force_batch_convert_images_to_webp.php` agar saat `php artisan migrate` dijalankan di server Production, sistem langsung mengonversi seluruh gambar fisik lama (`.jpg`, `.jpeg`, `.png`) ke format WebP, memperbarui record database, dan membersihkan cache secara otomatis.

## [1.26.44] - 2026-07-29

### Added & Fixed
- **Fitur Konversi Otomatis ke WebP untuk Berkas Baru & Lama**:
  - Membuat helper `App\Helpers\ImageHelper` untuk menangani konversi otomatis gambar diunggah (`.jpg`, `.jpeg`, `.png`) ke format WebP terkompresi hemat ruang (kualitas 80%).
  - Memasang event listener `saving`/`creating`/`updating` pada seluruh Model utama (`Post`, `Gallery`, `Official`, `PopupInfographic`, `VillagePotential`, `Institution`, `Publication`).
  - Menyempurnakan migrasi database `2026_07_29_201500_convert_existing_images_to_webp.php` agar secara otomatis mengonversi gambar fisik lama di production, memperbarui tautan database, menghapus gambar asli non-webp, dan membersihkan cache secara aman.
  - Memperbarui kelengkungan modal Potensi Desa ([pages/potensi.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/pages/potensi.blade.php)) menjadi `rounded-[28px]` dan menyelaraskan seluruh modal publik.

## [1.26.43] - 2026-07-29

### Added & Changed
- **Harmonisasi Desain Modal & Fitur Slider Lightbox**:
  - Menambahkan fitur slider karusel pada modal Lightbox Galeri Beranda, Galeri Utama, dan Aparatur Desa lengkap dengan navigasi panah melayang (`Prev`/`Next`/`Close`) di luar area modal, dukungan tombol keyboard `←`/`→`, serta indikator counter (`1 / N`) di kiri atas layar.
  - Memperbarui grid galeri di Halaman Utama menjadi layout **Rapi Simetris 16:10 (`aspect-[16/10]`)** tanpa border kartu dan efek info pada hover overlay.
  - Menghapus seksi Publikasi dari Beranda dan mengubah seksi Galeri Beranda menjadi grid 4-kolom *full-width* dengan judul **"Galeri Foto & Video"**.
  - Mengembalikan rasio pasfoto aparatur pada modal ke `aspect-[4/5]` dengan `object-cover object-top`.
  - Memperbarui kepekatan backdrop overlay (`bg-slate-950/90 backdrop-blur-md z-[9999]`) dan kelengkungan kartu modal (`rounded-[28px]`) secara seragam pada halaman Layanan Surat Online & Pengaduan Warga.

## [1.26.42] - 2026-07-29

### Fixed
- **Perbaikan Garis Penghubung Diagram SOTK**:
  - Menghapus properti `overflow: hidden` pada elemen kartu `.oc-card` agar garis vertikal penghubung (`::before` & `::after`) tidak terpotong.
  - Memindahkan `overflow: hidden` ke elemen pembungkus foto (`.oc-photo`) dengan kelengkungan sudut atas (`rounded-t-2xl` / `16px`).
  - Memperbarui skrip `renderOcTree` agar merender seluruh node tingkat teratas (root nodes) secara dinamis.

## [1.26.41] - 2026-07-29

### Added & Fixed
- **Pengaturan Posisi Foto (`object-top`) & Pratinjau Fullscreen**:
  - Menambahkan properti CSS `object-top` pada gambar foto aparatur agar wajah/kepala aparatur sejajar di posisi atas tanpa terpotong.
  - Menambahkan fitur interaktif modal pratinjau foto *fullscreen* (lengkap dengan nama & posisi) ketika kartu foto aparatur diklik oleh pengunjung.

## [1.26.40] - 2026-07-29

### Changed
- **Pembaruan Desain Frame Foto Aparatur Desa**:
  - Mengubah bentuk frame foto aparatur pada grid kartu utama dan diagram SOTK ([officials/index.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/officials/index.blade.php)) dari bundar (`rounded-full`) menjadi kotak melengkung (`rounded-2xl` / `12px`).

## [1.26.38] - 2026-07-29

### Changed
- **Pembaruan Desain Frame Foto Aparatur Desa**:
  - Mengubah bentuk frame foto aparatur pada grid kartu utama dan diagram SOTK ([officials/index.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/officials/index.blade.php)) dari bundar (`rounded-full`) menjadi kotak melengkung (`rounded-2xl` / `12px`).

## [1.26.37] - 2026-07-29

### Removed
- **Pembersihan Berkas & Rujukan Gambar Dummy (`gallery_dummy`)**:
  - Membuat migrasi `2026_07_29_201854_remove_gallery_dummy_references.php` untuk mereset seluruh rujukan `gallery_dummy` di tabel `galleries` menjadi `null` dan menghapus berkas fisiknya.
  - Memperbarui model [Gallery.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Models/Gallery.php) agar menggunakan `meta.webp` sebagai fallback placeholder tanpa lagi bergantung pada `gallery_dummy.jpg`.

## [1.26.36] - 2026-07-29

### Fixed
- **Validasi Ganda Jalur Physical Storage pada Migrasi WebP**:
  - Memperbarui `2026_07_29_201500_convert_existing_images_to_webp.php` agar memeriksa keberadaan file `.webp` baik pada `public/storage/` (direktori fisik hosting) maupun `storage/app/public/`.

## [1.26.35] - 2026-07-29

### Fixed
- **Pengoptimalan Rute Init & Pembersihan Cache Otomatis**:
  - Memperbarui rute `/init` (`web.php`) untuk memeriksa keberadaan file gambar fisik di `public/storage/` maupun `storage/app/public/`.
  - Mengintegrasikan `Cache::flush()` pada rute `/init` agar data beranda/slider yang ter-cache segera diperbarui dengan tautan gambar yang telah dipulihkan.

## [1.26.34] - 2026-07-29

### Fixed
- **Pengoptimalan Fitur Konversi & Pemulihan Tautan Gambar 404 (Auto Convert & Force Revert)**:
  - Memperbarui rute `/init` (`web.php`) dan migrasi `2026_07_29_201000_convert_existing_images_to_webp.php` agar secara aktif mengonversi berkas fisik asli (`.jpg`/`.png`) ke WebP jika ditemukan di server production, atau memaksa mengembalikan tautan DB ke ekstensi asli jika berkas `.webp` gagal dibuat.

## [1.26.33] - 2026-07-29

### Fixed
- **Fitur Pemulihan Otomatis Tautan Gambar 404 (Auto Revert & Init Route)**:
  - Mengubah migrasi `2026_07_29_200500_convert_existing_images_to_webp.php` agar secara otomatis mengembalikan tautan database dari `.webp` ke format asli (`.jpg`/`.jpeg`/`.png`) apabila file `.webp` fisiknya tidak ditemukan di server production.
  - Memperbarui rute `/init` pada `routes/web.php` untuk memindai dan memperbaiki seluruh tautan 404 yang terlanjur berubah ke WebP saat diakses oleh Super Admin.

## [1.26.32] - 2026-07-29

### Fixed
- **Pembaruan Timestamp File Migrasi WebP**:
  - Mengubah timestamp migrasi menjadi `2026_07_29_200000_convert_existing_images_to_webp.php` agar otomatis terdeteksi dan dieksekusi ulang saat proses deployment di server production.

## [1.26.31] - 2026-07-29

### Fixed
- **Optimasi Query Migrasi WebP (Pencegahan Respon 404)**:
  - Mengubah query pembaruan tabel di migrasi `2026_07_29_194716_convert_existing_images_to_webp.php` menggunakan `get()` dengan pembungkusan klausa `WHERE` yang aman.
  - Memastikan tautan database tetap utuh pada format asal (`.jpg`/`.png`) apabila berkas fisik `.webp` belum ada di storage server, sehingga mengeliminasi potensi error 404 pada antarmuka publik.

## [1.26.30] - 2026-07-29

### Fixed
- **Validasi Keberadaan Berkas Fisik & Sinkronisasi Storage (Pencegahan 404)**:
  - Menambahkan pengondisian `file_exists` pada migrasi `2026_07_29_194716_convert_existing_images_to_webp.php` sehingga nama berkas di database **hanya diubah ke .webp jika file fisiknya benar-benar tersedia** di server.
  - Memperbarui `deploy.sh` dengan perintah penyalinan otomatis dari `storage/app/public/` ke `public/storage/` fisik hosting untuk memastikan ketersediaan berkas WebP baru di production.

## [1.26.29] - 2026-07-29

### Added & Optimized
- **Penyeragaman Pengaturan Upload Gambar WebP & Pemetaan Migrasi**:
  - Menyesuaikan seluruh skema formulir `FileUpload` pada Filament Admin (Berita, Galeri, Aparatur, Infografis Popup, Lembaga Desa, Publikasi Data, Potensi Desa) dengan batasan format `acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])` dan ukuran maksimal 2MB.
  - Memperbarui pemetaan kolom gambar di migrasi `2026_07_29_194716_convert_existing_images_to_webp.php` agar mencakup seluruh modul gambar secara presisi (termasuk kolom `cover` pada publikasi).

## [1.26.28] - 2026-07-29

### Added & Optimized
- **Migrasi Otomatis Konversi Berkas Gambar ke Format WebP**:
  - Membuat migrasi `2026_07_29_194716_convert_existing_images_to_webp.php` untuk mengonversi seluruh berkas gambar `.jpg`/`.png` lama di storage ke format `.webp` yang lebih hemat ukuran dan memperbarui tautan path di database secara aman.
  - Memperbarui gambar statis sistem (`meta.webp` dan `sinjai.webp`) di `public/img/` dengan penghematan hingga >89%.
  - Menyesuaikan pengaturan `FileUpload` pada `PostForm.php` untuk menerima tipe file WebP.

## [1.26.27] - 2026-07-29

### Optimized
- **Optimalisasi Performa & Kecepatan Muat (SPEED.md)**:
  - Mengimplementasikan `font-display: swap` untuk font FontAwesome di [layouts/app.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php) guna mencegah *render-blocking font delay*.
  - Menambahkan `<link rel="preload" as="image" fetchpriority="high">` untuk gambar LCP (foto Kepala Desa) di [home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php).
  - Menambahkan `preconnect` dan `dns-prefetch` untuk `cdn.jsdelivr.net` serta atribut `defer` pada skrip ApexCharts.

## [1.26.26] - 2026-07-29

### Fixed
- **Perbaikan Aksesibilitas Rasio Kontras Warna (WCAG AA)**:
  - Memperbaiki warna tombol Dashboard Statistik (`bg-emerald-700` hover `bg-emerald-800`) dan badge Berita Utama pada [home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php).
  - Memperbaiki tingkat keterbacaan teks kredensial/footer KALAMANGNA pada [layouts/app.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/layouts/app.blade.php) (`text-slate-300` dan penambahan `underline` pada tautan).

## [1.26.25] - 2026-07-29

### Fixed
- **Perbaikan Presisi Kontras Aksesibilitas WCAG AA (Target Skor 100)**:
  - Memperbaiki rasio kontras warna pada seluruh elemen UI yang terdaftar dalam `SPEED.md` (Infografis label, Sambutan Kepala Desa, Luas Wilayah, Subtitle Demografi, Target APBDes, Berita Utama badge, dan Teks Footer/Copyright) agar memenuhi standar kontras tinggi WCAG AA.

## [1.26.24] - 2026-07-29

### Removed
- **Pembersihan Perintah Kompresi Gambar Redundan**:
  - Menghapus perintah `media:optimize-images` dan pemanggilannya dari `deploy.sh` serta rute `/init` (`web.php`) karena proses kompresi & *resize* gambar sudah secara otomatis dan efisien ditangani oleh komponen Filament Upload (`imageResizeTargetWidth` & `maxSize`) pada saat berkas diunggah.

## [1.26.23] - 2026-07-29

### Fixed
- **Otorisasi Hak Akses Panel Filament Admin**:
  - Mengimplementasikan antarmuka `FilamentUser` dan method `canAccessPanel()` pada model `User.php` untuk memastikan pengguna dengan peran `super_admin` maupun `admin_desa` mendapatkan otorisasi resmi masuk ke panel admin tanpa kendala `403 Forbidden`.

## [1.26.22] - 2026-07-29

### Added
- **Fitur Kompresi Foto Lama & Pengaturan FileUpload**:
  - Menambahkan perintah Artisan `php artisan media:optimize-images` untuk mengompresi dan melakukan *resize* otomatis pada foto-foto lama yang sudah terlanjur berada di folder `storage/app/public`.
  - Mengintegrasikan perintah kompresi foto otomatis pada rute `/init` untuk kemudahan eksekusi di server produksi.
  - Memperbarui seluruh skema `FileUpload` pada Admin Panel Filament (Berita, Aparatur, Galeri, Infografis Popup, Publikasi, Potensi Desa) dengan opsi `maxSize(2048)` dan petunjuk kompresi otomatis.

## [1.26.21] - 2026-07-29

### Changed
- **Kompilasi Aset Frontend & Panduan Gemini Agent**:
  - Menjalankan `npm run build` (Vite) untuk menghasilkan bundle kompilasi CSS & JS produksi terbaru (`public/build/assets`).
  - Memperbarui aturan kerja `GEMINI.md` terkait kewajiban kompilasi CSS sebelum melakukan `git push`.

## [1.26.20] - 2026-07-29

### Fixed
- **Optimasi Kontras Warna WCAG AA (Target Skor Aksesibilitas 100)**:
  - Mengubah seluruh aksen teks hijau pada navigasi header (`layouts/app.blade.php`) dan bagian publik beranda (`home.blade.php`) dari `text-emerald-600` menjadi `text-emerald-700` untuk memenuhi standar rasio kontras warna tinggi di atas latar terang.

## [1.26.19] - 2026-07-29

### Fixed
- **Penyempurnaan Lanjutan Aksesibilitas (Skor 95+)**:
  - Mengubah tag judul kartu statistik beranda (`home.blade.php`) dari `<h3>` menjadi `<p>` agar susunan hierarki heading linier dan tidak melompat.
  - Meningkatkan kontras teks deskripsi & item kontak footer (`layouts/app.blade.php`) dari `text-slate-400` ke `text-slate-300` untuk keterbacaan tinggi di atas latar gelap.

## [1.26.18] - 2026-07-29

### Fixed
- **Peningkatan Aksesibilitas (PageSpeed Audit 90+)**:
  - Menambahkan tag `<label>` & atribut `aria-label` pada elemen pemilih `<select>` di Beranda (`home.blade.php`) dan Halaman Statistik (`statistics/index.blade.php`) untuk mendukung pembaca layar (*screen reader*).
  - Meningkatkan kontras warna teks footer dari `text-emerald-500` menjadi `text-emerald-400` pada latar belakang gelap (`layouts/app.blade.php`) sesuai standar WCAG AA.
  - Merapikan hierarki judul footer (`layouts/app.blade.php`) dari `<h4>` menjadi `<h2>` agar navigasi dokumen berurutan secara konsisten.

## [1.26.17] - 2026-07-29

### Changed
- **Optimasi Performa PageSpeed & Cache Header**:
  - Menambahkan aturan `Cache-Control: max-age=31536000, public` pada `public/.htaccess` untuk mempercepat pemuatan aset statis (gambar, CSS, JS, font) di browser pengunjung.
  - Menambahkan `loading="eager"` dan `fetchpriority="high"` pada foto Kepala Desa di Beranda Hero (`home.blade.php`), featured image artikel (`posts/show.blade.php`), dan berita utama (`posts/index.blade.php`) untuk menurunkan skor LCP (*Largest Contentful Paint*).

## [1.26.16] - 2026-07-29

### Added
- **Normalisasi Otomatis Import Excel (Keluarga & Penduduk)**: Menambahkan method parser normalisasi pada `ListFamilies` dan `ListCitizens` untuk merapikan seluruh isi teks pilihan *dropdown* (misal: jenis bangunan, bahan atap/dinding/lantai, kondisi fisik, fasilitas toilet, sumber air/listrik, daya listrik, BPJS, domisili, keberadaan, dll.) sebelum disimpan ke database agar konsisten dengan Filament Form Select options.
- **Migration Data Cleanup (Batch Normalization)**: Menambahkan berkas migrasi `2026_07_29_170000_batch_normalize_existing_families_and_citizens_data.php` untuk merapikan dan menyeragamkan data lama yang sudah terlanjur diunggah di database tanpa perlu mengunggah ulang berkas Excel.

## [1.26.15] - 2026-07-28

### Added
- **Standardisasi Empty State**: Menambahkan dan menyeragamkan desain ilustrasi UI *empty state* (saat data kosong) di seluruh halaman publik (APBDes, Dokumen, Berita, Pengumuman, Profil, dll.) menggunakan komponen blade `<x-empty-state>`.

### Changed
- **Penyempurnaan Tampilan Publik Berita**: Merapikan *badge* kategori pada card berita (menghapus *badge* "Utama", menghapus ikon, dan menyeragamkan warna latar menjadi *emerald*).
- **Standarisasi Dropdown Filament**: Mengatur komponen *Select* Filament agar menggunakan UI dropdown interaktif standar `native(false)` secara global (diatur dari `AppServiceProvider`).
- **Penyempurnaan Teks Bantuan Form**: Menyingkat teks bantuan (*helper text*) pada berbagai Form Admin (misal: Keluarga, Dusun) agar lebih ringkas dan langsung pada intinya, serta menghilangkan kata 'Dusun' pada *placeholder* Dusun.
- **Izin Hak Akses Admin Desa**: Menyempurnakan logika `DefaultDataSeeder` untuk *Role & Permissions*. `super_admin` diberikan seluruh izin secara dinamis, sementara `admin_desa` mendapatkan akses penuh *kecuali* untuk manajemen pengguna, peran, log audit, dan *backup*.

## [1.26.14] - 2026-07-28

### Fixed
- **Pengaturan Tautan Login & Dashboard Admin**: Menambahkan atribut `target="_blank" rel="noopener"` pada tautan **Dashboard** dan **Login Admin** di *topbar desktop* maupun *mobile menu* agar selalu membuka di tab baru secara aman.

## [1.26.13] - 2026-07-28

### Added
- **CategorySeeder**: Menambahkan seeder otomatis untuk kategori berita (`Berita Utama`, `Program Desa`) dan kategori APBDes (`Pendapatan`, `Belanja`).
- **Pelacakan Status Real-time**: Mengintegrasikan Alpine.js & Fetch API (AJAX) pada tab Lacak Pengaduan Warga dan Layanan Mandiri untuk memeriksa status permohonan secara instan tanpa *page reload*.
- **Modal Popup Konfirmasi & Salin Tiket**: Menampilkan modal popup konfirmasi sukses secara interaktif setelah pengajuan pengaduan/layanan dilengkapi tombol *Salin Tiket* (clipboard) dan tombol *Lacak Status Sekarang*.
- **Opsi Satuan Luas Wilayah Dinamis**: Menambahkan field `village_area_unit` pada menu Profil Desa di Filament Admin (pilihan `km²`, `m²`, `Ha`) yang secara otomatis mengubah satuan luas di Beranda dan Halaman Profil.

### Changed
- **Peningkatan Presisi Penentuan Kepala Desa**: Mengubah pencarian Kepala Desa di beranda dari teks jabatan (`position LIKE %Kepala Desa%`) menjadi kolom baku `level = 1`.
- **Pengurutan Otomatis Data Terbaru**: Menambahkan `defaultSort('created_at', 'desc')` pada tabel Filament Permohonan Layanan dan Pengaduan Warga agar pengajuan terbaru otomatis berada di paling atas.
- **Pembersihan Media Sosial**: Menghapus referensi dan tombol TikTok & WhatsApp dari bagian media sosial di Halaman Kontak dan Footer Website.
- **Penyempurnaan Deskripsi & Form**:
  - Menyempurnakan deskripsi header Halaman Publik Dokumen (menghapus kata "formulir layanan").
  - Mengubah placeholder luas wilayah di Filament Admin menggunakan koma (`12,5`).
  - Mengubah skema form di Filament Admin (Berita, Layanan, Dokumen, Pengumuman, Aparatur, Publikasi, Fasilitas Umum, Potensi, Pengguna, Buku Tamu, Kategori Statistik, Penduduk, Keluarga, dll.) menjadi tata letak *Grid multi-kolom* yang simetris.
  - Mengonfigurasi seluruh tabel di Filament Admin (23 modul) untuk menampilkan aksi baris **Edit** (`EditAction`) dan **Hapus** (`DeleteAction`) serta menyembunyikan kolom `slug` secara default.
- **Standarisasi Komponen Empty State Publik**: Menerapkan komponen Blade `<x-empty-state>` pada 13 halaman publik dan 4 widget beranda.

## [1.26.12] - 2026-07-27

### Fixed
- **Penyelarasan & Penyederhanaan Dokumentasi Proyek**: Memperbarui dan menyelaraskan seluruh dokumen teknis proyek di `docs/` (`0_COVER_AND_PREFACE`, `2_REQUIREMENTS_ANALYSIS`, `4_IMPLEMENTATION`, `8_USER_GUIDE`, `10_MAINTENANCE`, `11_APPENDIX`) dan `README.md` agar konsisten dengan arsitektur sistem versi 1.26.12.

## [1.26.11] - 2026-07-27

### Fixed
- **Pengurutan Cadangan Paling Baru (Date Descending)**: Menambahkan `defaultSort('date', 'desc')` dan logika fallback `sortBy('date', 'desc')` pada `CustomBackupDestinationListRecords` untuk menampilkan daftar cadangan secara otomatis dari tanggal yang paling baru.

## [1.26.10] - 2026-07-27

### Fixed
- **Pengembalian Import Class `MaximumStorageInMegabytes`**: Mengembalikan klausa import `use Spatie\Backup\Tasks\Monitor\HealthChecks\MaximumStorageInMegabytes;` di `config/backup.php` untuk menyelesaikan error pengawasan status kesehatan cadangan (`backup:monitor`).

## [1.26.9] - 2026-07-27

### Added
- **Integrasi Google Drive Remote Backup**: Menambahkan penggerak penyimpanan cloud Google Drive (`masbug/flysystem-google-drive-ext`) dengan pembungkus `GoogleDriveAdapterWrapper` untuk penanganan exception Flysystem v3.
- **Subfolder Cadangan Berbasis Nama Desa**: Mengonfigurasi nama folder cadangan secara dinamis mengambil nama desa (`Setting::where('key', 'village_name')`) dan menyimpannya tepat di dalam target `sharedFolderId` Google Drive.
- **Proteksi Akses Inisialisasi Route `/init`**: Membatasi route `/init` khusus untuk pengguna berhak akses `super_admin`.

## [1.26.8] - 2026-07-27

### Fixed
- **Penyelarasan Timezone Halaman Cadangan**: Mengintegrasikan `CustomBackupDestinationListRecords` untuk mengonversi tanggal backup dari UTC ke `Asia/Makassar` (WITA) serta mendaftarkannya pada Livewire component registry untuk mencegah kesalahan 419 *Page Expired* saat polling otomatis.

## [1.26.7] - 2026-07-27

### Fixed
- **Pembersihan & Pengonversian Nama Provinsi**: Menambahkan migrasi data `clean_english_region_names` dan pemetaan SQL `CASE WHEN` di `TopLocationsTableWidget` untuk secara otomatis mengonversi seluruh variasi nama provinsi Bahasa Inggris ke Bahasa Indonesia yang seragam.

## [1.26.6] - 2026-07-27

### Fixed
- **Perbaikan Properti `VisitorDeviceChartWidget`**: Memperbaiki modifier `$heading` dan `$maxHeight` menjadi non-static sesuai signature `ChartWidget` Filament v4.
- **Tampilan Widget Perangkat Full Width**: Mengonfigurasi `columnSpan = 'full'` dan `maxHeight = '300px'` pada `VisitorDeviceChartWidget` agar memenuhi lebar halaman secara proporsional.
- **Pembersihan Filter Tabel**: Menghapus filter periode waktu pada `TopPagesTableWidget` dan `TopLocationsTableWidget` agar tampilan tabel ringkas dan bersih.

## [1.26.5] - 2026-07-27

### Fixed
- **Penguncian Notifikasi Error Telegram di Lokal**: Membatasi pengiriman notifikasi `SYSTEM ERROR` di `bootstrap/app.php` agar **hanya aktif di lingkungan produksi** (`APP_ENV=production` dan `APP_DEBUG=false`), sehingga exception error saat koding/testing di lingkungan lokal (`APP_ENV=local`) tidak lagi terkirim ke Telegram.

## [1.26.4] - 2026-07-27

### Added
- **Widget Distribusi Perangkat Pengunjung**: Menambahkan `VisitorDeviceChartWidget` (Donut Chart) untuk mem visualisasikan persentase pengunjung berdasarkan jenis perangkat (**Mobile/HP**, **Desktop/Komputer**, dan **Tablet**).
- **Deteksi & Penyaringan Bot Crawler**: Memperbarui middleware `TrackVisitor` dengan fitur deteksi bot/crawler mesin pencari (seperti Googlebot, Bingbot, Yandex, dll.) agar log pengunjung tidak tercampur dengan traffic mesin pencari.
- **Normalisasi Nama Provinsi**: Menambahkan peta penormalan nama provinsi bahasa Inggris ke Bahasa Indonesia pada `TrackVisitor` (contoh: *South Sulawesi* -> *Sulawesi Selatan*).
- **Filter Periode Waktu pada Tabel Statistik**: Menambahkan `SelectFilter` rentang waktu (7 Hari Terakhir, 30 Hari Terakhir, Semua Waktu) pada widget `TopPagesTableWidget` dan `TopLocationsTableWidget`.

## [1.26.3] - 2026-07-27

### Changed
- **Penyempurnaan Widget Halaman Terpopuler**: Menambahkan opsi `wrap()` pada kolom URL Halaman di `TopPagesTableWidget` agar teks URL yang panjang melipat ke bawah secara otomatis dan tidak memicu *scroll* horizontal pada tabel.

## [1.26.2] - 2026-07-27

### Added
- **Pencatatan Geolocation Pengunjung**: Mengintegrasikan package `stevebauman/location` untuk mendeteksi Kota (*City*), Provinsi (*Region*), dan Negara (*Country*) asal pengunjung secara otomatis.
- **Widget Sebaran Lokasi Pengunjung**: Menambahkan widget `TopLocationsTableWidget` pada halaman Statistik Pengunjung admin Filament untuk menampilkan 10 lokasi asal pengunjung terbanyak.

### Changed
- **Optimasi Indeks Tabel `visitor_logs`**: Menambahkan indeks pada kolom `url`, `city`, `region`, serta indeks komposit `['visit_date', 'url']` untuk mempercepat agregasi query laporan.
- **Pembersihan Log Otomatis (Auto Pruning)**: Mengimplementasikan trait `Prunable` pada model `VisitorLog` untuk membersihkan log statistik di atas 365 hari secara otomatis via jadwal `Schedule::command('model:prune')->daily()->at('03:00')`.
- **Penghematan Storage**: Menonaktifkan kolom `updated_at` pada `VisitorLog` (`const UPDATED_AT = null;`) karena data log bersifat *insert-only*.

## [1.26.1] - 2026-07-27

### Changed
- **Refactor Notifikasi Telegram**: Merestrukturisasi seluruh notifikasi Telegram dengan format standar tiga bagian: *Header* (emoji + judul), *Konten* (detail informatif), dan *Footer* (nama desa + timestamp italic).
- **Helper Terpusat `TelegramHelper`**: Membuat kelas `App\Helpers\TelegramHelper` dengan method `getAppName()` dan `footer()` untuk menghilangkan duplikasi logika pengambilan nama desa di setiap kelas notifikasi.
- **Peningkatan Konten Notifikasi Login**: Menambahkan informasi role pengguna dan potongan User-Agent (browser/device) pada notifikasi login berhasil maupun gagal.
- **Peningkatan Konten Notifikasi Akun**: Menampilkan daftar role pada notifikasi pembuatan dan penghapusan akun admin.
- **Peningkatan Notifikasi Pengaturan**: Menampilkan nilai lama dan nilai baru (dipotong maks. 80 karakter) saat pengaturan diubah.
- **Peningkatan Notifikasi Backup**: Menampilkan nama disk, nama file, dan ukuran file backup pada notifikasi `HasTelegramNotification`.
- **Peningkatan Notifikasi System Error**: Menampilkan nama kelas exception, file & baris, pesan error, serta HTTP method dan URL lengkap.
- **Perbaikan `env()` → `config()`**: Mengganti penggunaan `env()` langsung di `SystemMonitorNotification` dengan `config()` agar kompatibel saat konfigurasi di-cache di production.
- **Perbaikan Spasi Footer**: Menambahkan `rtrim()` pada konten sebelum penambahan footer untuk mencegah baris kosong ganda.

## [1.26.0] - 2026-07-26

### Added
- **Modul Backup / Cadangan**: Mengintegrasikan `spatie/laravel-backup` dan `filament-spatie-laravel-backup` untuk memungkinkan pengunduhan dan pencadangan database beserta berkas CMS.
- **Penjadwalan Backup Otomatis**: Mengonfigurasi `routes/console.php` agar melakukan tugas pencadangan sistem pada pukul 02:00 dini hari dan pembersihan cadangan pada pukul 01:00 dini hari setiap hari secara otomatis via *cron job* server (`artisan schedule:run`).

### Changed
- **Pembersihan Logika Penamaan Modul/Menu**: Menyelaraskan seluruh 24 modul (*Resources*) pada panel Admin agar menggunakan strategi penamaan jamak yang sama persis dengan nama tunggal secara dinamis (`return static::getModelLabel();`). Strategi ini menjaga keutuhan nama menu tanpa tambahan awalan "Daftar" (misal: "Fasilitas Umum" akan tetap konsisten menjadi "Fasilitas Umum").
- **Pemolesan UX Widget Dasbor**: Menerapkan batas maksimal 10 baris (`limit(10)`) pada widget dasbor "10 Halaman Teratas".
- **Standardisasi URL Statistik Pengunjung**: Memperbarui *middleware* `TrackVisitor` agar hanya merekam jalur (path) URL tanpa menyertakan *domain* ke tabel `visitor_logs` untuk mencegah pelaporan statistik ganda.

### Security
- **Penyederhanaan dan Pengamanan Peran (Role)**: Menghapus secara permanen peran usang (`agen_statistik`) dari basis data demi mengurangi potensi lubang kerentanan, menyisakan hanya peran esensial (`super_admin` dan `admin_desa`).
- **Penguncian Akses Menu Inti**: Membatasi hak akses `admin_desa` secara presisi menggunakan migrasi. Peran ini kini tidak dapat lagi melihat atau memodifikasi menu-menu sistem inti (Pengguna, Peran, Audit Log, dan Cadangan), yang kini diisolasi eksklusif hanya untuk `super_admin`.

## [1.25.2] - 2026-07-26

### Added
- **Sistem Audit Log**: Menambahkan model `AuditLog`, trait `Auditable`, migrasi `create_audit_logs_table`, dan resource Filament `AuditLogResource` untuk mencatat setiap perubahan data secara otomatis.
- **Kolom Dinamis Dataset**: Menambahkan kolom `dynamic_columns` pada tabel `datasets` melalui migrasi `add_dynamic_columns_to_datasets_table` untuk mendukung konfigurasi kolom yang fleksibel.
- **Registrasi Menu AuditLog**: Mendaftarkan `AuditLogResource` ke dalam panel admin Filament (`AdminPanelProvider`).

### Changed
- **Peningkatan DatasetController**: Refactor besar pada `DatasetController` untuk mendukung tampilan dataset yang lebih dinamis dan fleksibel.
- **Peningkatan DatasetForm**: Memperbarui skema form `DatasetForm.php` dengan field tambahan dan validasi yang lebih lengkap.
- **Peningkatan Model Citizen & Family**: Menambahkan metode, relasi, dan accessor baru pada `Citizen.php` dan `Family.php` untuk mendukung fungsionalitas terbaru.
- **Peningkatan Model Dataset**: Menambahkan cast, scope, dan accessor baru pada `Dataset.php`.
- **PDF Penduduk & Keluarga**: Menyempurnakan template PDF `penduduk.blade.php` dan `keluarga.blade.php` dengan informasi yang lebih lengkap.
- **Tampilan Dataset Publik**: Memperbarui `datasets/index.blade.php` untuk tampilan yang lebih informatif.
- **AppServiceProvider**: Menambahkan konfigurasi dan binding baru pada `AppServiceProvider`.
- **Versi Sistem**: Menaikkan versi dari `1.25.1` ke `1.25.2`.

### Data Migration (Autofill & Standardisasi)
- **Autofill Gender dari NIK**: Mengisi kolom `gender` yang kosong berdasarkan digit ke-7 NIK warga.
- **Autofill Data Pendidikan**: Mengisi `education_level` dan `school_participation` yang kosong dengan nilai default.
- **Standardisasi School Participation**: Menyeragamkan variasi penulisan status partisipasi sekolah.
- **Autofill Status BPJS**: Mengisi `bpjs_status` yang kosong dengan nilai `'Tidak Terdaftar'`.
- **Standardisasi Status Kewarganegaraan**: Menyeragamkan variasi penulisan `citizenship_status`.
- **Standardisasi Tipe Bangunan**: Menyeragamkan variasi penulisan `building_type` pada keluarga.
- **Standardisasi Sanitasi & Air**: Menyeragamkan variasi penulisan sumber air dan sanitasi.
- **Autofill Tipe Closet**: Mengisi `closet_type` yang kosong dengan nilai `'Tidak Ada'`.
- **Final Cleanup**: Migrasi pembersihan akhir massal pada tabel `citizens` dan `families` untuk memastikan konsistensi data.
- **Hapus Kategori Status Pekerjaan Duplikat**: Menghapus kategori statistik `status-pekerjaan` yang redundan.

### Fixed
- **CitizensTable**: Menambahkan kolom tambahan pada tabel daftar penduduk di admin.
- **FamiliesTable**: Menambahkan kolom tambahan pada tabel daftar keluarga di admin.
- **VisitorStatistics**: Memperbaiki tipe properti `$view` pada halaman Statistik Pengunjung.
- **VisitorChartWidget & VisitorStatsOverviewWidget**: Penyesuaian minor pada widget statistik pengunjung.
- **TopPagesTableWidget**: Penyesuaian pada widget halaman terpopuler.
- **PopupInfographicResource & PublicFacilityResource**: Perbaikan minor pada resource Filament.
- **UserResource**: Perbaikan minor pada resource User.
- **Model Announcement & Post**: Penyesuaian minor pada model.
- **Migrasi Job Status (no-op)**: Mengamankan 4 migrasi job status yang duplikat/redundan (`165645`, `165746`, `165850`, `170627`) dengan mengosongkan logikanya agar tidak konflik dengan data yang sudah ada.

## [1.8.5] - 2026-07-26

### Added
- **Otomatisasi Deployment Multi-Server**: Membuat script bash (`deploy.sh`) untuk mengeksekusi proses _deployment_ secara paralel ke 5 server Hostinger (`tompobulu.desa.id`, `lamattiriattang.desa.id`, `lappacinrana.desa.id`, `duampanuae.desa.id`, `massaile.desa.id`).
- **Keamanan Kredensial**: Mendaftarkan `deploy.sh` ke dalam `.gitignore` untuk mencegah kebocoran alamat IP dan username hosting.
- **Dokumentasi Deployment**: Menambahkan panduan mengeksekusi `deploy.sh` di dalam `README.md`.
- **Uji Coba Otomatisasi**: Menambahkan komentar pada file rute (`routes/web.php`) untuk melakukan uji coba _script_ deployment multi-server.



## [1.8.4] - 2026-07-25

### Fixed
- **Proteksi OOM Impor Excel**: Menambahkan pengaturan `memory_limit` (256M) pada rutin impor Excel Penduduk dan Keluarga (`ListCitizens.php` & `ListFamilies.php`) untuk mencegah aplikasi kehabisan memori (_Out of Memory crash_) saat memproses dokumen Excel dengan ribuan baris data.
- **Galat Tipe Data (Crash) Kolom Kosong Impor Excel**: Memperbaiki fungsi pembaca numerik (`cleanNumeric`) yang sebelumnya mengalami galat fatal (`TypeError`) saat memproses kolom Excel yang dibiarkan kosong, kini aman memetakan data nihil menjadi nilai numerik standar (`0`).
- **Akurasi Pemetaan Status Pekerjaan**: Menyempurnakan pencarian pola (_regex/keyword_) pada fungsi impor Pekerjaan dan Status Pekerjaan di `ListCitizens.php`. Memperbaiki anomali di mana kata "desa" pada alamat keliru ditangkap sebagai ASN, kata "art" tak sengaja merangkum kata "partai", dan penyebutan "ibu" keliru mengartikan "Ibu Rumah Tangga" sebagai relasi "Orang Tua".
- **Skema Model Indikator Statistik**: Memperbaiki model `StatisticIndicator.php` dengan mendaftarkan bidang `order` dan `is_active` ke dalam perlindungan `$fillable`, sehingga pengurutan dan aktivasi kategori berhasil disimpan ke dalam pangkalan data.
- **Integritas Berkas Migrasi**: Menambahkan bidang `order` dan `is_active` secara langsung pada skema awal tabel `statistic_indicators` (`2026_07_01_151100_create_statistics_tables.php`) dan menambahkan fungsi pemeriksa ketersediaan kolom (`hasColumn`) ke dalam tahapan _rollback_ (metode `down()`), sehingga eksekusi `php artisan migrate:fresh --seed` berjalan 100% lancar tanpa galat *Column not found: 1054 Unknown column 'order'*.

## [1.8.3] - 2026-07-24
### Documentation
- **Penyelarasan Dokumentasi Lintas Modul**: Memperbarui dokumen spesifikasi, implementasi, basis data, panduan pengguna, dan pengujian (`1_INTRODUCTION.md`, `2_REQUIREMENTS_ANALYSIS.md`, `3_SYSTEM_DESIGN.md`, `4_IMPLEMENTATION.md`, `5_DATABASE.md`, `8_USER_GUIDE.md`, `9_TESTING.md`, dan `TECHNICAL_REPORT.md`) agar secara komprehensif memuat rincian fitur-fitur penting yang telah terbangun: Manajemen Konten/CMS, Spasial & Pemetaan GIS, Repositori Keterbukaan Publik, dan Layanan Mandiri.

### SEO & Web Vitals
- **Structured Data (JSON-LD)**: Menyuntikkan schema `TouristAttraction` dan `Place` ke halaman Potensi Desa agar dapat dibaca optimal oleh mesin telusur.
- **Core Web Vitals - CLS & FOUT**: Mencegah *Cumulative Layout Shift* dengan membakukan atribut `width` dan `height` pada elemen gambar (seperti logo navigasi), serta menambahkan fitur `<link rel="preload">` pada *font* Inter & Poppins di `app.blade.php` agar mencegah *Flash of Unstyled Text*.
## [1.8.2] - 2026-07-24

### Added
- **Multi-Pembanding Dinamis Grafik & Tabel (Sumbu Ke-2)**: Menambahkan field `secondary_columns` pada model `StatisticCategory` dan form Filament Admin (`StatisticCategoryForm.php`) untuk memilih lebih dari 1 kolom pembanding per kategori statistik secara fleksibel (misal: *Jenis Kelamin*, *Pendidikan*, *Status Perkawinan*, *Dusun*, dll.).
- **Perhitungan Matriks Breakdown Dinamis**: Menyempurnakan `StatisticService` dengan kalkulasi cross-tabulation dinamis per indikator untuk semua kolom pembanding yang dikonfigurasi.
- **Horizontal Stacked Bar Chart untuk Data 2 Arah**: Mengimplementasikan grafik batang tumpuk horizontal (*Horizontal Stacked Bar*) saat opsi pembanding diaktifkan di halaman `/statistik`, dengan label indikator berdiri tegak, rapi, dan mudah dibaca tanpa saling bertumpukan atau miring.
- **Warna Aksen Tabel Berpasangan**: Merender header kolom, sel data, dan footer tabel dengan warna yang diselaraskan secara presisi terhadap palet warna pada grafik.

### Changed
- **Penyederhanaan Default Pembanding**: Menetapkan opsi *"Tanpa Pembanding"* sebagai default universal untuk data penduduk dan keluarga, sehingga statistik diawali dengan tampilan 1 arah dan dapat ditingkatkan ke 2 arah secara opsional dari dropdown.
- **Penyembunyian Otomatis Pie Chart**: Menyembunyikan tombol pilihan Pie/Doughnut Chart secara otomatis saat mode pembanding 2 arah diaktifkan.
- **Penguncian Cell Indikator Tabel (Sticky Column)**: Memperbaiki sel kolom `Indikator` pada `<thead>`, `<tbody>`, dan `<tfoot>` dengan background padat (solid 100%), *z-index* tinggi, serta bayangan pemisah (*right shadow*) agar data tidak bocor atau saling bertumpukan (*overflow*) saat tabel di-scroll secara horizontal.
- **Pembersihan Berkas Migrasi**: Mengkonsolidasikan migrasi penambahan kolom dan inisialisasi default `secondary_columns` ke dalam satu berkas bersih `2026_07_24_165000_add_secondary_columns_to_statistic_categories_table.php`.

## [1.8.1] - 2026-07-24

### Changed
- **Reorganisasi Tab Form Admin Penduduk (`CitizenForm.php`)**: Mengubah pengelompokan tab dari 4 menjadi 5 tab yang lebih logis sesuai konteks field — `Identitas Warga`, `Pendidikan & Pekerjaan` *(baru)*, `Pendapatan & Keuangan` *(baru)*, `Kesehatan & Disabilitas`, dan `Kependudukan`. Field `school_participation` & `education_level` dipindah dari "Identitas" ke tab baru "Pendidikan & Pekerjaan"; `bpjs_status` & `pip_status` dipindah ke "Kesehatan & Disabilitas"; `has_digital_wallet` dipindah ke "Pendapatan & Keuangan".
- **Reorganisasi Tab Form Admin Keluarga (`FamilyForm.php`)**: Memindahkan field `assistance_type` (Bantuan Sosial) dari tab "Identitas Keluarga" ke tab baru `Aset & Bantuan`; mengganti nama tab "Sanitasi & Listrik" menjadi `Sanitasi & Utilitas` yang lebih representatif.
- **Pengelompokan Sub-Section di Dalam Tab (CitizenForm & FamilyForm)**: Menambahkan komponen `Section` di dalam setiap tab untuk mengelompokkan field yang berkaitan secara lebih granular — masing-masing section dilengkapi judul dan deskripsi singkat. Total section: 10 section di `CitizenForm` dan 15 section di `FamilyForm`.
- **Penyederhanaan Tabel Penduduk (`CitizensTable.php`)**: Mengurangi kolom tampil default dari 12 menjadi 5 kolom utama (NIK, Nama Lengkap, Dusun, Jenis Kelamin, Status). Kolom lain (No. KK, Tgl. Lahir, Pekerjaan, Hub. Keluarga, Status Kawin, Pendidikan, RT, RW) disembunyikan sebagai kolom *toggleable*.
- **Penyederhanaan Tabel Keluarga (`FamiliesTable.php`)**: Mengurangi kolom tampil default menjadi 5 kolom utama (No. KK, Kepala Keluarga, Dusun, RT/RW gabungan, Anggota). Kolom NIK KK, Foto Rumah, Foto KK, dan Dibuat disembunyikan sebagai kolom *toggleable*.

## [1.8.0] - 2026-07-24

### Added
- **Multi-Program Bantuan Sosial via Checkbox**: Mengubah field input bantuan sosial pada Form Admin Keluarga (`FamilyForm.php`) menjadi *CheckboxList* multi-pilihan dengan 6 program bantuan sosial baku (`PKH`, `BPNT / Sembako`, `BLT Desa`, `Subsidi Listrik`, `Bedah Rumah`, `Bantuan Lainnya`).
- **Hidrasi Centang Otomatis Form Edit Keluarga**: Mengimplementasikan `mutateFormDataBeforeFill` pada `EditFamily.php` agar seluruh pilihan bantuan sosial yang tersimpan dari Excel otomatis tercentang secara presisi saat membuka form edit keluarga di Filament Admin.
- **Normalisasi Variasi Status Pekerjaan**: Menambahkan migrasi `2026_07_24_150659_clean_and_normalize_all_job_status_variations.php` untuk menyatukan 30+ ejaan mentah `job_status` dari impor Excel menjadi 6 Kategori Baku *Title Case*.
- **Normalisasi Data & Indikator Statistik Bantuan Sosial**: Menambahkan migrasi `2026_07_24_151240_sync_social_assistance_indicators_and_clean_data.php` untuk merapikan teks `assistance_type` di tabel `families` dan membuatkan kategori statistik "Jenis Bantuan Sosial" dengan 7 indikator terukur di `/statistik`.

## [1.7.9] - 2026-07-24

### Added
- **Pengisian Karakteristik Rumah via Dropdown (Select)**: Mengubah seluruh field input tekstual pada Tab Karakteristik Rumah di Form Admin Keluarga (`FamilyForm.php`) menjadi *Select Dropdown* (`building_type`, `ownership_status`, `ownership_proof`, `floor_material`, `wall_material`, `roof_material`) dengan pilihan baku *Title Case* yang rapi.
- **Standarisasi Nilai Karakteristik Rumah di Database**: Menambahkan migrasi `2026_07_24_142511_standardize_house_characteristics_in_families_and_indicators.php` untuk merapikan penulisan data bahan bangunan dan status kepemilikan menjadi *Title Case* baku (seperti `Semen / Bata Merah`, `Kayu / Papan / Gipsum / GRC / Calciboard`, `Milik Sendiri`, `Sewa / Kontrak`).
- **Kop Header Resmi pada Ekspor Tabel**: Berkas hasil ekspor tabel (CSV, Excel, PDF) di halaman statistik kini dilengkapi Kop Header berisi Nama Desa (`PEMERINTAH DESA ...`), Nama Kategori Statistik, serta Tanggal Ekspor.
- **Penyelarasan Format Nama File Ekspor**: Standarisasi nama file yang diunduh dari statistik dengan pola `desa_[nama_desa]_statistik_[slug_kategori]_[tahun].[ext]`.
- **Baris Total Footer Tabel Statistik**: Menambahkan baris akumulasi Total di `<tfoot>` tabel statistik web dan berkas ekspor. Persentase Laki-laki dan Perempuan pada footer tabel individu secara otomatis dihitung terhadap populasi keseluruhan.

### Changed
- **Penyatuan Tampilan Tabel Keluarga**: Menyesuaikan tampilan tabel keluarga pada halaman statistik agar mengikuti format tabel individu (menggabungkan persentase ke dalam kolom Total).

## [1.7.8] - 2026-07-24

### Added
- **Kolom Tipe Domisili Penduduk**: Menambahkan kolom `domicile_address_type` pada tabel `citizens` untuk menyimpan status kesesuaian alamat (Sesuai KK dan KTP, Hanya sesuai KK, Hanya sesuai KTP) dari Kolom 304 via migrasi `2026_07_24_112906_add_domicile_and_rental_columns.php`.
- **Kolom Biaya Sewa Bangunan**: Menambahkan 3 kolom baru pada tabel `families` untuk menyimpan data biaya sewa: `rental_estimate` (perkiraan sewa, Kolom 203.a), `rental_free_estimate` (perkiraan sewa bebas/dinas, Kolom 203.b), dan `rental_contract_value` (nilai kontrak, Kolom 203.c) via migrasi `2026_07_24_112907_add_rental_columns_to_families.php`.
- **3 Kolom Meteran Listrik Terpisah**: Memisah pengisian dan penyimpanan daya listrik keluarga menjadi 3 kolom meteran terpisah: `electricity_power_meter_1`, `electricity_power_meter_2`, dan `electricity_power_meter_3` di tabel `families` dan form Filament via migrasi `2026_07_24_114737_split_electricity_power_into_three_meter_columns_in_families.php`.
- **Statistik Kepemilikan Dompet Digital / Rekening**: Menambahkan kategori dan indikator statistik baru untuk kepemilikan rekening/dompet digital aktif warga (`has_digital_wallet`) di halaman statistik publik via migrasi `2026_07_24_115625_sync_has_digital_wallet_statistic_indicators.php`.

### Changed
- **Standarisasi Format Title Case**: Merapikan dan menyelaraskan penulisan nilai `education_level`, `job`, dan `job_status` pada tabel `citizens` dan `statistic_indicators` menjadi *Title Case* dengan spasi rapi (`SD / Sederajat`, `SMP / Sederajat`, `SMA / Sederajat`, `Buruh / Karyawan / Pegawai Swasta`, dll) via migrasi `2026_07_24_120431_standardize_education_job_and_status_in_citizens_and_indicators.php`.
- **Penggunaan Status Pekerjaan pada Grafik Beranda**: Mengubah grafik demografi pekerjaan di halaman utama (Beranda) agar menggunakan variabel **Status Pekerjaan** (`job_status`) untuk visualisasi yang lebih padat dan informatif.
- **Penyederhanaan Tabel Admin**: Menyembunyikan kolom non-Excel (`place_of_birth`, `religion`, `blood_type`) pada tabel Penduduk, serta menghapus kolom `assistance_type`, `cow_count`, `goat_count`, dan `buffalo_count` dari tabel keluarga secara default.
- **Visualisasi Grafik Batang Statistik**: Menyembunyikan label kategori sumbu X pada grafik batang 1 arah untuk tampilan yang lebih bersih, dan menampilkannya kembali secara otomatis pada grafik 2 arah (*multi-series/split gender*).

### Fixed
- **Bug PIP Tidak Pernah Tersimpan**: Memperbaiki *needle* pencarian kolom PIP pada impor Excel Penduduk (`ListCitizens.php`) dengan menambahkan `'pip'` (pendek) ke dalam array needle agar cocok dengan header `"PIP"` di Excel.
- **Bug Alamat Penduduk Tidak Pernah Diisi dari Data Keluarga**: Memperbaiki pemetaan kolom **304 (Alamat Domisili)** pada impor Excel Penduduk. Kolom enum status disalurkan ke `domicile_address_type`, sementara `address` warga selalu diambil dari data keluarga (`family->address`).
- **Bug Deteksi Kolom 208 (Kondisi Lantai/Dinding/Atap) Ambigu**: Memperbaiki *needle* pencarian kolom 208 pada impor Excel Keluarga (`ListFamilies.php`) menggunakan needle presisi `['[lantai]']`, `['[dinding]']`, dan `['[atap]']`.
- **Pembersihan Duplikasi Data Meteran Listrik**: Menambahkan migrasi pembersihan data `2026_07_24_115115_fix_duplicate_electricity_meter_values_in_families.php` untuk mereset meteran 2 dan 3 yang terisi otomatis dari data gabungan lama.

## [1.7.7] - 2026-07-23

### Added
- **Kolom Data Ternak pada Pendata Kependudukan (Family)**: Menambahkan kolom `cow_count` (sapi), `goat_count` (kambing), dan `buffalo_count` (kerbau) pada skema tabel `families`, form input Filament admin (`FamilyForm`), serta tabel keluarga.
- **Kategori Statistik Penduduk (Per Dusun)**: Menambahkan statistik kependudukan per dusun secara dinamis di halaman statistik publik (`/statistik`).

### Changed
- **Peningkatan Kapasitas Nilai Aset Keluarga**: Mengubah tipe data nilai aset motor (`motorcycle_value`), mobil (`car_value`), tanah lain (`other_land_value`), dan bangunan lain (`other_building_value`) pada tabel `families` dari `integer` menjadi `bigInteger` untuk mendukung nilai hingga miliaran rupiah.
- **Tipe Kolom Dompet Digital**: Mengubah kolom `has_digital_wallet` pada tabel `citizens` menjadi `string` (nullable) untuk fleksibilitas opsi penyimpanannya.
- **Format Nama Penduduk (Capitalization)**: Memastikan pengisian dan tampilan nama penduduk diformat otomatis menjadi huruf kapital (`UPPERCASE`).
- **AJAX Real-Time Filtering (Statistik)**: Mengintegrasikan Alpine.js dan Fetch API untuk pembaruan grafik dan tabel rincian kependudukan publik secara real-time tanpa memuat ulang halaman (*no-reload*). Default penyajian data dikunci pada tahun berjalan (`{{ date('Y') }}`).
- **Penyederhanaan Impor Keluarga (Tanpa Baris KK Sekunder)**: Menghapus logika pembuat *shell record* otomatis untuk KK sekunder/tambahan se-rumah (`106.b`) saat impor Excel Keluarga agar jumlah baris impor 100% konsisten dengan jumlah KK utama di Excel.
- **Pemetaan Otomatis Jumlah Anggota Keluarga dari Data Penduduk**: Menambahkan sinkronisasi otomatis kolom `family_member_count` berdasarkan jumlah riil anggota penduduk yang terhubung (`citizens()->count()`) saat impor data Penduduk, serta mempercantik tampilan *badge* jumlah anggota keluarga pada tabel admin Filament (`FamiliesTable`).
- **Pemetaan Tingkat Pendidikan (Kolom 311)**: Menyempurnakan pemetaan tingkat pendidikan dari **Kolom 311** (`311. Ijazah/STTB tertinggi yang dimiliki`) pada impor Excel Penduduk untuk mendukung seluruh kategori riil (`SD/sederajat`, `SMP/sederajat`, `SMA/sederajat`, `D1/D2/D3`, `D4/S1/Profesi`, `S2/S3`, dan `Tidak punya ijazah SD`), merapikan penulisan nama indikator ke format *Title Case* yang rapi (`Tidak Punya Ijazah SD`, `SD / Sederajat`, `SMP / Sederajat`, `SMA / Sederajat`, `D1 / D2 / D3`, `D4 / S1 / Profesi`, `S2 / S3`), serta menambahkan migrasi perbaikan `2026_07_23_171419_fix_education_indicator_display_names.php`.
- **Pemetaan Profesi Pekerjaan (Kolom 313)**: Menyempurnakan parser `parseJob()` pada pengunggah Excel Penduduk untuk memetakan **Kolom 313** (`313. Profesi Pekerjaan Utama`) ke dalam 12 kategori bidang profesi riil (`Belum / Tidak Bekerja`, `Ibu Rumah Tangga`, `Petani / Pekebun`, `Pelajar / Mahasiswa`, `Wiraswasta / Pengusaha`, `Karyawan Swasta`, `Tenaga Pendidikan`, `Tenaga Kesehatan`, `PNS / Aparatur`, `Buruh / Pekerja Harian`, `Pekerja Jasa & Transportasi`, `Pensiunan`, dan `Lainnya`), serta menyinkronkan indikator grafik publik via migrasi `2026_07_23_170028_sync_pekerjaan_statistic_indicators.php`.
- **Pemetaan Status Pekerjaan (Kolom 314)**: Menyesuaikan parser `parseJobStatus()` pada pengunggah Excel Penduduk untuk memetakan **Kolom 314** menggunakan teks asli kuesioner Excel dengan penyesuaian khusus (`Berusaha sendiri`, `Buruh/karyawan/pegawai swasta`, `Pekerja bebas`, `Pekerja keluarga/tidak dibayar`, `ASN/TNI/Polri/BUMN/BUMD/pejabat negara` [tanpa kades], `Berusaha dibantu buruh`, dan `Lainnya` [ganti dari Tidak tahu]), merapikan penulisan label grafik publik ke format *Title Case* via migrasi `2026_07_23_165850_format_job_status_indicator_names_title_case.php`, serta meregistrasikan `job_status` ke dalam `ALLOWED_COLUMNS` dan generator indikator otomatis di model `StatisticCategory`.
- **Penyederhanaan Tampilan Grafik Batang**: Menyembunyikan elemen legenda (*legend*) pada grafik batang (*bar chart*) agar tampilan area grafik lebih lapang, bersih, dan fokus pada data indikator.

### Fixed
- **Penanganan Galat Sintaksis ApexCharts & DOM**: Memperbaiki masalah `Node cannot be found in the current page` dan kebocoran warna indikator (`undefined color`) pada grafik ApexCharts saat penyaringan dusun dilakukan secara dinamis.
- **Resolusi Jalur Berkas Unggahan Excel (Import)**: Memperbaiki galat `File tidak ditemukan` saat melakukan impor Excel Keluarga dan Penduduk di server produksi dengan menggunakan penentuan jalur dinamis `Storage::disk()->path()` serta pemeriksaan jalur cadangan (*fallback paths*).
- **Pembersihan Baris Duplikat File Excel (Raw Data)**: Menghapus baris-baris duplikat KK dan NIK pada berkas Excel mentah di folder `raw/keluarga` dan `raw/individu`.
- **Kapasitas Kolom RT & RW Penduduk**: Menambahkan migrasi database `2026_07_23_160306_change_rt_rw_length_in_citizens_table.php` untuk memperbesar kapasitas kolom `rt` dan `rw` pada tabel `citizens` dari `VARCHAR(3)` menjadi `VARCHAR(10)` agar selaras dengan tabel keluarga dan mencegah galat `Data too long for column 'rw'` saat impor Excel.

## [1.7.6] - 2026-07-19

### Added
- **Fitur Potensi Desa**: Menambahkan modul Potensi Desa yang sederhana namun dinamis untuk menyimpan sektor pariwisata, pertanian, peternakan, industri kreatif, dan seni budaya. Dilengkapi dengan view interaktif Alpine.js modal detail di frontend (`/potensi`), menu navigasi desktop/mobile, dan Filament resource admin panel CRUD yang terintegrasi di grup Profil (diurutkan tepat di bawah Lembaga Desa).
- **Relokasi Fasilitas Umum**: Memindahkan panel resource Fasilitas Umum di Filament admin dari grup Profil ke grup Master untuk pengelompokan basis data dasar yang lebih terstruktur.
- **Fitur Baru SOTK (Pratinjau PDF di Tab Baru)**: Mengubah pencetakan bagan SOTK organisasi desa menggunakan Blob URL di tab baru browser secara sinkron untuk memotong Popup Blocker browser.
- **Pencegahan Popup Blocker**: Menggunakan tab kosong instan saat klik user lalu mengisi alamat tab asinkron setelah PDF selesai dirender.
- **Idempotensi & Konsolidasi Berkas Migrasi Baru**: Menggabungkan seluruh berkas migrasi baru yang bertambah di sesi ini menjadi **1 berkas migrasi tunggal terstruktur** (`2026_07_16_170823_upgrade_village_features_and_modules.php`) yang dilengkapi proteksi eksistensi (`Schema::hasTable` & `Schema::hasColumn`) agar aman dijalankan baik untuk upgrade 3 website lama maupun instalasi segar 1 website baru.
- **Peta Spasial Menu Utama**: Memindahkan tautan menu "Peta Spasial" dari sub menu dropdown Profil menjadi menu utama (*top-level link*) tersendiri di ujung kanan navbar.
- **Empty States Tingkat Kategori (Tab)**: Menambahkan penanganan empty states dinamis berbasis Alpine.js pada halaman Potensi Desa dan Galeri Foto/Video jika kategori/filter yang dipilih oleh pengunjung tidak memiliki data sama sekali.

### Changed
- **Penyederhanaan Empty States**: Menyelaraskan seluruh visualisasi data kosong (*empty states*) di semua halaman publik (Beranda, Berita, Pengumuman, Galeri, Dokumen, Publikasi, Layanan Mandiri, Open Data, Potensi Desa, Aparatur, Lembaga, APBDes, Statistik Kependudukan, Profil Desa, dan Peta Spasial) menggunakan format terpusat yang minimalis berupa **Ikon + Judul** (tanpa deskripsi panjang atau border/card shadow tebal) untuk konsistensi visual yang bersih.
- **Restrukturisasi Card Profil Desa**: Menggabungkan data wilayah (Dusun, RW, RT) pada bagian Karakteristik Wilayah di halaman Profil Desa menjadi satu card gabungan berlabel "Jumlah Dusun" dengan sub-keterangan RW dan RT untuk mengurangi kepadatan jumlah card dari 6 menjadi 4.
- **Navigasi Layanan**: Memindahkan posisi menu "Buku Tamu" ke bawah menu "Pengaduan" di dalam grup menu "Layanan" pada header navigasi desktop dropdown maupun menu mobile sidebar.
- **Petunjuk Folder Deployment**: Memperbarui petunjuk folder instalasi pada server Hostinger di berkas `README.md` agar menggunakan nama folder default repositori Git (`cms-desa`) secara konsisten, serta menyisipkan instruksi pembuatan key enkripsi (`php artisan key:generate`).

### Fixed
- **Nullsafe Bug Beranda**: Memperbaiki error crash di `home.blade.php` jika Kepala Desa kosong dengan menggunakan akses nullsafe `$villageHead?->name`.
- **Penyaringan Statistik Kustom**: Memperbaiki bug kueri di `StatisticService.php` dengan menambahkan operator kustom ke `ALLOWED_OPERATORS` agar kueri statistik mikro tidak bernilai 0.
- **Penyelarasan Judul & Subjudul Halaman Publik**: Menyelaraskan seluruh judul dan subjudul halaman publik (Profil, Potensi, APBDes, Statistik, Layanan, Kontak, Pengumuman, Peta Spasial) dengan gaya "simpel & to the point" untuk merefleksikan fitur riil (seperti peta batas dusun, fasum, dan demografi), serta memperbarui asersi unit testing `StatisticDashboardTest` agar sesuai dengan modifikasi judul baru.
- **Penyelarasan Konsistensi Desain Kartu Kosong (Empty States)**: Memastikan berkas potensi, berita, pengumuman, dokumen, publikasi, layanan, dataset, aparatur, lembaga, galeri foto, statistik, dan APBDes menggunakan format visual kartu premium yang 100% konsisten (border-slate-100, shadow-xl, font-heading tebal, max-w-sm paragraf keterangan).
- **Perbaikan Kebocoran Sintaks JS di Potensi**: Memperbaiki masalah kebocoran teks `tes<\/p>" })"` pada tombol Selengkapnya di halaman potensi publik akibat penanganan string deskripsi HTML di atribut `@click` Alpine.js yang kurang aman. Mengganti `{!! json_encode(...) !!}` dengan `{{ json_encode(...) }}` yang otomatis di-escape oleh Blade sebagai entitas HTML aman.
- **Inkonsistensi Elemen Empty States Peta & Profil**: Menyelaraskan penanda tag heading dari `<p>` atau `<h4>` menjadi `<h3>` pada *empty states* sidebar peta, sejarah, dan misi desa agar 100% konsisten secara struktural dengan sisa aplikasi.
- **Ketidakcocokan Skema Tabel dan Model (Fillable Mismatch)**: Menyelaraskan *mass assignment* (`$fillable`) pada model `User` (menghapus `email`), `Announcement` (menambah `photo`), `Institution` (menambah `motto`), dan `ServiceRequest` (menambah `admin_response`) agar sesuai dengan skema migrasi akhir database dan mencegah kegagalan penyimpanan data.

### Removed
- **Berkas Redundan**: Menghapus file view pengumuman lama, modal sotk inline lama, dan file screenshot `image.png` / `image copy*.png` dari root.
- **Variabel Lingkungan Usang**: Menghapus variabel `SEED_SAMPLE_DATA` dari `.env.example` karena telah usang dan berkas seedernya sudah lama dihapus, mencegah kebingungan pengembang di masa depan.

## [1.7.5] - 2026-07-13

### Fixed
- **QueryException pada Pembuatan Galeri Video**: Mengubah kolom `image` pada tabel `galleries` menjadi `nullable` melalui migrasi database. Hal ini memperbaiki masalah kegagalan penyimpanan data (*SQLSTATE[HY000]: General error: 1364 Field 'image' doesn't have a default value*) saat membuat galeri dengan tipe `video` di mana unggahan foto dikosongkan karena tidak diperlukan (pratinjau gambar akan otomatis diambil secara dinamis dari tautan YouTube).

### Added
- **Unit Test untuk Galeri Video Tanpa Gambar**: Menambahkan kasus uji `test_can_create_video_gallery_without_image` pada [CMSContentTest.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/tests/Feature/CMSContentTest.php) untuk memverifikasi dan memastikan fungsionalitas pembuatan galeri video berjalan dengan sukses tanpa menyertakan berkas gambar.
- **Tombol Perbesar & Lightbox Modal di Beranda**: Mengintegrasikan tombol perbesar (expand) beserta modal interaktif Lightbox (menggunakan Alpine.js) di bagian galeri halaman depan ([home.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/home.blade.php)), menyelaraskan fungsionalitasnya dengan halaman galeri utama.
- **Struktur Data JSON-LD Dinamis (SEO Lokal)**: Menyematkan skema terstruktur `GovernmentOffice` di halaman Kontak ([kontak.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/pages/kontak.blade.php)) dan daftar `GovernmentService` secara otomatis di halaman Layanan ([layanan.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/pages/layanan.blade.php)) untuk mendongkrak visibilitas pencarian lokal.
- **Optimasi SEO Dinamis Halaman Berita**: Mengubah metadata judul dan meta deskripsi di halaman indeks berita ([posts/index.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/posts/index.blade.php)) agar merespons secara dinamis terhadap penyaringan kategori atau kueri kata kunci pencarian.
- **Pengujian Halaman Kontak & Layanan**: Menambahkan kasus uji pada [FrontendAccessTest.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/tests/Feature/FrontendAccessTest.php) untuk memastikan rute kontak & layanan dapat diakses dengan baik serta memuat kode skema JSON-LD yang tepat.

### Changed
- **Migrasi ke Google Maps (Tampilan Area)**: Menggantikan peta Leaflet.js di halaman Kontak ([kontak.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/pages/kontak.blade.php)) menggunakan ubin peta *iframe embed* Google Maps dinamis yang melakukan kueri pencarian berdasarkan nama desa, kecamatan, dan kabupaten secara otomatis untuk memetakan poligon batas area desa secara utuh tanpa memerlukan API Key berbayar, serta membersihkan pustaka Leaflet agar halaman memuat lebih cepat.
- **Keterangan Koordinat Panel Admin**: Memperjelas penamaan label dan menambahkan *helper text* panduan pengisian Latitude dan Longitude pada halaman Pengaturan admin Filament ([ManageSettings.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Filament/Pages/ManageSettings.php)) untuk mempermudah pemahaman koordinat kantor desa.

## [1.7.4] - 2026-07-07

### Fixed
- **Kompresi & Resizing Gambar Client-Side via FileUpload**:
  - Mengonfigurasi seluruh input unggah gambar di Filament (Berita, Sampul Publikasi, Foto Aparatur, Logo Lembaga, Galeri Foto, dan Foto Survei Keluarga) agar secara otomatis melakukan pengubahan ukuran (*resizing*) dan kompresi di sisi browser pengguna sebelum file diunggah ke server.
  - Untuk gambar berita, resolusi diubah otomatis menjadi 1200x630 piksel (ukuran standar ideal Open Graph/Facebook). Hal ini mengompresi gambar kamera ponsel asli yang berukuran sangat besar (misal 10.9 MB) menjadi di bawah 300 KB, sehingga memenuhi batasan ketat WhatsApp (maksimal 300 KB) agar gambar pratinjau tautan dapat tampil sempurna saat dibagikan.
- **Sinkronisasi Kolom Gambar Berita (`featured_image`)**:
  - Mengubah penamaan kolom pada tabel `posts` dari `photo` menjadi `featured_image` agar konsisten dengan deklarasi Model `Post`, skema unggahan admin Filament, dan pemanggilan variabel di halaman pratinjau meta berita publik (`posts/show.blade.php`).
  - Menambahkan migrasi otomatis untuk mengganti nama kolom dari `photo` ke `featured_image` pada database produksi lama guna menjaga keutuhan data foto berita.
- **Pemberlakuan Protokol HTTPS Aman Secara Global (`forceScheme`)**:
  - Mengonfigurasi `AppServiceProvider` untuk memaksa skema URL `https` di lingkungan produksi. Ini memperbaiki kendala di mana perayap (*crawler*) media sosial (seperti WhatsApp dan Facebook) mengabaikan/menolak memuat gambar pratinjau berita karena mendeteksi URL gambar menggunakan protokol `http://` yang tidak aman akibat setelan reverse proxy/load balancer server hosting.
- **Empty State & Pembersihan Otomatis Halaman Statistik Publik**:
  - Menyempurnakan `StatisticController` dan `statistics/index.blade.php` agar secara dinamis menampilkan kotak panduan/pesan status kosong (*empty state*) yang anggun dan interaktif apabila database kependudukan kosong (jumlah warga/keluarga = 0), alih-alih me-render grafik ApexCharts kosong yang datar.
  - Menambahkan pembersihan otomatis terhadap data dummy historis bawaan seeder lama (`year < currentYear` di tabel `statistic_data`) ketika database kependudukan sudah mulai terisi dengan data riil, guna menjaga akurasi grafik dan mencegah percampuran data fiktif.
- **Idempotensi Berkas Migrasi Database (Safe Idempotent Migrations)**:
  - Memodifikasi seluruh 12 berkas migrasi modular agar secara otomatis memeriksa keberadaan tabel (`Schema::hasTable`) dan kolom (`Schema::hasColumn`) sebelum melakukan tindakan *create* atau *alter*. Hal ini menjamin perintah `php artisan migrate` berjalan 100% sukses tanpa crash *Table already exists* dan secara otomatis menambal kolom yang kurang (seperti `deleted_at`) pada database server yang sudah berisi data nyata.
- **Skema Kolom SoftDeletes**:
  - Menambahkan kolom `$table->softDeletes()` yang hilang pada tabel-tabel hasil konsolidasi modular (`budget_categories`, `budget_realizations`, `categories`, `datasets`, `metadata`, `publications`) untuk mencegah QueryException saat model Eloquent menggunakan trait `SoftDeletes`.
- **Restorasi Kolom Open Data & Realisasi Anggaran**:
  - Mengembalikan kolom penting yang terhapus pada tabel `datasets` (`slug`, `year`, `source`, `file_csv`, `file_xlsx`, `file_pdf`).
  - Mengembalikan kolom penting pada tabel `metadata` (`source`, `definition`, `update_frequency`, `responsible_person`).
  - Mengembalikan kolom penting pada tabel `publications` (`slug`, `type`, `year`, `cover`, `pdf_file`).
  - Mengembalikan kolom `title` dan tipe data `decimal` pada tabel `budget_realizations`.
- **Pembersihan Total Placeholder & Hardcoded Fallback**:
  - Menghapus string fallback hardcoded "Tompobulu" dan menggantikannya dengan string kosong di seluruh berkas blade, halaman login Filament, dan brand panel admin.
  - Menghapus fallback narasi sejarah, visi, dan misi dummy pada halaman Profil Desa dengan pesan empty state yang rapi ("Informasi belum diisi").
  - Menghapus fallback luas wilayah dummy (`12,4`) dan teks sambutan kepala desa fiktif di halaman Beranda.
- **Perbaikan Rangkaian Pengujian (Test Suite)**:
  - Memperbarui `RolePermissionTest` agar merujuk ke `DefaultDataSeeder` dan username admin terbaru (`kalamangna`).
  - Menyesuaikan `MinifyHtmlTest` untuk mengabaikan skrip/gaya otomatis Livewire.
  - Menghapus berkas `MasterDataWilayahTest` dan pengujian `Event` yang fiturnya sudah ditiadakan.
  - Menyesuaikan `UserFactory` agar sesuai dengan skema tabel `users` tanpa kolom `email`.

## [1.7.3] - 2026-07-06

### Added
- **Widget Statistik Pengunjung Dashboard Admin**:
  - Membuat widget grafik [VisitorChartWidget.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/app/Filament/Widgets/VisitorChartWidget.php) untuk melacak Page Views (Hijau Emerald) dan Unique Visitors (Biru Muda) harian secara real-time.
  - Menyediakan filter waktu drop-down dinamis (7 Hari, 15 Hari, dan 30 Hari Terakhir).
- **Logika Pembersihan Data & Standardisasi Indikator**:
  - Menambahkan standardisasi Title Case, auto-trim, dan pembersihan spasi ganda pada generator indikator statistik.
  - Mempertahankan singkatan resmi kependudukan/pendidikan tetap UPPERCASE (seperti `PNS`, `BPJS`, `SD`, `SMP`, `SMA`, `RT`, `RW`, `D1`-`D4`, `S1`-`S3`, `KIP`, `KIS`, `PIP`, `PKH`, `SKTM`).
  - Menerapkan deduplikasi pada nama indikator hasil normalisasi untuk menghindari duplikasi kategori data.
  - Menambahkan filter `whereNull('deleted_at')` agar data warga/keluarga yang sudah dihapus secara lunak tidak terbaca oleh generator indikator.

### Fixed
- **Bypass Tampilan Data Dummy di Server Production**:
  - Memperbaiki `StatisticController.php` agar secara dinamis mendeteksi database kependudukan kosong (`total = 0`).
  - Jika kosong, sistem otomatis meng-override nilai tahun berjalan dan seluruh data historis dummy (seeder) menjadi `0` di memori sehingga grafik publik tampil bersih tanpa data fiktif.

### Changed
- **Pembersihan dan Konsolidasi Modular Skema Migrasi Database**:
  - Mengelompokkan tabel-tabel database yang saling terkait ke dalam satu file migrasi modular untuk merampingkan folder `database/migrations` agar sangat bersih dan teratur.
  - **Village Features Module**: Menggabungkan pembuatan tabel `announcements`, `galleries`, `documents`, `services`, `institutions`, dan `officials` ke dalam satu berkas migrasi.
  - **News Module**: Menggabungkan pembuatan tabel `categories` dan `posts` ke dalam satu berkas migrasi.
  - **Open Data Module**: Menggabungkan pembuatan tabel `datasets`, `metadata`, dan `publications` ke dalam satu berkas migrasi.
  - **Budget Module**: Menggabungkan pembuatan tabel `budget_categories` dan `budget_realizations` ke dalam satu berkas migrasi.
  - **Demography Module**: Menggabungkan pembuatan tabel `dusuns` (termasuk kolom geojson), `families`, dan `citizens` (termasuk kolom kuesioner disabilitas, penyakit kronis, dan digital wallet) ke dalam satu berkas migrasi.
  - **Statistics Module**: Menggabungkan pembuatan tabel `statistic_categories`, `statistic_indicators`, dan `statistic_data` ke dalam satu berkas migrasi.
  - **Laravel Core & Spatie**: Mempertahankan migrasi bawaan seperti `users`, `cache`, `jobs`, `permissions` (Spatie), `settings`, dan `visitor_logs` secara terpisah.
  - **Hasil**: Memangkas total berkas migrasi dari semula **48 file** menjadi **hanya 12 file** modular yang sangat bersih, teratur, dan cepat dimigrasi.
- **Pembersihan dan Penghapusan Seluruh Seeder Data**:
  - Mengosongkan berkas seeder `DefaultDataSeeder.php` dari data bawaan (seperti pengaturan desa, kategori statistik, layanan administrasi, dan dusun) sehingga murni hanya mendaftarkan peran (*roles*), satu akun Super Admin (`kalamangna` | `Syazani`), serta inisialisasi warna tema primer default (`#10b981`).
  - Menghapus berkas `SampleDataSeeder.php` secara permanen dan menyederhanakan `DatabaseSeeder.php` agar hanya memanggil inisialisasi akun Super Admin.
- **Pembaruan Estetika Grafik Donat**:
  - Menghapus garis pembatas putih (*stroke/border*) pada seluruh grafik donat di halaman Statistik, Beranda, dan APBDes (`stroke: { show: false }`).

## [1.7.2] - 2026-07-06

### Added
- **Migrasi Penuh ke ApexCharts**:
  - Mengubah visualisasi grafik dari Chart.js ke ApexCharts di halaman Beranda (`home.blade.php`), Statistik (`statistics/index.blade.php`), dan APBDes (`apbdes/index.blade.php`).
  - Menambahkan list checkbox dinamis dan reaktif (**CheckboxList**) untuk pemetaan kolom kuesioner kependudukan dan keluarga pada form kategori statistik di panel admin Filament.
  - Menambahkan validasi minimal memilih 1 kolom pemetaan pada kategori statistik.
- **Logika Pengurutan Data Sektoral (Chart Sorting Logic)**:
  - Menerapkan pengurutan data nominal secara otomatis berdasarkan nilai tahun berjalan terbesar ke terkecil.
  - Menerapkan pengurutan data ordinal secara ketat berdasarkan tingkatan hierarki tingkat pendidikan untuk kategori *Pendidikan* dan urutan gender konsisten (*Laki-laki* $\rightarrow$ *Perempuan*) untuk kategori *Penduduk*.

### Fixed
- **Type mismatch pencocokan tahun pada grafik**: Mengubah pembanding tahun di JavaScript menjadi tipe data `Number` untuk mengatasi masalah data jumlah penduduk yang bernilai nol (tidak muncul).
- **Pembatasan Koordinat Desimal Y-Axis**: Menyembunyikan tick label desimal pecahan dan memaksa sumbu Y dimulai dari nol (`min: 0`) pada grafik tren.
- **Kesalahan Casting Collection Laravel**: Memperbaiki `TypeError` di halaman Beranda dengan mengonversi Collection Laravel `$belanjaChartData` ke array float secara aman.
- **PHP Syntax Fatal Error**: Memparentesis nested ternary operator di model `StatisticCategory.php`.
- **Interaktivitas Dropdown Pemetaan**: Menambahkan method `live()` pada field `mapping_table` di panel admin agar checkbox kolom termuat instan setelah dropdown dipilih.

### Changed
- **Pembersihan Tampilan Grafik**:
  - Menghapus card ringkasan indikator (nilai terkini) di atas grafik sesuai permintaan pengguna, serta memulihkan card informasi kategori.
  - Mengembalikan styling default ApexCharts yang bersih, termasuk menampilkan garis pembatas potongan donat (`stroke: { width: 2 }`) dan menonaktifkan area fill gradasi pada grafik garis.
  - Menghapus kolom desimal `.0` pada label rupiah ringkasan anggaran belanja desa.
  - Menghapus komponen repeater manual indikator dari form admin untuk menyederhanakan formulir karena pemetaan kolom otomatis telah dihandle checkbox.

## [1.7.1] - 2026-07-06

### Added
- **Fitur Pemilihan Tema Warna Dinamis (Dynamic Primary Color Theme Selector)**:
  - Menambahkan input `Radio` dengan preview lingkaran warna (swatches) pada tab baru **"Tampilan & Tema"** di halaman Pengaturan admin Filament (`ManageSettings.php`) menggunakan wrapper `HtmlString` (default: `#10b981`).
  - Pilihan warna preset siap pakai yang disediakan meliputi: Hijau Emerald, Biru Samudra, Merah Kebangsaan, Jingga Senja, dan Ungu Klasik.
  - Menyuntikkan style inline dynamic pada `<head>` di layout utama (`layouts/app.blade.php`) untuk meng-override CSS variables emerald bawaan Tailwind CSS (`--color-emerald-50` s/d `950`) menggunakan CSS modern `color-mix()` dari warna dasar pilihan admin.
  - Merefaktor file global `app.css` agar element `.prose` menggunakan CSS custom variables alih-alih nilai hex warna emerald keras (*hardcoded hex*).

### Fixed
- **Cache Invalidasi Penduduk Tidak Lengkap (`Citizen`)**: Menambahkan `Cache::forget` untuk key `home_laki_laki_count`, `home_perempuan_count`, dan `profil_total_penduduk` pada event `saved` dan `deleted` model `Citizen`. Sebelumnya, saat data penduduk berubah, statistik gender di halaman beranda dan jumlah penduduk di halaman profil bisa menampilkan data lama hingga 1 jam.
- **Cache Budget Tidak Menyertakan Tahun (`HomeController`, `BudgetRealization`)**: Mengubah cache key `home_budget_summary` dan `home_belanja_details` menjadi menyertakan tahun (contoh: `home_budget_summary_2026`). Ini mencegah data anggaran tahun lama ditampilkan saat tahun berganti sebelum TTL cache habis. Juga memperbarui hook `BudgetRealization::booted()` agar meng-invalidate cache key yang menyertakan tahun dari record yang diubah.
- **SQL Column Injection — Whitelist Validasi (`StatisticCategory`, `StatisticController`)**: Menambahkan konstanta `ALLOWED_TABLES` dan `ALLOWED_COLUMNS` pada model `StatisticCategory` sebagai whitelist tabel dan kolom yang diizinkan untuk mapping dinamis. Guard validasi ditambahkan di `StatisticCategory::saved()` dan `StatisticController::index()` sebelum query dinamis dijalankan, mencegah akses ke tabel/kolom yang tidak sah.
- **Data Historis Statistik Tertimpa (`StatisticController`)**: Refactor logika `StatisticController::index()` agar data historis dari database dipertahankan. Sebelumnya, seluruh relasi `data` pada setiap indikator digantikan hanya dengan data real-time tahun ini (`setRelation` destruktif). Sekarang data historis dipertahankan dan hanya entry tahun berjalan yang di-replace/ditambahkan. Juga menambahkan null-safe check untuk `mapping_value` null dengan operator `=` (kini menggunakan `whereNull`).
- **Memory Exhaustion pada Export Dataset (`DatasetController`)**: Mengubah export CSV penduduk dan keluarga dari `->get()` (memuat seluruh record ke RAM) menjadi `->cursor()` (generator/streaming) untuk menghemat memori secara signifikan pada dataset besar. Juga menambahkan allowlist validasi eksplisit untuk parameter `$type` di awal method `download()`.
- **TypeError PHP 8 pada `Gallery` Model**: Mengganti `strpos($this->image, ...) === false` dengan `!str_contains($this->image, ...)` yang merupakan idiom PHP 8 modern. Meskipun kode lama sudah dilindungi oleh short-circuit `&&`, perubahan ini meningkatkan kejelasan dan konsistensi.
- **Missing `$casts` pada `BudgetRealization`**: Menambahkan `$casts` untuk `budget_amount` dan `realization_amount` (ke `float`) dan `year` (ke `integer`) agar konsisten dengan operasi aritmatika. Juga memperbaiki `getPercentageAttribute()` agar membatasi nilai maksimum 100% (konsisten dengan logika di `HomeController`).

## [1.7.0] - 2026-07-05


### Added
- **Fitur Peta Spasial Batas Wilayah Per Dusun (Spatial Mapping Per Dusun)**:
  - Membuat berkas migrasi `2026_07_05_190000_add_spatial_fields_to_dusuns_table.php` untuk menambahkan kolom `geojson` pada tabel `dusuns`.
  - Membuat berkas migrasi `2026_07_05_191500_drop_color_column_from_dusuns_table.php` untuk menghapus kolom `color` dari tabel `dusuns` (pengaturan warna dipindahkan sepenuhnya ke logika frontend publik).
  - Membuat controller publik `MapController` dan mendaftarkan rute `/peta` (nama rute: `peta.index`).
  - Membuat tampilan interaktif halaman publik peta spasial `resources/views/pages/peta.blade.php` berbasis library Leaflet & OpenStreetMap, lengkap dengan pembagian warna otomatis (10 palet warna premium terkurasi secara dinamis di memori), panel navigasi klik-fokus wilayah (zoom-to-bounds) dan info-card statistik demografi dusun (jumlah jiwa penduduk & keluarga) secara riil.
  - Menghubungkan link navigasi "Peta Spasial" pada dropdown Profil di header menu desktop dan laci menu mobile di layout utama `layouts/app.blade.php`.
- **Integrasi Peta Spasial Panel Admin Filament**:
  - Memperbarui model `Dusun` untuk mendukung fillable baru `geojson` dan relasi `families()`.
  - Menambahkan input `Textarea` untuk penyimpanan koordinat GeoJSON pada skema form `DusunForm` (seluruh komponen pemilihan warna/ColorPicker dihapus untuk penyederhanaan).
  - Menampilkan visualisasi status pemetaan spasial di halaman list tabel admin `DusunsTable`.
- **Konversi Tipe Data Boolean Kolom Yes/No (Database Boolean Type Casting)**: Membuat dan menjalankan file migrasi `2026_07_05_170000_convert_yes_no_columns_to_boolean.php` untuk mengubah tipe data seluruh kolom bertipe Ya/Tidak (status BPJS, PIP, kepemilikan rekening, kesesuaian alamat KK, 6 jenis disabilitas, dan 17 jenis penyakit kronis) dari string menjadi tipe data boolean murni (`boolean`), serta mengonversi nilai `"Ya"`/`"Tidak"` yang ada ke `1`/`0`.
- **Penanganan Konflik Impor & Soft Delete (Import Conflict & Soft Delete Handling)**:
  - Memperbarui halaman `ListCitizens` dan `ListFamilies` agar pencarian data unik (NIK & Nomor KK) saat proses impor turut menyertakan data yang telah dihapus secara lunak (`withTrashed()`).
  - Jika data dengan NIK/KK tersebut ditemukan dalam status terhapus (soft-deleted), sistem akan melakukan pengkinian data (*update*) dan memulihkannya kembali (*restore*), mencegah terjadinya kegagalan SQL `UNIQUE constraint failed`.
  - Mengonfigurasi logika pemeliharaan data (*preserve data*): saat memperbarui data kependudukan/keluarga yang sudah ada di database, sel-sel kosong/null pada baris Excel tidak akan menimpa nilai database yang sudah ada (mencegah terhapusnya data yang telah diedit atau dilengkapi secara manual oleh admin di panel).
- **Restorasi Kolom BPJS ke String (BPJS Status Type Restoration)**:
  - Membuat berkas migrasi `2026_07_05_192500_revert_bpjs_status_to_string.php` untuk mengubah tipe data `bpjs_status` kembali menjadi `string` (karena berisi opsi tulisan deskriptif, bukan sekadar Ya/Tidak).
  - Menghapus cast `boolean` untuk `bpjs_status` pada model `Citizen`.
- **Penyelarasan Input Form Admin (Admin Form Component Mapping Alignment)**:
  - Memetakan ulang pilihan komponen `Select` berbasis boolean (seperti PIP, kepemilikan pendapatan/rekening digital, 6 jenis disabilitas, dan 17 penyakit kronis) pada `CitizenForm` dan `FamilyForm` agar menggunakan kunci `1` / `0` (bukan string `"Ya"`/`"Tidak"`). Hal ini memastikan data boolean dari database terpasang dengan benar pada dropdown form saat proses edit dan disimpan kembali tanpa konflik type-casting.
- **Penyelarasan Parser Nilai Ya/Tidak Impor Excel (Enhanced Yes/No Parser)**:
  - Memperbarui fungsi pembantu `parseYesNo` pada `ListCitizens` dan `ListFamilies` agar secara cerdas mengenali variasi jawaban positif dalam Bahasa Indonesia seperti `"Ada"` atau `"Ada, yaitu..."` (bukan hanya kata `"Ya"`).
  - Menyelaraskan kolom `pip_status`, `has_income` (pada `ListCitizens`), dan `address_matches_kk` (pada `ListFamilies`) agar menggunakan parser `parseYesNo` sebelum disimpan ke database, mencegah kesalahan casting string-to-boolean PHP yang otomatis menganggap kata `"Tidak"` sebagai `true`.
- **Perbaikan Parsing Tanggal Lahir Impor Excel (Excel DOB Parser Fix)**:
  - Memperbaiki parser `date_of_birth` pada `ListCitizens` agar mendukung format tanggal bertipe teks murni dengan slashes (`/`), hyphens (`-`), maupun format serial numerik dari Excel secara otomatis tanpa merusak pembacaan string tanggal (seperti `11/23/1986`).
- **Pembersihan Konsistensi Data Boolean Database (Database Boolean Cleanup)**:
  - Melakukan pembersihan data (*data cleaning*) pada seluruh record database kependudukan eksisting untuk mengonversi nilai string sisa (seperti `"Ya"`, `"Tidak"`, `"Tidak ada"`, `"Ya Sesuai KK"`, dll. yang masuk pada proses impor lama) menjadi nilai bilangan bulat biner murni (`1` dan `0`). Hal ini menjamin keselarasan data database saat dimuat pada dropdown panel admin.
- **Pemetaan Casts Model Eloquent (Eloquent Casts Definition)**:
  - Menyesuaikan properti `$casts` pada model `Citizen` dan `Family` dengan mengubah tipe casting kolom-kolom biner dari `'boolean'` menjadi `'integer'`.
  - Langkah ini menyelesaikan masalah ketidakcocokan serialisasi Javascript/Livewire pada komponen `Select` (di mana nilai boolean `false`/`true` dari Eloquent gagal dicocokkan dengan kunci integer `0`/`1` di dropdown, menyebabkan input tampak kosong/blank saat mengedit data).
- **Pengisian & Pembagian Poligon Spasial 7 Dusun (Dusun Spatial Polygon Seeding & Partition)**:
  - Menyinkronkan dan mengisi data 7 Dusun resmi Desa Tompobulu (Karampuang, Data, Laiya, Aholiang, Bulo, Balle, dan Salohe) sesuai struktur administrasi desa riil.
  - Mempartisi wilayah geografis koordinat desa (sekitar `-5.1010282, 120.0967011`) menjadi 7 batas administrasi poligon (GeoJSON) yang saling berhimpitan secara teratur.
  - Langkah ini membuat visualisasi peta spasial interaktif Leaflet di halaman publik langsung aktif dan membagi wilayah desa menjadi 7 dusun secara lengkap dan dinamis.
  - Menghapus kolom pengaturan statis `village_dusun_count` dari tabel `settings` karena hitungan jumlah dusun sudah dibaca secara otomatis dan dinamis dari tabel `dusuns` (melalui query `Dusun::count()`) di controller halaman beranda dan profil.
- **Peta Batas Luar Desa Tompobulu (Tompobulu Village Outline Polygon)**:
  - Menyimpan data koordinat poligon batas luar utuh (bounding polygon GeoJSON) untuk Desa Tompobulu ke tabel `settings` dengan kunci `village_geojson`.
  - Mengintegrasikan rendering poligon batas luar desa tersebut di halaman publik [peta.blade.php](file:///Users/abedzul/Desktop/htdocs/desa-cms/resources/views/pages/peta.blade.php) menggunakan visualisasi garis putus-putus tebal warna slate gelap (`dashArray: '8, 8'`), membingkai seluruh 7 dusun di dalamnya secara rapi.

### Changed
- **Pembaruan Judul Halaman SEO (SEO Page Title Adjustments)**:
  - Mengubah tag judul halaman (SEO Title) pada halaman Aparatur (`officials/index`), Lembaga (`institutions/index`), Peta Spasial (`pages/peta`), dan Publikasi (`publications/index`) agar lebih ringkas dan sesuai dengan permintaan (mengubah `"Aparatur Desa"` menjadi `"Aparatur"`, `"Lembaga Desa"` menjadi `"Lembaga"`, `"Peta Spasial Desa"` menjadi `"Peta Spasial"`, dan `"Publikasi"` menjadi `"Publikasi Data"`), dengan tetap mempertahankan format akhiran nama desa (`| Desa Tompobulu`).
- **Penyederhanaan Form Kategori Statistik (Statistic Categories Form Refactor)**:
  - Menghapus input manual `slug` pada form admin, kini slug dihasilkan secara otomatis di backend lewat Eloquent event `saving()`.
  - Mengubah layout formulir menjadi satu kolom penuh bertumpuk vertikal (`->columns(1)`) agar data Informasi Kategori dan Parameter Pemetaan tidak lagi terbagi 2 kolom menyamping.
  - Menghapus komponen *repeater* indikator manual dari form admin. Indikator kini dideteksi dan dibuat secara otomatis oleh model event `saved()` berdasarkan nilai unik dari kolom database terpilih.
- **Otomatisasi Label Indikator Boolean (Dynamic Boolean Indicator Mapping)**:
  - Memperbarui logika model event `saved()` di `StatisticCategory` agar secara otomatis memetakan nilai boolean `1`/`0` dari database ke label indikator yang mudah dipahami yaitu `"Ya"` dan `"Tidak"`.
  - Menghapus kolom `bpjs_status` dari daftar helper `isBooleanColumn()` di `StatisticCategory` setelah kolom tersebut dikembalikan menjadi tipe data teks terperinci (string) di database, mencegah kesalahan identifikasi kolom yang dapat mengacaukan pemetaan indikator statistik.
- **Penyelarasan Kolom Impor Excel Kependudukan (Excel Importer Alignment)**:
  - Memperbarui `ListCitizens.php` dan `ListFamilies.php` agar parser `parseYesNo` menghasilkan nilai boolean (`true`/`false`) yang kompatibel dengan tipe data baru di database.
  - Memetakan kolom jumlah keluarga (`family_member_count`) dan menggabungkan nilai dari 3 kolom meteran listrik (`electricity_power`) pada impor Excel keluarga ke kolom database masing-masing yang sebelumnya kosong.

### Removed
- **Penghapusan Aksi Bahaya Hapus Semua Data (Danger Zone Action Cleanup)**: Menghapus tombol tindakan "Hapus Semua Data" dari panel admin Penduduk dan Keluarga demi keamanan integritas data produksi.
- **Penghapusan Generator Dataset Otomatis**: Menghapus tombol tindakan generate dataset otomatis pada panel admin Open Data.

## [1.6.38] - 2026-07-03

### Fixed
- **Perbaikan Query Kategori APBDes Beranda (SQL Column Not Found Hotfix)**: Memperbaiki error `SQLSTATE[42S22]: Column not found` pada query `BudgetRealization::whereHas('category')` di `HomeController.php`. Query dan filter pengelompokan anggaran diperbaiki agar menggunakan kolom `slug` (sebagai ganti kolom `type` yang tidak ada di skema database tabel `budget_categories`).
- **Kompilasi Ulang Aset Produksi (Production Assets Compilation)**: Menjalankan kompilasi aset CSS dan Javascript (`npm run build`) untuk memperbarui file aset dan manifest produksi, menjamin seluruh gaya tampilan layout publik yang responsif terkompilasi dengan benar.
- **Pelebaran Kolom Kontak Kami & Penghapusan Tautan Cepat pada Footer (Footer Layout Refactor)**: Menghapus kolom "Tautan Cepat" pada footer, mengembalikan grid utama desktop menjadi 5 kolom (`lg:grid-cols-5`), dan memperlebar kolom "Kontak Kami" menjadi `lg:col-span-2` agar informasi alamat kantor, email, dan telepon terlihat proporsional, lapang, dan mudah dibaca.
- **Penyelarasan Teks & Ikon Alamat Footer (Footer Address Alignment Fix)**: Menyelaraskan ikon alamat di footer menjadi rata tengah (`items-center`) persis sama seperti perataan ikon email dan nomor HP.
- **Penghapusan Kolom Format & Penamaan Kolom Aksi Tabel Open Data (Open Data Table Refactor)**: Menghapus kolom "Format" yang redundan di tabel halaman Open Data (`datasets/index.blade.php`) karena format file unduhan sudah diwakili oleh tombol aksi, serta mengubah nama header kolom "Aksi" menjadi "Unduh" agar lebih informatif.
- **Penghapusan Tombol Unduh Halaman Statistik (Statistics Download Button Removal)**: Menghapus tombol "Unduh Dataset Riil (CSV)" di bagian bawah tab kategori pada halaman visualisasi statistik (`statistics/index.blade.php`), untuk menghindari duplikasi opsi karena download dataset sudah sepenuhnya diwadahi di halaman Open Data.

## [1.6.40] - 2026-07-04

### Added
- **Halaman Publik Lembaga Desa (`/lembaga`)**: Membuat halaman publik daftar lembaga kemasyarakatan desa dengan tampilan kartu grid (pola konsisten dengan halaman Aparatur Desa), hero section, breadcrumb, dan motto banner. Menambahkan `InstitutionController` dan route `GET /lembaga`.
- **Navigasi Lembaga Desa**: Menambahkan link "Lembaga Desa" ke dropdown "Profil" di navbar desktop dan seksi "Profil" di menu mobile. Menambahkan mapping breadcrumb `lembaga → Lembaga Desa` dan memperbarui kondisi active state navbar.

### Changed
- **Rapikan `InstitutionResource` Admin Filament**: Menambahkan navigation group "Profil Desa", label "Lembaga Desa", navigation sort 3, dan icon `BuildingLibrary` agar konsisten dengan `OfficialResource`.
- **Form Lembaga Desa — Sederhanakan Input**: Menghapus field `slug` (tetap di-generate otomatis oleh model dari nama) dan field `description` dari form admin dan tabel. Form kini hanya berisi Nama dan Logo.
- **Upload Gambar Opsional (`->nullable()`)**: Menambahkan `->nullable()` pada semua `FileUpload` gambar di form Filament — `OfficialForm` (foto), `PostForm` (featured image), `InstitutionForm` (logo), `PublicationForm` (cover) — agar upload tidak diwajibkan. Fallback ke `img/meta.png` sudah diterapkan di semua view terkait.
- **Pembersihan Terminologi**: Menghapus seluruh terminologi "Desa Cantik" di dalam berkas konfigurasi (`.env`, `.env.example`), dokumentasi (`README.md`, `GEMINI.md`, `PERBAIKAN.md`), serta greeting default di seeder (`DefaultDataSeeder.php`), digantikan secara konsisten dengan "Website Desa".

### Removed
- **Hapus Halaman Detail Pengumuman**: Menghapus route `GET /pengumuman/{slug}`, method `show()` di `AnnouncementController`, link judul dan tombol "Halaman Detail" dari `announcements/index.blade.php`, serta entri URL detail pengumuman dari `sitemap.blade.php`. Konten pengumuman kini hanya dapat dibaca via accordion "Baca Cepat" di halaman daftar.

## [1.6.39] - 2026-07-04

### Added
- **Peningkatan Komprehensif SEO Teknis (Comprehensive SEO Enhancement)**:
  - Menambahkan `<link rel="canonical">` di layout utama yang bisa di-override per halaman untuk mencegah *duplicate content*.
  - Menambahkan `<meta name="robots" content="index, follow">` secara global.
  - Menjadikan `og:type` dinamis (bisa di-*override* per halaman via `@section('og_type')`), sehingga halaman berita detail sekarang menggunakan `og:type="article"`.
  - Menambahkan `og:site_name`, `og:locale`, `og:image:width`, `og:image:height` pada Open Graph.
  - Menambahkan `@stack('og_extra')` dan `@stack('head')` agar halaman child bisa meng-*inject* meta article dan JSON-LD tambahan.
  - Menambahkan `meta_keywords` yang bisa di-*override* per halaman.
- **JSON-LD Structured Data (Schema.org)**:
  - Menambahkan JSON-LD `Organization` dan `WebSite` (dengan `SearchAction`) secara global di layout utama.
  - Menambahkan JSON-LD `Article` schema di halaman detail berita (`posts/show.blade.php`).
  - Menambahkan `article:published_time`, `article:modified_time`, `article:author`, `article:section` meta tags di halaman berita detail.
  - **BreadcrumbList JSON-LD Otomatis (Dynamic Breadcrumb Schema)**: Menambahkan skema breadcrumb terstruktur secara otomatis di layout utama `layouts/app.blade.php` berbasis segmen URL/route untuk melengkapi navigasi pencarian yang ramah SEO.
- **Upgrade Sitemap XML (`sitemap.blade.php` & `SitemapController.php`)**:
  - Menambahkan semua rute publik ke sitemap: `/profil`, `/layanan`, `/aparatur`, `/kontak`, `/pengumuman`, `/galeri`, `/dokumen`, `/publikasi`, `/dataset`.
  - Menambahkan URL detail pengumuman (`/pengumuman/{slug}`) secara dinamis dari database.
  - Mengatur `changefreq` dan `priority` yang tepat per jenis halaman.
- **Peningkatan `robots.txt`**: Menambahkan blok `Disallow: /admin` dan `Disallow: /admin/*` agar panel admin tidak di-crawl oleh mesin pencari.
- **Minifikasi HTML Output Dinamis (HTML Minification Middleware)**: Membuat middleware `MinifyHtml` yang secara otomatis memangkas spasi/whitespace berlebih dari output HTML pada seluruh halaman publik untuk mereduksi ukuran byte data transfer tanpa merusak skrip atau teks terformat (tag `pre`, `textarea`, `script`, `style`).
- **Lazy Loading Gambar (Image Lazy Loading)**:
  - Menambahkan `loading="lazy"` pada semua tag `<img>` yang berada di bawah fold di `home.blade.php`, `posts/index.blade.php`, dan `posts/show.blade.php`.
  - Gambar LCP (foto kepala desa di hero banner) dikecualikan dari lazy loading.
- **Halaman Detail Pengumuman & Rute Dinamis (Announcement Detail Page & Route)**: Membuat rute `/pengumuman/{slug}`, menambahkan method `show` di `AnnouncementController`, membuat view detail pengumuman `resources/views/announcements/show.blade.php` dengan SEO tag lengkap (meta & JSON-LD), serta memperbarui `index.blade.php` with link ke halaman detail pengumuman.
- **Halaman Error 404 Kustom yang Cantik (Custom 404 Error Page)**: Membuat view kustom `resources/views/errors/404.blade.php` bertema Desa Cantik yang ramah SEO dengan tombol aksi navigasi cepat (Beranda, Berita Utama, Kontak, Layanan, Statistik, dll.) untuk menekan *bounce rate* ketika pengunjung tersesat.

### Fixed
- **Perbaikan ParseError Compiler Blade JSON-LD (Blade JSON-LD Directive Escaping Hotfix)**: Mengoreksi directive `@context` pada penulisan JSON-LD di `layouts/app.blade.php`, `posts/show.blade.php`, dan `announcements/show.blade.php` menjadi `@@context` untuk menghentikan mesin penafsir template Blade yang secara salah mengompilasi string tersebut menjadi tag PHP *if-statement unclosed directive* yang menyebabkan ParseError.
- **Pencegahan Crash JavaScript pada Chart.js Beranda & Statistik (Chart.js Null Coalescing Hotfix)**: Menambahkan operator `?? 0` pada rendering variabel PHP ke script Chart.js di `home.blade.php` dan `statistics/index.blade.php`. Hal ini mencegah error sintaksis JavaScript (seperti data: `[, ]`) ketika database dalam keadaan kosong/belum diisi data penduduk/data statistik, yang sebelumnya menyebabkan script berhenti di tengah jalan (crash) dan membuat Alpine.js gagal menginisialisasi persembunyian dropdown menu navbar.

## [1.6.37] - 2026-07-03

### Added
- **Sistem Pelacakan Pengunjung Ter-cache (Visitor Statistics System)**:
  * Membuat tabel database `visitor_logs` dan model `VisitorLog` untuk mencatat pengunjung unik harian (hash sha256 dari kombinasi IP + User Agent) secara anonim.
  * Membuat middleware `TrackVisitor.php` untuk melacak page view halaman publik (melewati AJAX, panel admin, dan rute internal) secara aman.
  * Menggunakan sistem caching data statistik pengunjung harian (hari ini, kemarin, total) selama 5 menit via `AppServiceProvider.php` untuk performa tinggi.
  * Menampilkan badge capsule counter statistik di footer halaman publik sebelah kanan Kontak Kami secara rapi.

### Changed
- **Pembersihan Pengaturan Wilayah & Karakteristik (Region settings cleanup)**:
  * Menghapus input Provinsi, Kabupaten, Kecamatan, dan Populasi dari halaman admin Profil Desa (`ManageProfile.php`) beserta API helper emsifa terkait, memusatkan pengisiannya secara eksklusif pada Pengaturan Umum (`ManageSettings.php`) untuk menghindari redundansi data.
- **Otomatisasi Populasi Wilayah (Dynamic Population Source)**:
  * Mengubah data display populasi pada halaman Profil Publik (`profil.blade.php`) agar dihitung secara dinamis dari database penduduk aktif (`Citizen::where('status', 'Aktif')->count()`) menggantikan input teks statis.
- **Visual Split Hero & Sambutan Beranda (Home Visual Overhaul)**:
  * Mengubah Hero Beranda menjadi format split-screen premium (teks kiri, foto Kepala Desa di kanan).
  * Foto Kepala Desa disesuaikan ukurannya (`w-[270px]` di mobile) agar tampil responsif di semua perangkat termasuk HP 320px tanpa overflow.
  * Merancang ulang Sambutan Kades di beranda menjadi centered blockquote card bermotif tanda kutip transparan untuk menyelesaikan masalah foto kades ganda.
  * Menambahkan tautan klik pada card pengumuman beranda menuju detail pengumuman.
- **Peta Leaflet & OSM Integration**:
  * Menghapus input Google Maps iframe embed, mengintegrasikan peta Leaflet OpenStreetMap secara murni di halaman Kontak menggunakan koordinat Latitude & Longitude database.
- **Arah Jajaran Grid & Padding Adaptif (Mobile Grid & Spacing Adjustments)**:
  * Mengatur heading section beranda (`items-start md:items-end`) agar sejajar rata kiri di mobile dan rata bawah di desktop.
  * Mengatur Stat Cards beranda agar bertumpuk vertikal (`flex-col`) di mobile dengan padding longgar `p-4 sm:p-6` guna mencegah text-clipping.
  * Menyesuaikan vertical padding di semua halaman publik (`py-16 md:py-24 lg:py-28` untuk Hero; `py-16 md:py-20 lg:py-28` untuk Seksi) agar lebih padat dan ergonomis pada layar mobile & tablet.
  * Mengubah grid aparatur desa publik menjadi `grid-cols-1` pada mobile agar tampil satu kolom penuh (*full-width*) yang rapi.
- **Perapian Badge Kartu Publikasi (Publication Card Badges cleanup)**:
  * Memindahkan badge Tahun, Kategori, dan Tipe pada kartu publikasi dari atas cover gambar ke bagian dalam Card Body agar cover buku tidak terhalang teks dan lebih rapi di mobile.
- **Integrasi Tombol TikTok (TikTok Share Button)**:
  * Menghapus tombol bagikan ke X (Twitter) dan menggantinya dengan tombol bagikan ke TikTok dengan branding warna hitam khas TikTok di halaman detail berita.

### Fixed
- **Solusi Schema Namespace & Closure Type-error**:
  * Memperbaiki error `TypeError` Filament v4 dengan menghapus type hint `Get $get` di option closure dan meluruskan penggunaan class Layout `Grid` di `Filament\Schemas\Components\Grid`.
  * Memperbaiki bug z-index Leaflet Map di halaman kontak agar tidak menutupi sticky navbar menu.
  * Memperbaiki wrap judul dokumen di halaman Arsip Dokumen dengan mengganti `truncate` menjadi `break-words` untuk mencegah overflow teks di mobile.

## [1.6.36] - 2026-07-03

### Changed
- **Penyesuaian Judul Section Beranda**: Memperbarui judul bagian grafik di beranda menjadi "Data & Anggaran Desa" agar sesuai dengan isian kolom grafik demografi penduduk dan diagram anggaran APBDes yang disajikan bersandingan.

## [1.6.35] - 2026-07-03

### Fixed
- **Perbaikan Bug Relasi BudgetRealization (Method Call Bug Fix)**: Memperbaiki kesalahan nama metode relasi di `HomeController.php` dari `budgetCategory` menjadi `category` pada model `BudgetRealization`. Ini menyelesaikan error *BadMethodCallException* yang merusak beranda saat memanggil bagan APBDes.

## [1.6.34] - 2026-07-03

### Changed
- **Penyandingan Grafik Kependudukan & Anggaran (Side-by-Side Demographic & Budget charts)**: Mengembalikan layout 2 kolom di halaman beranda (`home.blade.php`) dengan menyandingkan "Grafik Demografi Penduduk" (Laki-laki vs Perempuan) di kolom kiri dan "Grafik & Informasi Realisasi APBDes" di kolom kanan, menggantikan grafik pekerjaan lama.

## [1.6.33] - 2026-07-03

### Changed
- **Penyajian Grafik Kependudukan Tunggal di Beranda**: Menyederhanakan dan memfokuskan layout infografis halaman depan (`home.blade.php`) dengan menghapus panel grafik Pekerjaan dan APBDes, lalu menggantinya dengan "Grafik Demografi Penduduk" (Perbandingan Laki-laki vs Perempuan menggunakan visualisasi Donut Chart premium). Perhitungan diambil secara dinamis ter-cache lewat `HomeController.php`.

## [1.6.32] - 2026-07-03

### Changed
- **Pembersihan Fallback Grafik Pekerjaan di Beranda**: Menghapus fallback label & data dummy pada grafik bar "Distribusi Pekerjaan" di halaman beranda (`home.blade.php`). Grafik beranda sekarang sepenuhnya mematuhi data riil database kependudukan, sehingga bernilai kosong (clean empty chart) jika data warga bernilai 0.

## [1.6.31] - 2026-07-03

### Changed
- **Pembersihan Fallback Data Dummy (Zero-Data Realism)**: Menghapus logika fallback data dummy kependudukan pada `StatisticController.php` dan `HomeController.php`. Halaman statistik dan widget jumlah penduduk di beranda sekarang menyajikan data riil secara murni langsung dari database (menampilkan angka 0 atau grafik kosong jika database kosong) daripada kembali ke nilai placeholder seeder lama.

## [1.6.30] - 2026-07-03

### Added
- **Migrasi Data Wilayah Statis Kabupaten & Provinsi**: Membuat berkas migrasi database baru (`2026_07_03_172711_update_province_and_regency_settings_to_sinjai.php`) untuk memperbarui secara otomatis data pengaturan `province_name` menjadi "SULAWESI SELATAN" dan `regency_name` menjadi "SINJAI" di server produksi saat perintah `php artisan migrate` dijalankan.

## [1.6.29] - 2026-07-03

### Fixed
- **Format Penulisan Tahun Halaman Admin (Thousands Separator Fix)**: Menghapus pemformatan `.numeric()` pada input form dan tabel kolom tahun (`year`) di halaman admin Open Data (`DatasetResource`). Ini menghentikan Filament dari memformat angka tahun secara otomatis dengan tanda pemisah ribuan (titik/koma) seperti "2.026" atau "2,026", sehingga tahun tertulis bersih "2026".

## [1.6.28] - 2026-07-03

### Fixed
- **Alokasi Memori Ekspor PDF (Memory Limit Fix)**: Meningkatkan alokasi memori PHP (`memory_limit` menjadi `512M` dan `set_time_limit` menjadi `120`) di `DatasetController.php` sebelum memproses rendering Dompdf. Ini menyelesaikan masalah *PHP Fatal error: Allowed memory size exhausted* yang menyebabkan browser men-download berkas PDF rusak berisi kode HTML error 500 saat mengompilasi ratusan baris data kependudukan.

## [1.6.27] - 2026-07-03

### Added
- **Ekspor Excel (XLSX) & PDF pada Portal Open Data**: Menambahkan opsi download format Excel (XLSX) menggunakan library PhpSpreadsheet dan format PDF menggunakan Dompdf pada halaman Open Data (`/dataset`). Format unduhan baru ini bersifat dinamis (mengambil data ter-update dari database) dan tetap mematuhi standardisasi privasi total (fully anonymized).

## [1.6.26] - 2026-07-03

### Changed
- **Penyesuaian Deskripsi Dataset Open Data**: Memperbarui deskripsi data kependudukan dan keluarga di database untuk mencerminkan status anonimisasi total (penghapusan NIK, No KK, Nama, dan Alamat Rinci) agar sesuai dengan isi file CSV terbaru yang disajikan.

## [1.6.25] - 2026-07-03

### Changed
- **Anonimisasi Total Data Pribadi Unduhan Open Data (Privacy Enforcement)**: Menghapus seluruh kolom data pribadi teridentifikasi (Nama, NIK, No KK, Alamat Rinci) dari file CSV yang didownload di halaman Open Data (`/dataset`) dan Statistik. Untuk data penduduk, tanggal lahir diubah secara otomatis menjadi kueri umur angka (anonymized age number), dan alamat dipersempit hanya pada cakupan wilayah (RT/RW/Dusun) demi mematuhi UU Pelindungan Data Pribadi (UU PDP).

## [1.6.24] - 2026-07-03

### Removed
- **Panel Open Data di Halaman Statistik**: Menghapus panel visual katalog dataset Open Data di bagian bawah halaman Statistik (`/statistik`) agar halaman statistik tetap bersih dan berfokus penuh pada penyajian diagram/grafik visual. Kemampuan unduh dataset riil secara dinamis pada tiap tab kategori statistik dan di halaman utama Open Data (`/dataset`) tetap dipertahankan.

## [1.6.23] - 2026-07-03

### Added
- **Generator Unduh Dataset Riil Dinamis (Real-time CSV Generator)**: Mengimplementasikan sistem generator unduh dataset CSV secara instan dari database riil untuk data Penduduk dan Keluarga.
- **Route Baru `/dataset/download/{type}`**: Menghubungkan tombol unduh di halaman Open Data (`/dataset`) dan tombol di tab kategori Statistik (`/statistik`) langsung ke generator dinamis tersebut, lengkap dengan penyimaran data privat (sensor NIK & KK menggunakan format mask `730701******0001` demi privasi warga).

## [1.6.22] - 2026-07-03

### Added
- **Integrasi Portal Open Data dengan Statistik**: Menambahkan panel integrasi data dinamis di bagian bawah halaman Statistik (`/statistik`). Halaman ini sekarang mengambil 3 daftar dataset terbuka terbaru dari model `Dataset` dan menampilkannya dalam bentuk kartu interaktif lengkap dengan tombol unduh berkas (CSV, XLSX, PDF) serta tautan navigasi langsung ke Portal Open Data utama.

## [1.6.21] - 2026-07-03

### Added
- **Standardisasi Pemetaan Opsi Kolom (Best Practices)**: Mengintegrasikan helper parsing cerdas (`parseYesNo`, `parseMaritalStatus`, `parseFamilyRelation`, `parseEducationLevel`, `parseJob`, `parseOwnershipStatus`, `parseAssistanceType`) pada skrip import kependudukan di `ListCitizens.php` dan `ListFamilies.php` untuk menormalisasi variasi tulisan tangan respon Google Form secara otomatis, menjamin konsistensi data basis data 100%, serta meminimalisir kegagalan kueri visualisasi statistik.

## [1.6.20] - 2026-07-03

### Fixed
- **Standardisasi Jenis Kelamin (Gender Case Mismatch)**: Menambahkan parser pemetaan cerdas pada proses import warga (`ListCitizens.php`) agar nilai input gender yang beragam ("Laki-Laki", "laki-laki", "l", "perempuan", "p") dipetakan secara seragam ke format enum database ("Laki-laki" / "Perempuan"). Hal ini menyelesaikan bug "jumlah laki laki 0 jiwa" di halaman statistik akibat perbedaan penulisan huruf besar/kecil.
- **Pembersihan Data Eksisting**: Menyamakan data jenis kelamin "Laki-Laki" menjadi "Laki-laki" pada seluruh database lokal agar langsung terbaca di diagram statistik.

## [1.6.19] - 2026-07-03

### Changed
- **Sinkronisasi Otomatis Nama Kepala Desa**: Menghubungkan kolom pengaturan `village_head` di halaman "Pengaturan" agar secara otomatis mengupdate nama Kepala Desa di tabel `officials` (Aparatur Desa), serta menghapus cache `home_village_head` seketika saat disimpan agar perubahan nama langsung tampak di halaman depan tanpa delay.

## [1.6.18] - 2026-07-03

### Changed
- **Nama Provinsi di Beranda & Kapitalisasi Teks (Capitalize/Title Case)**: Menampilkan nama Provinsi secara eksplisit pada bagian lokasi di beranda utama halaman publik, serta menerapkan format penulisan Capitalize (`Str::title`) agar nama Kecamatan, Kabupaten, dan Provinsi tertulis rapi dengan huruf besar di awal kata (contoh: "Kecamatan Bontobahari, Kabupaten Sinjai, Provinsi Sulawesi Selatan").

## [1.6.17] - 2026-07-03

### Changed
- **Pembersihan Otomatis Placeholder Wilayah (Auto-Heal)**: Menambahkan fungsi auto-heal pada method `mount()` di `ManageProfile.php` dan memperbarui `DefaultDataSeeder.php` agar secara otomatis mendeteksi dan memperbarui nilai placeholder database lama ("Nama Provinsi" dan "Nama Kabupaten") menjadi "SULAWESI SELATAN" dan "SINJAI" tanpa memerlukan modifikasi database manual.

## [1.6.16] - 2026-07-03

### Changed
- **Penyederhanaan Wilayah (Dropdown Kecamatan Sinjai)**: Menyederhanakan form Provinsi dan Kabupaten menjadi field teks statis *Read-Only* ("SULAWESI SELATAN" dan "SINJAI"), serta memfokuskan dropdown Kecamatan agar hanya memuat daftar Kecamatan di Kabupaten Sinjai (menggunakan ID Wilayah `7307`) secara dinamis ter-cache dari API untuk mempermudah operasional admin desa.

## [1.6.15] - 2026-07-03

### Added
- **Dropdown Cascading Wilayah Administratif**: Mengubah input teks Provinsi, Kabupaten, dan Kecamatan di form "Profil Desa" menjadi dropdown Select dinamis berjenjang (cascading) terintegrasi dengan API Wilayah Indonesia. Form mewajibkan pemilihan Provinsi terlebih dahulu sebelum Kabupaten dan Kecamatan aktif, serta menyimpan nama wilayah berupa teks untuk keselarasan tampilan halaman depan.
- **Cache Data Wilayah**: Mengintegrasikan Laravel Cache (durasi 24 jam) untuk seluruh request data wilayah dari API guna mengoptimalkan kecepatan akses dan performa load halaman admin.

## [1.6.14] - 2026-07-03

### Changed
- **Media Sosial Opsional Tanpa Validasi URL Ketat**: Menghapus aturan validasi `->url()` pada kolom Facebook, Instagram, dan YouTube di halaman "Pengaturan" agar pengguna dapat memasukkan teks kosong, karakter `#`, atau username tanpa diblokir oleh format URL protokol standar (`http://` atau `https://`).

## [1.6.13] - 2026-07-03

### Changed
- **Pengaturan Semua Opsional (Optional Settings)**: Menghapus aturan wajib diisi (`required()`) pada seluruh kolom di halaman "Profil Desa" (Kecamatan, Kabupaten, Provinsi) dan halaman "Pengaturan" (Nama Desa, Kepala Desa) agar pengguna dapat menyimpan pengaturan secara bebas tanpa hambatan validasi.

## [1.6.12] - 2026-07-03

### Changed
- **Pilihan Dusun Wajib (Required)**: Mengubah kolom dropdown pemilihan Dusun pada form import Keluarga dan Penduduk menjadi wajib diisi (`required()`) sebelum mengunggah berkas Excel/CSV guna memastikan seluruh data yang masuk terpetakan ke Dusun dengan benar.

## [1.6.11] - 2026-07-03

### Fixed
- **Perbaikan ArgumentCountError pada Import Keluarga**: Memperbaiki pemanggilan fungsi `findColumnIndex` pada variabel penentu kolom sumber air (`$colWater`) di `ListFamilies.php` agar menyertakan parameter `$header` yang sebelumnya terlewat.

## [1.6.10] - 2026-07-03

### Fixed
- **Keandalan List Bullet & Numbering**: Menambahkan aturan display `list-item` pada `li`, model `outside` pada marker `ol`/`ul`, dan merombak tag `<p>` di dalam list item menjadi `inline` agar penomoran angka/peluru list yang disimpan oleh editor teks Filament muncul secara konsisten 100% di semua browser.

## [1.6.9] - 2026-07-03

### Fixed
- **Penomoran Misi Desa (Numbering)**: Menyediakan style `.prose` kustom di `app.css` untuk menangani list terurut (`<ol>`) dan list biasa (`<ul>`), serta memperbarui fallback data dan seeder agar menggunakan tag `<ol>` untuk penomoran otomatis yang rapi di profil desa.
- **Rendering Sambutan Kepala Desa**: Mengubah tag render `{{ ... }}` menjadi `{!! ... !!}` pada `home.blade.php` untuk menampilkan teks sambutan Kades yang kaya format HTML secara utuh tanpa meloloskan tag HTML mentah (seperti `<p>`).

## [1.6.8] - 2026-07-02

### Changed
- **Peningkatan Keandalan Validasi Berkas**: Memperketat pencocokan header kolom (misal `'101. nama kepala keluarga'`, `'201. jenis bangunan'`, dan `'306. jenis kelamin'`) pada validasi file Keluarga dan Penduduk agar deteksi salah upload bekerja 100% akurat tanpa false-positive akibat kemiripan kata kunci parsial (seperti substring `'nik'`).

## [1.6.7] - 2026-07-02

### Changed
- **Pembersihan Resource Stream**: Menghapus sisa kode pemanggilan `fclose()` pada akhir proses pembacaan file import di `ListCitizens.php` dan `ListFamilies.php` untuk mencegah terjadinya `TypeError` setelah migrasi parser ke PhpSpreadsheet.

## [1.6.6] - 2026-07-02

### Added
- **Deteksi & Proteksi Salah Upload File**: Menambahkan sistem deteksi headers file cerdas pada modul Keluarga dan Penduduk untuk mendeteksi apabila berkas tertukar (misal file Keluarga diunggah di form Penduduk atau sebaliknya). Sistem akan langsung menghentikan proses import dan menampilkan notifikasi kesalahan yang persisten.

## [1.6.5] - 2026-07-02

### Added
- **Pilihan Dusun Sebelum Import**: Menambahkan form dropdown pilihan Dusun (opsional) sebelum mengunggah file Excel/CSV pada modul Keluarga dan Penduduk, yang mana jika dipilih akan secara otomatis menetapkan Dusun tersebut ke seluruh record data yang di-import.

## [1.6.4] - 2026-07-02

### Added
- **Dukungan Import File Excel (.xlsx / .xls)**: Menginstal paket `phpoffice/phpspreadsheet` dan merombak proses import data kependudukan pada `ListCitizens.php` (Penduduk) dan `ListFamilies.php` (Keluarga) agar dapat membaca file Excel secara langsung di samping file CSV.

## [1.6.3] - 2026-07-02

### Changed
- **Perbaikan Namespace Komponen Grid Filament v4**: Memperbaiki rujukan namespace komponen `Grid` dari `Filament\Forms\Components` ke `Filament\Schemas\Components` pada `FamilyForm.php` dan `CitizenForm.php` agar kompatibel dengan sistem layouting Filament v4.

## [1.6.2] - 2026-07-02

### Changed
- **Perbaikan Namespace Komponen Tabs Filament v4**: Memperbaiki rujukan namespace komponen `Tabs` dan `Tab` dari `Filament\Forms\Components` ke `Filament\Schemas\Components` pada `FamilyForm.php` dan `CitizenForm.php` agar kompatibel dengan sistem schema Filament v4.

## [1.6.1] - 2026-07-02

### Changed
- **Penyederhanaan Kolom Footer**: Menghapus kolom **Data & Layanan** dari footer layout utama, lalu menyesuaikan tata letak grid kembali menjadi 5 kolom agar seimbang dengan proporsi lebar: Brand (2), Tautan Cepat (1), dan Kontak Kami (2).

## [1.6.0] - 2026-07-02

### Changed
- **Penyederhanaan Halaman Profil Desa**: Merombak total halaman `/profil` dengan menghapus timeline milestone perjalanan desa, menyatukan seluruh seksi informasi (Sejarah, Visi Misi, Karakteristik Wilayah) menjadi satu alur halaman scrollable berkelanjutan, serta membuang sistem navigasi tab Alpine.js.

## [1.5.9] - 2026-07-02

### Changed
- **Pelebaran Kolom Kontak di Footer**: Mengubah grid layout footer dari 5 menjadi 6 kolom di desktop dan memberikan `col-span-2` pada seksi **Kontak Kami** agar data peta (Google Maps) dan detail alamat tampil lebih lebar dan nyaman dibaca.

## [1.5.8] - 2026-07-02

### Changed
- **Perbaikan Query Pengurutan Aparatur**: Menghapus klausa pengurutan berdasarkan kolom `order` yang tidak terdaftar pada tabel `officials` di `OfficialController.php`, menyelesaikan error QueryException 1054 di halaman `/aparatur`.

## [1.5.7] - 2026-07-02

### Changed
- **Pembaruan Dokumentasi README.md**: Merapikan dokumen panduan instalasi, menyelaraskan instruksi deployment Hostinger hPanel dengan bypass symbolic link, menambahkan dokumentasi fitur data mikro baru, dan merinci langkah troubleshooting hak akses folder.

## [1.5.6] - 2026-07-02

### Changed
- **Penerapan Gambar Fallback Lokal**: Mengubah seluruh placeholder dan fallback gambar di semua modul (Berita Utama, Berita Grid, Kepala Desa, Galeri, dan Publikasi) agar menggunakan berkas gambar lokal `/img/meta.png` sebagai pengganti placeholder eksternal Unsplash maupun placeholder blok ikon abu-abu.
- **Perbaikan Rujukan Publikasi**: Memperbaiki bug rujukan atribut `cover_image` menjadi `cover` pada modul Publikasi di halaman Beranda agar gambar cover yang diunggah dapat tampil.

## [1.5.5] - 2026-07-02

### Changed
- **Pembaruan Parameter URL Unsplash**: Menambahkan parameter format, crop, dan kualitas (`auto=format&fit=crop`) pada URL fallback Unsplash di model `Gallery` dan atribut `onerror` di `home.blade.php` agar server Unsplash tidak menolak permintaan dengan status 404.

## [1.5.4] - 2026-07-02

### Changed
- **Penerapan Placeholder Unsplash untuk Galeri**: Mengubah logika model `Gallery` (`getImageUrlAttribute()`) agar menggunakan fallback gambar pemandangan desa dari Unsplash secara langsung jika berkas gambar kosong atau berupa `gallery_dummy.jpg`, guna mengatasi error 403 loading di server hosting Hostinger hPanel.

## [1.5.3] - 2026-07-02

### Changed
- **Penyimpanan Storage Fisik Langsung**: Mengubah root penyimpanan disk `public` langsung ke direktori `public/storage` di `config/filesystems.php` untuk memotong ketergantungan pada symbolic link.
- **Rute Salin Media Rekursif**: Memperbarui rute `/init-link` di `routes/web.php` untuk melakukan penyalinan folder secara rekursif dari `storage/app/public` ke `public/storage` sebagai pengganti fungsi `symlink()` PHP yang diblokir oleh hosting.

## [1.5.2] - 2026-07-02

### Added
- **Rute Inisialisasi Link**: Menambahkan rute `/init-link` untuk memicu fungsi `symlink()` PHP secara programatis guna memintas pemblokiran fungsi `exec()` shell command oleh hosting.

## [1.5.1] - 2026-07-02

### Changed
- **Pembersihan Dashboard Admin**: Menghapus widget kependudukan & pintas cepat kustom dari dashboard admin, mengembalikannya ke template bawaan Filament (`AccountWidget` dan `FilamentInfoWidget`) sesuai permintaan penyederhanaan.
- **Reorganisasi Menu Navigasi**: Memindahkan tautan submenu **Dokumen** dari kategori dropdown **Informasi** ke dalam kategori dropdown **Data** di navbar desktop serta menu drawer mobile agar pengelompokan menu data/unduhan lebih konsisten.
- **Optimasi Watch Vite**: Menyesuaikan parameter watch di `vite.config.js` dengan mematikan polling dan menetapkan ambang stabilitas demi mencegah reload loop tanpa akhir saat mendeteksi perubahan file blade.

## [1.5.0] - 2026-07-02

### Added
- **Dashboard Admin Kustom**: Menambahkan `StatsOverviewWidget` (Total Penduduk, Keluarga, Dusun) dan `QuickActionsWidget` (pintasan Import CSV & Pengaturan) pada halaman dashboard panel admin Filament.

### Changed
- **Perombakan Total Halaman Publik**: Mendesain ulang seluruh 12 halaman publik website dengan tema terang modern bersih, aksen emerald green premium, efek hover, dan mikro-animasi yang konsisten:
  - **Layout Global**: Header navbar kini mendukung efek *glassmorphism blur* saat halaman di-scroll, menu aktif dengan *sliding underline* animasi, dan hamburger mobile dengan rotasi 90°.
  - **Footer**: Diperbarui menjadi multi-kolom (5 kolom: Brand, Tautan Cepat, Data & Layanan, Kontak + peta mini embed Google Maps berwarna desaturasi).
  - **Beranda (`/`)**: Disusun ulang menjadi 6 seksi grid modular premium: Hero fullscreen, Stat Cards floating, Sambutan Kades, Data & APBDes berdampingan, Berita & Pengumuman, Galeri & Publikasi.
  - **Berita (`/berita`)**: Grid 3 kolom, featured post sebagai card hero besar, sidebar kategori.
  - **Detail Berita (`/berita/{slug}`)**: Layout artikel dengan hero featured image blur, prose styling, tombol berbagi (FB, WA, X, Salin Link).
  - **Pengumuman (`/pengumuman`)**: Timeline vertikal dengan accordion Alpine.js expand/collapse per item.
  - **Galeri (`/galeri`)**: Masonry grid dengan filter Foto/Video Alpine.js, badge YouTube merah untuk konten video.
  - **Dokumen (`/dokumen`)**: List card horizontal dengan ikon dinamis per tipe file (PDF/DOC/XLS/PPT/ZIP) dan badge warna.
  - **Publikasi (`/publikasi`)**: Grid 4 kolom dengan cover image aspect 3:4, badge tahun & tipe warna dinamis.
  - **Statistik (`/statistik`)**: Navigasi tab Alpine.js per kategori, Big Stats Card di atas setiap grafik, layout 2 kolom chart.
  - **APBDes (`/apbdes`)**: Summary card 3 kolom, progress bar realisasi per pos, accordion detail per kategori, ring SVG persentase, badge status otomatis.
  - **Profil (`/profil`)**: Tiga tab Alpine.js (Sejarah, Visi Misi, Karakteristik Wilayah) dengan timeline vertikal milestone sejarah.
  - **Aparatur Desa (`/aparatur`)**: Grid kartu 4 kolom, foto circular dengan ring emerald on-hover, badge jabatan.
  - **Layanan (`/layanan`)**: Grid kartu layanan dengan persyaratan collapsible Alpine.js dan tombol ajukan.
  - **Kontak (`/kontak`)**: Split layout info kontak + embed peta Google Maps, tombol WA auto-konversi nomor, ikon sosmed branded.
- **Konvensi URL**: Mengubah route `/pemerintahan` menjadi `/aparatur` agar selaras dengan label menu "Aparatur Desa". Semua referensi di navbar, footer, dan breadcrumb diperbarui secara menyeluruh.

## [1.4.0] - 2026-07-01

### Added
- **Skema & Model Keluarga (Family)**: Menambahkan tabel `families` dan model `Family` untuk menampung data kuesioner profil keluarga (karakteristik bangunan, sanitasi, listrik, dokumentasi foto rumah, serta aset kepemilikan motor/mobil/tanah/dll).
- **Filament FamilyResource**: Menyediakan panel admin khusus Keluarga dengan form multi-tab yang membagi input data sesuai kelompok kuesioner.
- **Import CSV Google Form Kependudukan Mikro**: Menambahkan aksi header "Import CSV GForm" pada halaman list Keluarga dan list Penduduk. Aksi ini secara cerdas mencocokkan kolom pertanyaan Google Form, mem-parsing koordinat RT/RW, dan merelasikan data warga individu ke keluarga secara otomatis.

### Changed
- **Overhaul Model & Form Penduduk (Citizen)**: Memperluas tabel `citizens` dengan 40+ kolom baru (status keberadaan, detail pendapatan bulanan, jenis disabilitas, dan 17 jenis penyakit kronis) serta mendesain ulang form warganya dengan tata letak multi-tab.
- **Otomatisasi Grafik Statistik (/statistik)**: Menghubungkan visualisasi data di `/statistik` agar langsung dihitung secara real-time dari data mikro warga dan keluarga ketika database terisi (jumlah penduduk per gender, grafik jenjang pendidikan, grafik jenis pekerjaan, dan jumlah keluarga prasejahtera/penerima bansos).
- **Sinkronisasi legacy pendidikan**: Menambahkan model boot lifecycle di `Citizen.php` untuk otomatis mensinkronkan kolom `education` dan `education_level`.
- **Pembersihan Data Statistik**: Memangkas kategori statistik lama yang tidak terdapat dalam kuesioner Excel (seperti stunting dan UMKM) serta menambahkan kategori baru hasil kuesioner (seperti disabilitas, penyakit kronis, kepemilikan rumah, dan bantuan sosial) pada database seeder (`DefaultDataSeeder.php`) dan pengontrol statistik.
- **Penyederhanaan Menu Admin**: Menghapus resource Filament manual kustom (`StatisticCategoryResource`, `StatisticIndicatorResource`, dan `StatisticDataResource`) dari panel admin karena perhitungan statistik kini telah terotomatisasi penuh secara real-time dari data warga dan keluarga.
- **Sistem Auto-Slug Otomatis**: Membuat trait `HasSlug` untuk mengotomatisasi pembuatan slug dari field `title` atau `name` saat model disimpan, serta menghapus seluruh kolom input `slug` dari 9 form admin Filament agar penginputan lebih praktis.
- **Dinamisasi Galeri (Foto & Video)**: Menambahkan kolom `type` pada galeri. Di halaman admin, form input galeri sekarang adaptif: menampilkan unggahan file gambar jika memilih tipe 'Foto', atau kolom tautan YouTube jika memilih tipe 'Video'. Halaman publik (`/galeri`) secara otomatis memuat thumbnail video dari YouTube jika admin mengunggah video tanpa gambar cover.
- **Pemisahan Modul Profil & Sejarah**: Membuat halaman kustom baru `ManageProfile` (`Profil & Sejarah`) di bawah grup baru `Profil Desa` di sidebar, serta menghapus tab tersebut dari halaman Pengaturan Aplikasi agar navigasi lebih terfokus.
- **Penyusunan Ulang Navigasi Sidebar**: Merestrukturisasi kelompok menu admin menjadi 6 grup logis (Kependudukan, Profil Desa, Informasi, Keuangan & Data, Master, Sistem) serta menyelaraskan urutan sortasi (*navigationSort*) masing-masing menu agar antarmuka admin terasa premium dan intuitif.
- **Pembaruan Lokasi Wilayah Dusun & Karakteristik**: Memindahkan menu `Wilayah Dusun` ke grup `Master` (urutan 5), serta memindahkan form pengaturan `Karakteristik & Wilayah` dari Pengaturan Aplikasi ke dalam tab halaman `Profil & Sejarah` di bawah grup `Profil Desa`.
- **Penghapusan Modul Metadata**: Menghapus modul `MetadataResource` dari panel admin Filament sesuai permintaan penyederhanaan data.
- **Pembersihan Cache & Auto-Publish**: Menambahkan pembersihan cache otomatis di beranda (seperti `home_posts`, `home_announcements`, dll.) pada event saving/deleted model agar postingan baru langsung tayang tanpa menunggu 1 jam. Juga mengotomatiskan pengisian `published_at` ke waktu sekarang (`now()`) jika admin mengosongkannya, agar berita yang baru dibuat langsung tampil di halaman publik.
- **Penyelarasan Menu Halaman Publik & Admin**: Mengubah label menu "Perangkat" di halaman publik (navbar & halaman tim) menjadi "Aparatur Desa" agar konsisten dengan admin, serta menyederhanakan nama grup navigasi admin "Keuangan & Data" menjadi "Data" agar selaras dengan menu dropdown di halaman publik.

## [1.3.0] - 2026-07-01

### Added
- **Modul Layanan (Services)**: Membuat tabel `services`, model `Service`, dan Filament `ServiceResource` untuk mengelola layanan masyarakat secara dinamis dari admin panel.
- **Seeder Layanan Default**: Menginisialisasi 6 layanan dasar (KK, KTP, Akta, Buku Nikah, Domisili, SKTM) lengkap dengan detail persyaratan dalam `DefaultDataSeeder.php`.
- **Galeri Video (YouTube Embed)**: Menambahkan kolom `youtube_url` pada tabel `galleries`, model `Gallery`, dan `GalleryForm.php` admin untuk mendukung video di galeri desa.
- **Modul Wilayah Dusun**: Membuat tabel `dusuns`, model `Dusun`, dan Filament `DusunResource` di bawah menu Master untuk mengelola pembagian wilayah dusun dan nama kepala dusun.
- **Fitur Import CSV Data Statistik**: Menyediakan tombol header "Import CSV" di halaman data statistik admin (`ListStatisticData.php`) untuk memproses unggahan file CSV (hasil Google Forms/Excel) ke dalam database secara otomatis (mendukung deteksi kolom dinamis bilingual).

### Changed
- **Pembaruan Halaman Layanan**: Menghubungkan halaman `/layanan` ke database, meloop data layanan, dan membuat modal overlay interaktif dengan AlpineJS untuk menampilkan persyaratan secara instan.
- **Pengembangan Pengaturan Desa**: Menambahkan tab baru "Profil & Sejarah" dan "Media Sosial" di `ManageSettings.php` untuk mengelola data profil desa dan tautan media sosial langsung dari admin.
- **Integrasi Peta & Medsos**: Menghubungkan data koordinat peta dan tautan medsos di tata letak global (`layouts/app.blade.php`, `pages/kontak.blade.php`, dan peta beranda) agar terintegrasi dinamis dengan pengaturan backend.
- **Halaman Galeri dengan Pemutar YouTube**: Mendeteksi tautan YouTube di halaman depan (`/galeri`) untuk menampilkan tombol "Play Video" secara visual dan merender *iframe* YouTube langsung di dalam modal lightbox saat diperbesar.
- **Relasi Penduduk per Dusun**: Menghubungkan model `Citizen` dengan `Dusun` (relasi `belongsTo`), menambahkan dropdown pilihan Dusun di formulir warga admin (`CitizenForm.php`), menampilkan asal Dusun di tabel list warga, serta menghitung jumlah dusun secara dinamis pada statistik beranda.
- **Pewarnaan Grafik Dinamis**: Menerapkan generator palet warna dinamis (10 warna premium) pada grafik data statistik (`statistics/index.blade.php`) dan diagram lingkaran anggaran belanja (`home.blade.php`) agar setiap kategori/indikator memiliki warna unik meskipun jumlah datanya bertambah.
- **Format dan Unduhan Open Data**: Memperbaiki pencarian dataset di `/dataset` agar dinamis menyaring berdasarkan kata kunci, serta menyelaraskan tampilan format dokumen menjadi tombol unduh mandiri dinamis untuk CSV, XLSX, dan PDF sesuai dengan file yang diunggah di admin panel.

## [1.2.0] - 2026-07-01

### Added
- **DefaultDataSeeder**: Konsolidasi seluruh data dasar struktural (peran/role, pengguna super admin default `kalamangna`, data kunci pengaturan, serta kategori & indikator statistik dasar) ke dalam satu seeder mandiri.
- **Konfigurasi Zona Waktu WITA**: Menetapkan default zona waktu ke `Asia/Makassar` (WITA) baik di berkas konfigurasi `config/app.php` maupun berkas `.env` / `.env.example`.

### Changed
- **Penyederhanaan Seeder**: Menyederhanakan `DatabaseSeeder` agar hanya memanggil `DefaultDataSeeder` dan secara opsional memanggil `SampleDataSeeder` jika variabel lingkungan `SEED_SAMPLE_DATA` bernilai `true`.
- **Relokasi Data Nilai Statistik Sampel**: Memindahkan data angka historis/statistik demo dari seeder utama ke dalam `SampleDataSeeder` agar database bersih pada instalasi produksi.
- **Pembaruan Instruksi GEMINI.md**: Menyesuaikan judul proyek menjadi "Website Desa Cantik (Cinta Statistik)" beserta tumpukan teknologi (Laravel 12, Filament v4, Tailwind v4).
- **Keamanan Booting AppServiceProvider**: Membungkus pengecekan tabel `settings` dalam blok `try-catch` agar tidak merusak perintah CLI/Composer (`composer install`, `php artisan`) saat koneksi database belum dikonfigurasi.

### Removed
- **Redundansi Konfigurasi .env**: Menghapus variabel lingkungan kredensial admin dan identitas desa dari berkas `.env` dan `.env.example` karena telah dikelola dengan aman di dalam seeder dasar.
- **Berkas Seeder Usang**: Menghapus `RolesAndPermissionsSeeder.php`, `SettingSeeder.php`, dan `StatisticDataSeeder.php` karena fungsinya telah digantikan sepenuhnya oleh `DefaultDataSeeder.php`.

## [1.1.0] - 2026-06-05

### Added
- **Tompobulu Pilot Project**: Integrasi *seeder* khusus berisi data struktur asli profil pemerintahan Desa Tompobulu, Bulupoddo, Sinjai (Dipimpin Asri S.).
- **Pengaturan (Settings) Mutakhir**: Merombak Model CRUD konvensional menjadi *Custom Filament Page* yang menggunakan pola Tab Menu serta mengunci akses penambahan dan penghapusan kata kunci untuk menghindari kerusakan sistem (*Immutable Keys*).

### Changed
- **UX Bahasa Indonesia Admin Panel**: Menerjemahkan dan menyederhanakan secara massal (30+ *file*) seluruh nama kolom dan isian formulir di Panel Admin (Filament) dari bahasa Inggris ke bahasa Indonesia yang ringkas dan padat.
- **Struktur Pejabat (Officials)**: Menghapus kolom `nip`, `nik`, `period_start`, dan `period_end` untuk mengakomodir regulasi Perangkat Desa Non-ASN.
- **Kompatibilitas Filament v4**: Migrasi arsitektur deklarasi komponen (dari kelas `Form` ke `Schema`, dan `->schema()` ke `->components()`) untuk kompatibilitas penuh dengan versi Filament terbaru.

### Removed
- **Master Data Redundan**: Memusnahkan tabel `villages` dan `districts` mengingat aplikasi telah mengadopsi model *deployment single-tenant* per Git *repository*.
- **Sample Data Kedaluwarsa**: Menonaktifkan `SampleDataSeeder` lama yang sudah tidak relevan dengan struktur tabel terbaru.

## [1.0.0] - 2024-06-04

### Added
- **Arsitektur Utama**: Inisialisasi Laravel 11 dengan Filament Admin 4.
- **Frontend Modern**: Desain portal berbasis Tailwind CSS 4 dengan sistem desain Emerald & Sky yang elegan.
- **Homepage Dinamis**:
    - Hero section dengan tagline "Desa Cantik" dan visualisasi data utama.
    - Statistik Utama: Penduduk, Dusun, UMKM, dan Luas Wilayah (terintegrasi database).
    - Dashboard Preview: Grafik distribusi pekerjaan dan pendidikan (Chart.js).
    - Transparansi APBDes: Kartu ringkasan anggaran dan grafik alokasi belanja.
    - Peta Interaktif: Integrasi Leaflet.js dengan koordinat dinamis dari pengaturan desa.
    - Galeri Kegiatan: Layout Masonry yang dinamis.
- **Halaman Pemerintahan**: Profil pejabat desa dengan desain kartu modern.
- **Portal Berita**: Layout "1 Featured + 6 Recent" dengan fitur kategori dan pencarian.
- **Dashboard Statistik**: Halaman pusat data lengkap dengan visualisasi tren kependudukan dan sosial.
- **Open Data & Publikasi**: Katalog dataset dan dokumen digital (PDF) yang siap unduh.
- **Backend Admin**: Resource Filament lengkap untuk mengelola semua konten frontend.

### Changed
- **Ikonografi Global**: Migrasi dari Heroicons ke FontAwesome 6 Pro untuk tampilan yang lebih premium dan variatif.
- **SEO & Social Sharing**: Meta tags dinamis pada layout utama untuk optimasi pratinjau link di media sosial.
- **Paginasi**: Kustomisasi tampilan paginasi Laravel agar selaras dengan desain Tailwind UI aplikasi.

### Optimized
- **Performa**: Implementasi mechanism *Query Caching* pada HomeController untuk meningkatkan kecepatan akses halaman depan.
- **Dinamisasi Konten**: Seluruh teks sambutan, judul, dan koordinat peta kini ditarik dari tabel `Settings`.
- **Database**: Migrasi konfigurasi dari SQLite ke MySQL untuk kesiapan deployment produksi.

---
*Dikembangkan dengan ❤️ untuk Program Desa Cantik BPS.*

## [1.31.8] - 2026-11-26

### Perbaikan
- Memperbaiki logika TTE: membuat field inti (`nik`, `name`, `service_id`, `status`) tidak dapat diubah setelah surat ditandatangani.
- Mencegah penghapusan permohonan yang sudah ditandatangani; menambah peringatan bulk‑delete bila ada surat TTE yang ditandatangani.
- Menangani status `revoked` sehingga tidak ter‑overwrite saat membuat draf; token verifikasi hanya diganti ketika re‑sign berhasil.
- Menyinkronkan identitas pemohon pada rendering PDF sehingga nama dan NIK tercermin setelah perubahan admin.
- Memformat semua field tipe `date` pada PDF dengan format “d F Y”.
- Menyembunyikan tombol “Lihat/Unduh Surat TTE” pada surat yang dibatalkan.
- Validasi NIK pada formulir admin dengan aturan `digits:16` dan `inputmode="numeric"`.
