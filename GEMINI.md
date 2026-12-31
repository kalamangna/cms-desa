# GEMINI.md

This file provides guidance to Gemini (or any AI Agent) when working with code in this repository.

## Project Overview

A multi-tenant-style village government CMS ("Portal Resmi Website Desa"). Each deployment serves one village (`desa`) and combines a public-facing informational site with a Filament admin panel for content and micro-population data management (Regsosek/SDGs Desa). A single codebase is deployed per-village on shared hosting (Hostinger/cPanel).

**Stack:** Laravel 12 (PHP 8.2+), Filament v4 admin, Tailwind CSS v4 + Vite, Alpine.js / ApexCharts / Leaflet.js on the frontend, Spatie Permission (RBAC via filament-shield), Spatie Backup with dual local + Google Drive storage.

## Commands

```bash
composer dev          # Run server + queue + logs (pail) + vite concurrently (primary dev command)
composer test         # Clears config then runs the full PHPUnit suite
composer setup        # First-time: install deps, generate key, migrate, build assets

php artisan test --filter=StatisticDashboardTest   # Run a single test class
php artisan test tests/Feature/SEOTest.php          # Run a single test file
php artisan migrate:fresh --seed                    # Reset DB with seed data

npm run dev           # Vite dev server only
npm run build         # Compile production assets (run before committing frontend changes)
./vendor/bin/pint     # Laravel Pint code formatter
```

Tests run against an in-memory SQLite DB (see `phpunit.xml`), so you do not need a local DB for the suite.

## Architecture

### Project structure & module organization
- Application code lives in `app/` (models, controllers, services, policies, and Filament admin resources); routes are in `routes/`; configuration is in `config/`; database migrations, factories, and seeders are in `database/`.
- Blade views and frontend assets live in `resources/`, with Vite output in `public/`.
- Automated tests are under `tests/Feature` (HTTP/integration behavior) and `tests/Unit` (isolated logic), named with a `Test.php` suffix. Keep new code in the matching Laravel namespace and layer.

### Two-surface application
- **Public site** (`routes/web.php` → `app/Http/Controllers/*`): thin controllers rendering Blade views. Indonesian URL slugs (`/berita`, `/pengumuman`, `/apbdes`, `/peta`, `/layanan`). SEO routes (`/sitemap.xml`, `/robots.txt`) via `SitemapController`. `/init` is a super-admin-only route that physically copies `storage/app/public` into `public/storage` as a workaround for shared hosts where `symlink()` is disabled.
- **Admin panel** (`app/Filament/`): the `admin` panel (`AdminPanelProvider`) auto-discovers Resources/Pages/Widgets. Navigation uses fixed groups: Kependudukan, Profil, Informasi, Transparansi, Layanan, Peta, Master, Sistem.

### Global request pipeline
`bootstrap/app.php` appends three custom middleware to the `web` group for every response: `SecurityHeaders`, `TrackVisitor` (visitor logging → `VisitorLog`), and `MinifyHtml`. The exception handler sends production errors (excluding 404/validation/auth) to Telegram via `SystemMonitorNotification`.

### AppServiceProvider is the wiring hub
`app/Providers/AppServiceProvider.php::boot()` wires cross-cutting setup. Read it before changing global behavior:
- **Settings → global view data:** loads all `Setting` key/value rows once, decodes JSON-array values, and shares them with every view as `$site_settings`. Uses `village_name` as the backup filename prefix. Shares `$visitor_stats` globally.
- **Home cache invalidation:** a `$clearHomeCache` closure forgets ~20 `home_*` cache keys on `saved`/`deleted` for Post, Announcement, Official, StatisticData, BudgetRealization, Publication, Gallery, Dusun, Citizen, Family. **If you add caching to the home/profil pages, register invalidation here.**
- **Audit + Telegram listeners:** Login/Logout/Failed auth and User/Setting mutations emit `AuditLog` rows and Telegram alerts (skips super_admin actions to reduce noise).
- **Google Drive driver:** registers the `google` storage disk (wraps `masbug/flysystem-google-drive-ext` via `App\Services\GoogleDriveAdapterWrapper`).
- **Global Filament tweak:** forces all `Select` components to `->native(false)`.

### Data model
Population hierarchy: `Dusun` → `Family` → `Citizen`. Statistics are a separate configurable system: `StatisticCategory` → `StatisticIndicator` → `StatisticData`, aggregated through `App\Services\StatisticService`. Content models (Post, Announcement, Gallery, etc.) plus transparency (BudgetCategory/BudgetRealization for APBDes, Document, Dataset, Publication) and services (Service, ServiceRequest with ticket tracking, Complaint, GuestBook).

### Shared model traits (`app/Traits/`)
- **`HasSlug`** auto-generates a unique slug from `title` or `name` on save and dedupes against soft-deleted rows with `withTrashed()`. Use this trait instead of hand-rolling slug logic.
- **`Auditable`** hooks create/update/delete to write `AuditLog` entries.

### Scheduling & queue (`routes/console.php`)
Scheduled via `schedule:run` (one cron per village, every minute). Notably, `queue:work --stop-when-empty` runs every minute `withoutOverlapping()` because shared hosts have no Supervisor daemon. Backups run daily (clean 01:00, run 02:00); old statistic data is pruned yearly. There is also a custom `app:compress-post-images` command (GD-based, compresses post images >300KB and reconciles a legacy `photo`→`featured_image` column rename).

## Development Standards

### Quality principles
Prioritize **quality** (security, stability, readability, performance) over speed. Write simple, secure, consistent, maintainable code. Follow PSR standards for PHP, SOLID principles, and Clean Code practices.

### Code modification protocol
- **Analyze first:** understand context before editing. Make minimal changes. Ask if uncertain.
- **Formatting & naming:** follow PSR-4 namespaces, `.editorconfig` (UTF-8, LF endings, final newline, four spaces, two for YAML), `StudlyCase` classes, `camelCase` methods/variables, and `snake_case` database columns.
- **Type safety:** use type hints and return types consistently.
- **Separation of concerns:** keep business logic out of Controllers. Delegate work to Services and Models.
- **Frontend:** build reusable components. Never execute queries directly from Blade views. All data retrieval happens in Controllers or Services.
- **Performance:** avoid N+1 queries (use eager loading), unnecessary loops, and missing cache/index opportunities. Check `composer dev` logs (Pail) for query performance during development.
- **Testing:** write or update tests (`tests/Unit` or `tests/Feature` with `*Test.php` suffix) for every feature addition or bug fix. Run the full test suite only when explicitly asked to `push` (or when requested directly by the user), not after every individual edit or stage.

### Security requirements
- **Input validation:** whitelist approach. Never trust raw client data. Use Laravel's validation rules and Form Requests.
- **Secrets & citizen data:** never commit `.env`, credentials, deployment secrets, or real citizen data; document required keys in `.env.example` with safe placeholders.
- **File uploads:** strict MIME type and extension validation, randomize filenames, reject executable extensions. See existing `ImageHelper` for the pattern.
- **Path traversal:** never allow `../` in file path operations. Validate and sanitize all filesystem operations.
- **SQL injection:** Eloquent ORM parameterizes queries. Avoid raw queries; if you need `DB::raw()`, use parameter binding.
- **Stack traces:** production mode hides them via `APP_DEBUG=false` and the exception handler.

### Hard prohibitions
Do **not** modify these without explicit instruction:
- `.env` (secrets/config)
- `vendor/`, `node_modules/` (dependencies)
- Already-executed migrations (create new ones instead)
- `composer.json` / `package.json` (dependency manifests)

### Pre-push checklist (only when explicitly asked to push)
1. **Format Code (Optional)**: Do NOT run `./vendor/bin/pint` before `push`/`deploy` unless explicitly requested by the user.
2. **Compile CSS**: If CSS/Tailwind classes changed, run `npm run build` exactly once. (Do NOT run build repeatedly during the `npm run dev` coding phase). Skip this if no CSS changes.
3. **Run Tests (Optional)**: Do NOT run `composer test` / `vendor/bin/phpunit` before `push`/`deploy` unless explicitly requested by the user.
4. **Documentation**: Update `CHANGELOG.md` (Keep a Changelog format, in Indonesian), sync `'version'` in `config/app.php`, and update `README.md` (if config changed).
   - **Versioning Guidelines (SemVer `MAJOR.MINOR.PATCH`)**:
     - **PATCH (`+1`)**: Bug fix, perapian UI kecil, penyesuaian teks/label, optimasi minor.
     - **MINOR (`+1, patch reset ke 0`)**: Penambahan modul/fitur baru, migrasi/tabel baru, standarisasi data besar, atau jika patch telah mencapai batas wajar (~20-30).
     - **MAJOR (`+1, minor & patch reset ke 0`)**: *Breaking changes* atau perombakan arsitektur besar.
5. **Deploy**: `git commit` and `git push`.

### Language & format conventions
- **Code identifiers** (classes, methods, variables, DB tables): **English** only
- **Comments, commit messages, CHANGELOG**: **Indonesian** only
- **Commit messages:** Conventional Commits in Indonesian (`Fitur:`, `Perbaikan:`, `Dokumentasi:`, `Perombakan:`)

### UI/Frontend (Tailwind CSS, see DESIGN.md for full spec)
- **Mobile-first:** start with base utilities, add breakpoints (`sm:`, `md:`, `lg:`) for larger screens
- **Theme colors:** use `bg-primary`, `text-primary`; avoid hardcoded hex colors like `bg-[#1abc9c]`
- **Spacing:** use Tailwind's scale (`p-4`, `gap-6`); avoid arbitrary values like `p-[17px]`
- **Dark mode:** support `dark:` variants on every visual element
- **Chart colors:** exception. Use **fixed static palettes** (e.g., `emerald` for dataset A, `sky` for B) so data identity survives theme changes
- **Brand/social colors:** exception. Use **official brand colors** (e.g., Facebook blue, YouTube red) for instant recognition

### RBAC
Two effective roles:
- `super_admin` (developer): has backup panel access, can use `/init`, sees fewer Telegram alerts
- `admin_desa` (village operator): normal admin panel access

Gate sensitive operations on `auth()->user()?->hasRole('super_admin')`.
