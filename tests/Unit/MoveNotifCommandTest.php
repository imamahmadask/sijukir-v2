<?php

namespace Tests\Unit;

use App\Console\Commands\MoveDataReceiveApiToNonTunai;
use App\Jobs\SyncNonTunaiPeriodSummary;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class MoveNotifCommandTest extends TestCase
{
    public function test_resolve_target_date_defaults_to_yesterday(): void
    {
        $now = Carbon::create(2026, 12, 22, 15, 0, 0);

        $this->assertSame('2026-12-21', MoveDataReceiveApiToNonTunai::resolveTargetDate(null, false, $now));
    }

    public function test_resolve_target_date_uses_today_flag(): void
    {
        $now = Carbon::create(2026, 12, 22, 15, 0, 0);

        $this->assertSame('2026-12-22', MoveDataReceiveApiToNonTunai::resolveTargetDate(null, true, $now));
    }

    public function test_resolve_target_date_explicit_date_takes_precedence(): void
    {
        $now = Carbon::create(2026, 12, 22, 15, 0, 0);

        $this->assertSame('2026-11-30', MoveDataReceiveApiToNonTunai::resolveTargetDate('2026-11-30', true, $now));
        $this->assertSame('2026-11-30', MoveDataReceiveApiToNonTunai::resolveTargetDate('2026-11-30', false, $now));
    }

    public function test_command_signature_supports_today_and_sync_flags(): void
    {
        $reflection = new \ReflectionClass(MoveDataReceiveApiToNonTunai::class);
        $props = $reflection->getDefaultProperties();
        $signature = $props['signature'] ?? '';

        $this->assertStringContainsString('data:move-notif', $signature);
        $this->assertStringContainsString('{tanggal?}', $signature);
        $this->assertStringContainsString('{--today', $signature);
        $this->assertStringContainsString('{--sync', $signature);
    }

    public function test_database_queue_retry_after_exceeds_sync_job_timeout(): void
    {
        $queueConfig = require dirname(__DIR__, 2).'/config/queue.php';
        $retryAfter = (int) ($queueConfig['connections']['database']['retry_after'] ?? 0);
        $job = new SyncNonTunaiPeriodSummary(2026, 12, 'BNTBS');

        $this->assertGreaterThan($job->timeout, $retryAfter);
    }
}
