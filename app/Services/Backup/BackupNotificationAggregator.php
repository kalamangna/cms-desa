<?php

namespace App\Services\Backup;

use App\Notifications\Backup\BackupHasFailedNotification;
use App\Notifications\Backup\BackupWasSuccessfulNotification;
use Spatie\Backup\BackupDestination\BackupDestination;
use Spatie\Backup\Helpers\Format;

class BackupNotificationAggregator
{
    /**
     * Hasil notifikasi per disk yang sedang menunggu disk lain selesai.
     *
     * @var array<string, array<string, mixed>>
     */
    protected static array $pendingResults = [];

    /**
     * Batch hasil per disk yang sudah lengkap dan siap dikirim dalam satu pesan.
     *
     * @var list<array<string, mixed>>
     */
    protected static array $readyBatch = [];

    /**
     * Penanda agar kegagalan agregat "Backup failed on all destinations." tidak mengirim pesan ganda.
     */
    protected static bool $justFlushedAllFailed = false;

    /**
     * Cakupan backup yang sedang berjalan ('db', 'files', 'full', atau null).
     */
    protected static ?string $backupScope = null;

    /**
     * Mengatur ulang seluruh state agregator (terutama untuk pengujian).
     */
    public static function reset(): void
    {
        self::$pendingResults = [];
        self::$readyBatch = [];
        self::$justFlushedAllFailed = false;
        self::$backupScope = null;
    }

    /**
     * Menyimpan cakupan backup aktif dari perintah Artisan yang sedang berjalan.
     */
    public static function setBackupScope(?string $scope): void
    {
        self::$backupScope = $scope;
    }

    /**
     * Mengambil cakupan backup aktif saat ini.
     */
    public static function getBackupScope(): ?string
    {
        return self::$backupScope;
    }

    /**
     * Mencatat hasil notifikasi disk dan menentukan apakah pesan Telegram harus dikirim sekarang.
     */
    public static function recordAndShouldSendTelegram(object $notification): bool
    {
        if (! $notification instanceof BackupWasSuccessfulNotification && ! $notification instanceof BackupHasFailedNotification) {
            return true;
        }

        $diskName = $notification->event->diskName ?? null;
        $backupName = $notification->event->backupName ?? null;

        if ($diskName === null) {
            $exceptionMessage = isset($notification->event->exception) ? $notification->event->exception->getMessage() : '';
            if (self::$justFlushedAllFailed && $exceptionMessage === 'Backup failed on all destinations.') {
                self::$justFlushedAllFailed = false;

                return false;
            }

            return true;
        }

        $configuredDisks = array_values(array_filter(config('backup.backup.destination.disks', [])));
        $entry = self::buildEntry($notification, $diskName, $backupName);

        if (count($configuredDisks) <= 1 || ! in_array($diskName, $configuredDisks, true)) {
            self::$readyBatch = [$entry];
            self::$justFlushedAllFailed = ! $entry['isSuccess'];

            return true;
        }

        self::$pendingResults[$diskName] = $entry;

        $completedDisks = array_intersect($configuredDisks, array_keys(self::$pendingResults));
        if (count($completedDisks) < count($configuredDisks)) {
            return false;
        }

        $orderedBatch = [];
        $allFailed = true;
        foreach ($configuredDisks as $disk) {
            $item = self::$pendingResults[$disk];
            if ($item['isSuccess']) {
                $allFailed = false;
            }
            $orderedBatch[] = $item;
        }

        self::$pendingResults = [];
        self::$readyBatch = $orderedBatch;
        self::$justFlushedAllFailed = $allFailed;

        return true;
    }

    /**
     * Mengambil dan mengosongkan batch hasil disk yang siap diformat ke pesan Telegram.
     *
     * @return list<array<string, mixed>>
     */
    public static function consumeReadyBatch(): array
    {
        $batch = self::$readyBatch;
        self::$readyBatch = [];

        return $batch;
    }

    /**
     * Menyusun ringkasan metadata backup untuk satu disk.
     *
     * @return array<string, mixed>
     */
    protected static function buildEntry(object $notification, string $diskName, ?string $backupName): array
    {
        $isSuccess = $notification instanceof BackupWasSuccessfulNotification;
        $filename = null;
        $size = null;

        if ($isSuccess && $backupName) {
            try {
                $dest = BackupDestination::create($diskName, $backupName);
                $newest = $dest->newestBackup();
                if ($newest) {
                    $filename = basename($newest->path());
                    $size = Format::humanReadableSize($newest->sizeInBytes());
                }
            } catch (\Throwable $e) {
                // Abaikan jika metadata file backup tidak tersedia
            }
        }

        $errorMessage = null;
        if (! $isSuccess && isset($notification->event->exception)) {
            $errorMessage = substr($notification->event->exception->getMessage(), 0, 200);
        }

        return [
            'diskName' => $diskName,
            'backupName' => $backupName,
            'scope' => self::$backupScope,
            'isSuccess' => $isSuccess,
            'filename' => $filename,
            'size' => $size,
            'errorMessage' => $errorMessage,
        ];
    }
}
