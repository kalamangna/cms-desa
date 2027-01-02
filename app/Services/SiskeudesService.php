<?php

namespace App\Services;

use App\Exceptions\SiskeudesException;
use App\Models\BudgetCategory;
use App\Models\BudgetRealization;
use App\Models\Setting;
use App\Support\VillageProfileData;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SiskeudesService
{
    public const SUPPORTED_YEARS = [2024, 2025, 2026, 2027];

    private const MAX_RINCIAN_PAGES = 50;

    private const MAX_BKU_PAGES = 100;

    private const BELANJA_GROUP_TITLES = [
        '5.1.' => 'Belanja Pegawai',
        '5.2.' => 'Belanja Barang dan Jasa',
        '5.3.' => 'Belanja Modal',
        '5.4.' => 'Belanja Tak Terduga',
    ];

    /**
     * Periksa apakah URL dan API Key Siskeudes sudah dikonfigurasi.
     */
    public function isConfigured(): bool
    {
        $baseUrl = trim((string) config('services.siskeudes.base_url'));
        $apiKey = trim((string) config('services.siskeudes.api_key'));

        return $baseUrl !== '' && $apiKey !== '';
    }

    /**
     * Ambil kode desa Siskeudes dari .env (SISKEUDES_KD_DESA) atau fallback statis village_profiles.json.
     */
    public function resolveKdDesa(): string
    {
        $configured = trim((string) config('services.siskeudes.kd_desa'));
        if ($configured !== '') {
            return $configured;
        }

        try {
            $district = Setting::where('key', 'district_name')->value('value');
            $village = Setting::where('key', 'village_name')->value('value');
            $adm4 = (string) (VillageProfileData::find($district, $village)['adm4_code'] ?? '');

            return preg_match('/^73\.07\.(\d{2}\.\d{4})$/', $adm4, $m) ? $m[1].'.' : '';
        } catch (Throwable) {
            return '';
        }
    }

    /**
     * Periksa koneksi dan profil desa pada API Siskeudes berdasarkan kode desa.
     *
     * @return array{kd_desa: string, nama_desa: string, nama_kecamatan: string, status_idm: string}
     */
    public function checkVillage(string $kdDesa, ?int $year = null): array
    {
        $cleanKdDesa = trim($kdDesa);
        if ($cleanKdDesa === '') {
            throw new SiskeudesException('Kode desa Siskeudes wajib diisi.');
        }

        $targetYear = $year ?? (int) date('Y');
        $payload = $this->request('/api/v1/desa/'.rawurlencode($cleanKdDesa), [
            'tahun' => (string) $targetYear,
        ]);

        $data = $payload['data'] ?? null;
        if (! is_array($data) || $data === []) {
            throw new SiskeudesException('Data profil desa tidak ditemukan pada respons Siskeudes.');
        }

        // Beberapa endpoint mengembalikan list dengan satu item atau langsung objek asosiatif
        $village = isset($data[0]) && is_array($data[0]) ? $data[0] : $data;

        return [
            'kd_desa' => (string) ($village['Kd_Desa'] ?? $cleanKdDesa),
            'nama_desa' => (string) ($village['Nama_Desa'] ?? '-'),
            'nama_kecamatan' => (string) ($village['Nama_Kecamatan'] ?? '-'),
            'status_idm' => (string) ($village['Status_IDM'] ?? '-'),
        ];
    }

    /**
     * Sinkronkan data APBDes desa untuk satu tahun anggaran dari Siskeudes API.
     *
     * @return array{year: int, kd_desa: string, synced_count: int, deleted_count: int, synced_at: string}
     */
    public function syncVillageYear(string $kdDesa, int $year): array
    {
        $cleanKdDesa = trim($kdDesa);
        if ($cleanKdDesa === '') {
            throw new SiskeudesException('Kode desa Siskeudes wajib diisi.');
        }

        if ($year < 2020 || $year > 2100) {
            throw new SiskeudesException('Tahun anggaran tidak valid.');
        }

        if (! $this->isConfigured()) {
            throw new SiskeudesException('Konfigurasi API Siskeudes belum lengkap di berkas lingkungan.');
        }

        $rincianRows = $this->fetchPaginated('/api/v1/apbdes/rincian', [
            'tahun' => (string) $year,
            'kd_desa' => $cleanKdDesa,
        ], self::MAX_RINCIAN_PAGES);

        $bkuRows = $this->fetchPaginated('/api/v1/transaksi/bku', [
            'tahun' => (string) $year,
            'kd_desa' => $cleanKdDesa,
        ], self::MAX_BKU_PAGES);

        $aggregated = $this->aggregateRows($rincianRows, $bkuRows);

        return $this->persistAggregatedData($cleanKdDesa, $year, $aggregated);
    }

    /**
     * Ambil seluruh halaman dari endpoint Siskeudes yang berpaginasi.
     *
     * @param  array<string, string>  $query
     * @return array<int, array<string, mixed>>
     */
    protected function fetchPaginated(string $path, array $query, int $maxPages): array
    {
        $allRows = [];
        $page = 1;

        do {
            $payload = $this->request($path, array_merge($query, [
                'page' => $page,
                'per_page' => 200,
            ]));

            $rows = $payload['data'] ?? [];
            if (is_array($rows)) {
                foreach ($rows as $row) {
                    if (is_array($row)) {
                        $allRows[] = $row;
                    }
                }
            }

            $meta = is_array($payload['meta'] ?? null) ? $payload['meta'] : [];
            $totalPage = max(1, (int) ($meta['total_page'] ?? 1));
            $page++;
        } while ($page <= $totalPage && $page <= $maxPages);

        return $allRows;
    }

    /**
     * Agregasikan rincian anggaran dan mutasi BKU ke pos APBDes sesuai Opsi A.
     *
     * @param  array<int, array<string, mixed>>  $rincianRows
     * @param  array<int, array<string, mixed>>  $bkuRows
     * @return array<string, array{category_slug: string, category_name: string, external_code: string, title: string, budget_amount: float, realization_amount: float}>
     */
    protected function aggregateRows(array $rincianRows, array $bkuRows): array
    {
        $items = [];

        foreach ($rincianRows as $row) {
            $code = trim((string) ($row['Kd_Rincian'] ?? ''));
            $meta = $this->resolveAccountMeta($code, (string) ($row['nama_rekening'] ?? ''));
            if ($meta === null) {
                continue;
            }

            $key = $meta['external_code'];
            if (! isset($items[$key])) {
                $items[$key] = [
                    'category_slug' => $meta['category_slug'],
                    'category_name' => $meta['category_name'],
                    'external_code' => $key,
                    'title' => $meta['title'],
                    'budget_amount' => 0.0,
                    'realization_amount' => 0.0,
                ];
            }

            $items[$key]['budget_amount'] += (float) ($row['anggaran_akhir'] ?? 0);
        }

        foreach ($bkuRows as $row) {
            $code = trim((string) ($row['Kd_Rincian'] ?? ''));
            $meta = $this->resolveAccountMeta($code, (string) ($row['nama_rekening'] ?? ''));
            if ($meta === null) {
                continue;
            }

            $key = $meta['external_code'];
            if (! isset($items[$key])) {
                $items[$key] = [
                    'category_slug' => $meta['category_slug'],
                    'category_name' => $meta['category_name'],
                    'external_code' => $key,
                    'title' => $meta['title'],
                    'budget_amount' => 0.0,
                    'realization_amount' => 0.0,
                ];
            }

            $debet = (float) ($row['debet'] ?? 0);
            $kredit = (float) ($row['kredit'] ?? 0);
            $items[$key]['realization_amount'] += $meta['is_credit_normal']
                ? ($kredit - $debet)
                : ($debet - $kredit);
        }

        $filtered = [];
        foreach ($items as $key => $item) {
            $budget = round(max(0.0, $item['budget_amount']), 2);
            $realization = round(max(0.0, $item['realization_amount']), 2);

            if ($budget <= 0 && $realization <= 0) {
                continue;
            }

            $item['budget_amount'] = $budget;
            $item['realization_amount'] = $realization;
            $filtered[$key] = $item;
        }

        ksort($filtered);

        return $filtered;
    }

    /**
     * Petakan kode rekening Siskeudes ke kategori lokal dan kunci agregasi Opsi A.
     *
     * @return array{category_slug: string, category_name: string, external_code: string, title: string, is_credit_normal: bool}|null
     */
    protected function resolveAccountMeta(string $code, string $accountName): ?array
    {
        if ($code === '') {
            return null;
        }

        $cleanName = trim($accountName);

        if (str_starts_with($code, '4.')) {
            return [
                'category_slug' => 'pendapatan',
                'category_name' => 'Pendapatan',
                'external_code' => $code,
                'title' => $cleanName !== '' ? $cleanName : 'Pendapatan Lainnya',
                'is_credit_normal' => true,
            ];
        }

        if (str_starts_with($code, '5.')) {
            $groupCode = $this->extractTwoSegmentPrefix($code);
            $groupTitle = self::BELANJA_GROUP_TITLES[$groupCode] ?? 'Belanja Lainnya';

            return [
                'category_slug' => 'belanja',
                'category_name' => 'Belanja',
                'external_code' => array_key_exists($groupCode, self::BELANJA_GROUP_TITLES) ? $groupCode : '5.9.',
                'title' => $groupTitle,
                'is_credit_normal' => false,
            ];
        }

        if (str_starts_with($code, '6.')) {
            return [
                'category_slug' => 'pembiayaan',
                'category_name' => 'Pembiayaan',
                'external_code' => $code,
                'title' => $cleanName !== '' ? $cleanName : 'Pembiayaan Lainnya',
                'is_credit_normal' => str_starts_with($code, '6.1.'),
            ];
        }

        return null;
    }

    /**
     * Ambil dua segmen awal dari kode rekening (misal 5.1.2.01. menjadi 5.1.).
     */
    protected function extractTwoSegmentPrefix(string $code): string
    {
        $parts = explode('.', trim($code, '.'));
        if (count($parts) >= 2) {
            return $parts[0].'.'.$parts[1].'.';
        }

        return '5.9.';
    }

    /**
     * Simpan hasil agregasi secara idempoten ke tabel budget_realizations.
     *
     * @param  array<string, array{category_slug: string, category_name: string, external_code: string, title: string, budget_amount: float, realization_amount: float}>  $items
     * @return array{year: int, kd_desa: string, synced_count: int, deleted_count: int, synced_at: string}
     */
    protected function persistAggregatedData(string $kdDesa, int $year, array $items): array
    {
        $now = Carbon::now();
        $syncedCount = 0;
        $deletedCount = 0;

        DB::transaction(function () use ($year, $items, $now, &$syncedCount, &$deletedCount): void {
            $categoryMap = [];
            $syncedCodes = [];

            foreach ($items as $item) {
                $slug = $item['category_slug'];
                if (! isset($categoryMap[$slug])) {
                    $category = BudgetCategory::firstOrCreate(
                        ['slug' => $slug],
                        ['name' => $item['category_name']]
                    );
                    $categoryMap[$slug] = $category->id;
                }

                $externalCode = $item['external_code'];
                $syncedCodes[] = $externalCode;

                $record = BudgetRealization::withTrashed()
                    ->where('year', $year)
                    ->where('source', BudgetRealization::SOURCE_SISKEUDES)
                    ->where('external_code', $externalCode)
                    ->first();

                if ($record) {
                    if ($record->trashed()) {
                        $record->restore();
                    }

                    $record->update([
                        'budget_category_id' => $categoryMap[$slug],
                        'title' => $item['title'],
                        'budget_amount' => $item['budget_amount'],
                        'realization_amount' => $item['realization_amount'],
                        'synced_at' => $now,
                    ]);
                } else {
                    BudgetRealization::create([
                        'budget_category_id' => $categoryMap[$slug],
                        'title' => $item['title'],
                        'year' => $year,
                        'budget_amount' => $item['budget_amount'],
                        'realization_amount' => $item['realization_amount'],
                        'source' => BudgetRealization::SOURCE_SISKEUDES,
                        'external_code' => $externalCode,
                        'synced_at' => $now,
                    ]);
                }

                $syncedCount++;
            }

            $staleQuery = BudgetRealization::query()
                ->where('year', $year)
                ->where(function ($query) use ($syncedCodes): void {
                    $query->where('source', '!=', BudgetRealization::SOURCE_SISKEUDES)
                        ->orWhereNull('source');

                    if ($syncedCodes !== []) {
                        $query->orWhereNotIn('external_code', $syncedCodes)
                            ->orWhereNull('external_code');
                    } else {
                        $query->orWhere('source', BudgetRealization::SOURCE_SISKEUDES);
                    }
                });

            foreach ($staleQuery->get() as $staleRecord) {
                $staleRecord->delete();
                $deletedCount++;
            }
        });

        return [
            'year' => $year,
            'kd_desa' => $kdDesa,
            'synced_count' => $syncedCount,
            'deleted_count' => $deletedCount,
            'synced_at' => $now->toIso8601String(),
        ];
    }

    /**
     * Eksekusi HTTP GET ke Siskeudes Monitoring API dengan penanganan galat terstandar.
     *
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    protected function request(string $path, array $query = []): array
    {
        if (! $this->isConfigured()) {
            throw new SiskeudesException('Konfigurasi API Siskeudes belum lengkap di berkas lingkungan.');
        }

        $baseUrl = rtrim((string) config('services.siskeudes.base_url'), '/');
        $endpoint = $baseUrl.'/'.ltrim($path, '/');

        try {
            $response = $this->httpClient()->get($endpoint, $query);
        } catch (Throwable $e) {
            Log::warning('Koneksi ke Siskeudes API gagal.', [
                'endpoint' => $endpoint,
                'message' => $e->getMessage(),
            ]);

            throw new SiskeudesException('Gagal terhubung ke server Siskeudes. Periksa koneksi jaringan atau sertifikat SSL.');
        }

        $status = $response->status();
        if ($status === 401 || $status === 403) {
            throw new SiskeudesException('API Key Siskeudes tidak valid atau ditolak server.');
        }

        if ($status === 404) {
            throw new SiskeudesException('Kode desa tidak ditemukan pada database Siskeudes.');
        }

        if (! $response->successful()) {
            Log::warning('Permintaan ke Siskeudes API gagal.', [
                'endpoint' => $endpoint,
                'status' => $status,
            ]);

            throw new SiskeudesException('Server Siskeudes mengembalikan status galat '.$status.'.');
        }

        $json = $response->json();
        if (! is_array($json) || ($json['status'] ?? false) !== true) {
            $message = is_array($json) ? (string) ($json['message'] ?? '') : '';

            throw new SiskeudesException($message !== '' ? $message : 'Respons Siskeudes API tidak valid.');
        }

        return $json;
    }

    /**
     * Bangun instance HTTP client dengan header autentikasi dan opsi SSL.
     */
    protected function httpClient(): PendingRequest
    {
        $apiKey = (string) config('services.siskeudes.api_key');
        $timeout = max(10, (int) config('services.siskeudes.timeout', 60));
        $verifySsl = (bool) config('services.siskeudes.verify_ssl', true);

        return Http::withHeaders([
            'X-API-Key' => $apiKey,
            'Accept' => 'application/json',
        ])
            ->connectTimeout(15)
            ->timeout($timeout)
            ->retry(2, 2000, fn (Throwable $e): bool => $e instanceof ConnectionException, throw: false)
            ->withOptions(['verify' => $verifySsl]);
    }
}
