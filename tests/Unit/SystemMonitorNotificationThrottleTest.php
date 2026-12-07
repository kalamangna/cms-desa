<?php

namespace Tests\Unit;

use App\Notifications\SystemMonitorNotification;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class SystemMonitorNotificationThrottleTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'notify_throttle_'.uniqid('', true);
    }

    protected function tearDown(): void
    {
        if (is_dir($this->tempDir)) {
            array_map('unlink', glob($this->tempDir.DIRECTORY_SEPARATOR.'*') ?: []);
            @rmdir($this->tempDir);
        }

        parent::tearDown();
    }

    public function test_it_throttles_identical_exceptions_within_cooldown(): void
    {
        $makeException = fn () => new RuntimeException('Connection refused');
        $first = $makeException();
        $second = $makeException();

        $this->assertTrue(SystemMonitorNotification::shouldNotifyForException($first, 300, $this->tempDir));
        $this->assertFalse(SystemMonitorNotification::shouldNotifyForException($second, 300, $this->tempDir));
    }

    public function test_it_allows_distinct_exceptions_independently(): void
    {
        $first = new RuntimeException('Error A');
        $second = new \LogicException('Error B');

        $this->assertTrue(SystemMonitorNotification::shouldNotifyForException($first, 300, $this->tempDir));
        $this->assertTrue(SystemMonitorNotification::shouldNotifyForException($second, 300, $this->tempDir));
    }

    public function test_it_allows_notification_again_after_cooldown_expires(): void
    {
        $exception = new RuntimeException('Timeout');

        $this->assertTrue(SystemMonitorNotification::shouldNotifyForException($exception, 0, $this->tempDir));
        $this->assertTrue(SystemMonitorNotification::shouldNotifyForException($exception, 0, $this->tempDir));
    }
}
