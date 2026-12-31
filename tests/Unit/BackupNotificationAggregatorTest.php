<?php

namespace Tests\Unit;

use App\Notifications\Backup\BackupHasFailedNotification;
use App\Notifications\Backup\BackupWasSuccessfulNotification;
use App\Services\Backup\BackupNotificationAggregator;
use Exception;
use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Spatie\Backup\Events\BackupHasFailed;
use Spatie\Backup\Events\BackupWasSuccessful;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\InputDefinition;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\NullOutput;
use Tests\TestCase;

class BackupNotificationAggregatorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        BackupNotificationAggregator::reset();
        config()->set('services.telegram-bot-api.chat_id', '123456');
    }

    public function test_combines_local_and_google_success_into_single_telegram_message(): void
    {
        config()->set('backup.backup.destination.disks', ['local', 'google']);

        $localNotif = new BackupWasSuccessfulNotification(new BackupWasSuccessful('local', 'desa-test'));
        $googleNotif = new BackupWasSuccessfulNotification(new BackupWasSuccessful('google', 'desa-test'));

        $this->assertFalse(BackupNotificationAggregator::recordAndShouldSendTelegram($localNotif));
        $this->assertTrue(BackupNotificationAggregator::recordAndShouldSendTelegram($googleNotif));

        $payload = $googleNotif->toTelegram(new \stdClass)->toArray();
        $text = $payload['text'] ?? '';

        $this->assertStringContainsString('BACKUP BERHASIL', $text);
        $this->assertStringContainsString('Lokal:', $text);
        $this->assertStringContainsString('Google Drive:', $text);
    }

    public function test_combines_partial_success_and_failure_into_single_telegram_message(): void
    {
        config()->set('backup.backup.destination.disks', ['local', 'google']);

        $localNotif = new BackupWasSuccessfulNotification(new BackupWasSuccessful('local', 'desa-test'));
        $googleFail = new BackupHasFailedNotification(new BackupHasFailed(new Exception('Quota exceeded'), 'google', 'desa-test'));

        $this->assertFalse(BackupNotificationAggregator::recordAndShouldSendTelegram($localNotif));
        $this->assertTrue(BackupNotificationAggregator::recordAndShouldSendTelegram($googleFail));

        $payload = $googleFail->toTelegram(new \stdClass)->toArray();
        $text = $payload['text'] ?? '';

        $this->assertStringContainsString('BACKUP SEBAGIAN GAGAL', $text);
        $this->assertStringContainsString('Lokal:', $text);
        $this->assertStringContainsString('Google Drive:', $text);
        $this->assertStringContainsString('Quota exceeded', $text);
    }

    public function test_suppresses_duplicate_all_failed_summary_notification(): void
    {
        config()->set('backup.backup.destination.disks', ['local', 'google']);

        $localFail = new BackupHasFailedNotification(new BackupHasFailed(new Exception('Disk full'), 'local', 'desa-test'));
        $googleFail = new BackupHasFailedNotification(new BackupHasFailed(new Exception('Auth error'), 'google', 'desa-test'));
        $summaryFail = new BackupHasFailedNotification(new BackupHasFailed(new Exception('Backup failed on all destinations.')));

        $this->assertFalse(BackupNotificationAggregator::recordAndShouldSendTelegram($localFail));
        $this->assertTrue(BackupNotificationAggregator::recordAndShouldSendTelegram($googleFail));
        $this->assertFalse(BackupNotificationAggregator::recordAndShouldSendTelegram($summaryFail));

        $payload = $googleFail->toTelegram(new \stdClass)->toArray();
        $text = $payload['text'] ?? '';

        $this->assertStringContainsString('BACKUP GAGAL', $text);
        $this->assertStringContainsString('Disk full', $text);
        $this->assertStringContainsString('Auth error', $text);
    }

    public function test_sends_immediately_when_only_single_disk_configured(): void
    {
        config()->set('backup.backup.destination.disks', ['local']);

        $localNotif = new BackupWasSuccessfulNotification(new BackupWasSuccessful('local', 'desa-test'));

        $this->assertTrue(BackupNotificationAggregator::recordAndShouldSendTelegram($localNotif));
    }

    public function test_formats_telegram_context_for_db_files_and_full_backup_scopes(): void
    {
        config()->set('backup.backup.destination.disks', ['local', 'google']);

        $cases = [
            'db' => ['BACKUP DATABASE BERHASIL', '📌 Backup Database'],
            'files' => ['BACKUP BERKAS BERHASIL', '📌 Backup Berkas'],
            'full' => ['BACKUP LENGKAP BERHASIL', '📌 Backup Lengkap'],
        ];

        foreach ($cases as $scope => [$expectedTitle, $redundantLabel]) {
            BackupNotificationAggregator::reset();
            BackupNotificationAggregator::setBackupScope($scope);

            $localNotif = new BackupWasSuccessfulNotification(new BackupWasSuccessful('local', 'desa-test'));
            $googleNotif = new BackupWasSuccessfulNotification(new BackupWasSuccessful('google', 'desa-test'));

            $this->assertFalse(BackupNotificationAggregator::recordAndShouldSendTelegram($localNotif));
            $this->assertTrue(BackupNotificationAggregator::recordAndShouldSendTelegram($googleNotif));

            $text = $googleNotif->toTelegram(new \stdClass)->toArray()['text'] ?? '';
            $this->assertStringContainsString($expectedTitle, $text);
            $this->assertStringNotContainsString($redundantLabel, $text);
        }
    }

    public function test_sets_and_clears_backup_scope_from_artisan_command_events(): void
    {
        $definition = new InputDefinition([
            new InputOption('only-db'),
            new InputOption('only-files'),
        ]);

        $dbInput = new ArrayInput(['--only-db' => true], $definition);
        event(new CommandStarting('backup:run', $dbInput, new NullOutput));
        $this->assertSame('db', BackupNotificationAggregator::getBackupScope());

        event(new CommandFinished('backup:run', $dbInput, new NullOutput, 0));
        $this->assertNull(BackupNotificationAggregator::getBackupScope());

        $filesInput = new ArrayInput(['--only-files' => true], $definition);
        event(new CommandStarting('backup:run', $filesInput, new NullOutput));
        $this->assertSame('files', BackupNotificationAggregator::getBackupScope());

        $fullInput = new ArrayInput([], $definition);
        event(new CommandStarting('backup:run', $fullInput, new NullOutput));
        $this->assertSame('full', BackupNotificationAggregator::getBackupScope());
    }
}
