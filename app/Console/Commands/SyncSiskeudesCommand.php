<?php

namespace App\Console\Commands;

use App\Exceptions\SiskeudesException;
use App\Models\Setting;
use App\Services\SiskeudesService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncSiskeudesCommand extends Command
{
    protected $signature = 'siskeudes:sync
        {--year= : Tahun anggaran Siskeudes}
        {--kd-desa= : Kode desa Siskeudes}
        {--force : Paksa sinkronisasi meski fitur belum diaktifkan di pengaturan}';

    protected $description = 'Sinkronkan data APBDes dari Siskeudes Monitoring API ke database lokal';

    /**
     * Jalankan perintah sinkronisasi data Siskeudes.
     */
    public function handle(SiskeudesService $siskeudesService): int
    {
        $force = (bool) $this->option('force');
        $enabledSetting = Setting::where('key', 'siskeudes_enabled')->value('value');
        $isEnabled = filter_var($enabledSetting, FILTER_VALIDATE_BOOLEAN);

        if (! $force && ! $isEnabled) {
            $this->info('Sinkronisasi Siskeudes tidak aktif di pengaturan.');

            return self::SUCCESS;
        }

        $kdDesaOption = $this->option('kd-desa');
        $kdDesa = is_string($kdDesaOption) && trim($kdDesaOption) !== ''
            ? trim($kdDesaOption)
            : trim((string) Setting::where('key', 'siskeudes_kd_desa')->value('value'));

        if ($kdDesa === '') {
            $this->warn('Kode desa Siskeudes belum diatur pada pengaturan aplikasi.');

            return $force ? self::FAILURE : self::SUCCESS;
        }

        if (! $siskeudesService->isConfigured()) {
            $this->warn('Konfigurasi API Siskeudes belum lengkap di berkas lingkungan.');

            return $force ? self::FAILURE : self::SUCCESS;
        }

        $yearOption = $this->option('year');
        $year = is_scalar($yearOption) && ctype_digit((string) $yearOption)
            ? (int) $yearOption
            : (int) date('Y');

        try {
            $result = $siskeudesService->syncVillageYear($kdDesa, $year);
            $this->info("Data APBDes tahun {$result['year']} untuk desa {$result['kd_desa']} berhasil disinkronkan. {$result['synced_count']} pos diperbarui, {$result['deleted_count']} pos usang dihapus.");

            return self::SUCCESS;
        } catch (SiskeudesException $e) {
            Log::warning('Sinkronisasi Siskeudes gagal.', [
                'kd_desa' => $kdDesa,
                'year' => $year,
                'message' => $e->getMessage(),
            ]);

            $this->error($e->getMessage());

            return self::FAILURE;
        }
    }
}
