<?php

namespace App\Notifications\Backup;

use App\Helpers\TelegramHelper;
use App\Services\Backup\BackupNotificationAggregator;
use App\Services\Backup\CustomCleanupStrategy;
use NotificationChannels\Telegram\TelegramChannel;
use NotificationChannels\Telegram\TelegramMessage;
use Spatie\Backup\BackupDestination\BackupDestination;
use Spatie\Backup\Helpers\Format;

trait HasTelegramNotification
{
    public function via(): array
    {
        $channels = parent::via();

        if (app()->runningUnitTests() || app()->environment('testing') || empty(config('services.telegram-bot-api.token')) || empty(config('services.telegram-bot-api.chat_id'))) {
            return array_filter(
                $channels,
                fn ($channel) => $channel !== 'telegram' && $channel !== TelegramChannel::class
            );
        }

        if (in_array('telegram', $channels, true) && ($this instanceof BackupWasSuccessfulNotification || $this instanceof BackupHasFailedNotification)) {
            if (! BackupNotificationAggregator::recordAndShouldSendTelegram($this)) {
                return array_filter(
                    $channels,
                    fn ($channel) => $channel !== 'telegram' && $channel !== TelegramChannel::class
                );
            }
        }

        return $channels;
    }

    public function toTelegram($notifiable): TelegramMessage
    {
        if ($this instanceof BackupWasSuccessfulNotification || $this instanceof BackupHasFailedNotification) {
            $batch = BackupNotificationAggregator::consumeReadyBatch();
            if (count($batch) > 1) {
                return $this->buildCombinedBackupTelegramMessage($batch);
            }
            $scope = $batch[0]['scope'] ?? BackupNotificationAggregator::getBackupScope();
        } else {
            $scope = null;
        }
        $className = class_basename($this);
        $isSuccess = str_contains($className, 'Successful') || str_contains($className, 'Healthy');

        // Determine title & emoji based on notification class
        if (str_contains($className, 'Cleanup')) {
            $type = 'Pembersihan Backup';
            $emoji = $isSuccess ? '🧹' : '❌';
            $title = $isSuccess ? 'PEMBERSIHAN BERHASIL' : 'PEMBERSIHAN GAGAL';
        } elseif (str_contains($className, 'Healthy') || str_contains($className, 'Unhealthy')) {
            $type = 'Pemeriksaan Backup';
            $emoji = $isSuccess ? '🩺' : '⚠️';
            $title = $isSuccess ? 'BACKUP SEHAT' : 'BACKUP KRITIS';
        } else {
            $labels = $this->resolveBackupContextLabels($scope);
            $type = $labels['typeLabel'];
            $emoji = $isSuccess ? '✅' : '❌';
            $title = $isSuccess ? "{$labels['titlePrefix']} BERHASIL" : "{$labels['titlePrefix']} GAGAL";
        }

        // ── Konten ────────────────────────────────────────────
        $content = "{$emoji} <b>{$title}</b>\n";
        if ($type !== null) {
            $content .= "\n📌 {$type}\n";
        } else {
            $content .= "\n";
        }

        $diskName = $this->event->diskName ?? null;
        $backupName = $this->event->backupName ?? null;

        if ($diskName) {
            $diskIcon = $diskName === 'google' ? '☁️' : '🗄';
            $diskLabel = $diskName === 'google' ? 'Google Drive' : 'Lokal';
            $content .= "{$diskIcon} <b>{$diskLabel}</b>\n";
        }

        if ($diskName && $backupName) {
            try {
                $dest = BackupDestination::create($diskName, $backupName);

                if (str_contains($className, 'Cleanup')) {
                    $freedBytes = CustomCleanupStrategy::$freedStorage[$diskName] ?? 0;
                    $freedCount = CustomCleanupStrategy::$deletedCounts[$diskName] ?? 0;
                    $freedFormatted = Format::humanReadableSize($freedBytes);
                    $usedStorage = Format::humanReadableSize($dest->fresh()->usedStorage());

                    if ($freedCount > 0) {
                        $content .= "Dihapus: {$freedFormatted} ({$freedCount} berkas)\n";
                    } else {
                        $content .= "Dihapus: 0 B (tidak ada berkas lama)\n";
                    }
                    $content .= "Tersimpan: {$usedStorage}\n";
                }

                $newest = $dest->newestBackup();
                if ($newest && ! str_contains($className, 'Cleanup')) {
                    $size = Format::humanReadableSize($newest->sizeInBytes());
                    $content .= 'Berkas: <code>'.e(basename($newest->path()))."</code>\n";
                    $content .= "Ukuran: {$size}\n";
                }
            } catch (\Exception $e) {
                // ignore if backup info unavailable
            }
        }

        if (! $isSuccess && isset($this->event->failureMessages) && $this->event->failureMessages->isNotEmpty()) {
            $failureLines = $this->event->failureMessages
                ->map(function (array $failure): string {
                    $check = htmlspecialchars((string) ($failure['check'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $message = htmlspecialchars((string) ($failure['message'] ?? ''), ENT_QUOTES, 'UTF-8');

                    return "• <b>{$check}:</b> {$message}";
                })
                ->implode("\n");

            $content .= "\n⚠️ <b>Masalah:</b>\n{$failureLines}";
        } elseif (! $isSuccess && isset($this->event->exception)) {
            $content .= "\n⚠️ <code>".htmlspecialchars(mb_substr($this->event->exception->getMessage(), 0, 200), ENT_QUOTES, 'UTF-8').'</code>';
        }

        // ── Footer ────────────────────────────────────────────
        $content = rtrim($content).TelegramHelper::footer();

        return TelegramMessage::create()
            ->to(config('services.telegram-bot-api.chat_id'))
            ->options(['parse_mode' => 'HTML'])
            ->content($content);
    }

    /**
     * Menyusun satu pesan Telegram gabungan untuk beberapa disk backup (misalnya Local dan Google Drive).
     *
     * @param  list<array<string, mixed>>  $batch
     */
    protected function buildCombinedBackupTelegramMessage(array $batch): TelegramMessage
    {
        $successCount = count(array_filter($batch, fn (array $item) => $item['isSuccess']));
        $totalCount = count($batch);
        $labels = $this->resolveBackupContextLabels($batch[0]['scope'] ?? BackupNotificationAggregator::getBackupScope());

        if ($successCount === $totalCount) {
            $emoji = '✅';
            $title = "{$labels['titlePrefix']} BERHASIL";
        } elseif ($successCount === 0) {
            $emoji = '❌';
            $title = "{$labels['titlePrefix']} GAGAL";
        } else {
            $emoji = '⚠️';
            $title = "{$labels['titlePrefix']} SEBAGIAN GAGAL";
        }

        $content = "{$emoji} <b>{$title}</b>\n";
        if ($labels['typeLabel'] !== null) {
            $content .= "\n📌 {$labels['typeLabel']}\n";
        }

        foreach ($batch as $item) {
            $diskName = $item['diskName'];
            $diskIcon = $diskName === 'google' ? '☁️' : '🗄';
            $diskLabel = match ($diskName) {
                'google' => 'Google Drive',
                'local' => 'Lokal',
                default => ucfirst((string) $diskName),
            };
            $statusIcon = $item['isSuccess'] ? '✅' : '❌';

            $content .= "\n{$diskIcon} <b>{$diskLabel}:</b> {$statusIcon}\n";

            if ($item['isSuccess']) {
                if (! empty($item['filename'])) {
                    $content .= '📦 <code>'.htmlspecialchars((string) $item['filename'], ENT_QUOTES, 'UTF-8')."</code>\n";
                }
                if (! empty($item['size'])) {
                    $content .= "💾 {$item['size']}\n";
                }
            } elseif (! empty($item['errorMessage'])) {
                $content .= '⚠️ <code>'.htmlspecialchars((string) $item['errorMessage'], ENT_QUOTES, 'UTF-8')."</code>\n";
            }
        }

        $content = rtrim($content).TelegramHelper::footer();

        return TelegramMessage::create()
            ->to(config('services.telegram-bot-api.chat_id'))
            ->options(['parse_mode' => 'HTML'])
            ->content($content);
    }

    /**
     * Memetakan cakupan backup ('db', 'files', 'full') ke label judul dan tipe notifikasi.
     *
     * @return array{titlePrefix: string, typeLabel: ?string}
     */
    protected function resolveBackupContextLabels(?string $scope): array
    {
        return match ($scope) {
            'db' => ['titlePrefix' => 'BACKUP DATABASE', 'typeLabel' => null],
            'files' => ['titlePrefix' => 'BACKUP BERKAS', 'typeLabel' => null],
            'full' => ['titlePrefix' => 'BACKUP LENGKAP', 'typeLabel' => null],
            default => ['titlePrefix' => 'BACKUP', 'typeLabel' => 'Backup Data'],
        };
    }
}
