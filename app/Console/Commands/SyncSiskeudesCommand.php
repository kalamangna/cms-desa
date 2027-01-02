<?php

namespace App\Console\Commands;

use App\Exceptions\SiskeudesException;
use App\Services\SiskeudesService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncSiskeudesCommand extends Command
{
    protected $signature = 'siskeudes:sync
        {--year= : Tahun anggaran Siskeudes}
        {--kd-desa= : Kode desa Siskeudes}
        {--force : Paksa kembalikan status gagal jika konfigurasi belum lengkap}';

    protected $description = 'Sinkronkan data APBDes dari Siskeudes Monitoring API ke database lokal';

    /**
     * Jalankan perintah sinkronisasi data Siskeudes.
     */
    public function handle(SiskeudesService $siskeudesService): int
    {
        $force = (bool) $this->option('force');

        $kdDesaOption = $this->option('kd-desa');
        $kdDesa = is_string($kdDesaOption) && trim($kdDesaOption) !== ''
            ? trim($kdDesaOption)
            : $siskeudesService->resolveKdDesa();

        if ($kdDesa === '') {
            $this->warn('Kode desa Siskeudes (SISKEUDES_KD_DESA) belum diatur pada berkas lingkungan.');

            return $force ? self::FAILURE : self::SUCCESS;
        }

        if (! $siskeudesService->isConfigured()) {
            $this->warn('Konfigurasi API Siskeudes belum lengkap di berkas lingkungan.');

            return $force ? self::FAILURE : self::SUCCESS;
        }

        $yearOption = $this->option('year');
        if (is_scalar($yearOption) && ctype_digit((string) $yearOption)) {
            $years = [(int) $yearOption];
        } else {
            $currentYear = (int) date('Y');
            // Sinkronkan juga tahun lalu sepanjang Januari agar revisi SPJ akhir tahun tetap terpantau
            $years = (int) date('n') === 1
                ? [$currentYear - 1, $currentYear]
                : [$currentYear];
        }

        $hasFailure = false;

        foreach ($years as $year) {
            try {
                $result = $siskeudesService->syncVillageYear($kdDesa, $year);
                $this->info("Data APBDes tahun {$result['year']} untuk desa {$result['kd_desa']} berhasil disinkronkan. {$result['synced_count']} pos diperbarui, {$result['deleted_count']} pos usang dihapus.");
            } catch (SiskeudesException $e) {
                $hasFailure = true;

                Log::warning('Sinkronisasi Siskeudes gagal.', [
                    'kd_desa' => $kdDesa,
                    'year' => $year,
                    'message' => $e->getMessage(),
                ]);

                $this->error("Tahun {$year}: {$e->getMessage()}");
            }
        }

        return $hasFailure ? self::FAILURE : self::SUCCESS;
    }
}
