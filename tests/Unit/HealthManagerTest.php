<?php

namespace ItmoSoft\Health\Tests\Unit;

use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;
use ItmoSoft\Health\HealthManager;
use Orchestra\Testbench\TestCase;

class HealthManagerTest extends TestCase
{
    public function test_it_runs_registered_checks_and_summarizes_status(): void
    {
        $manager = new HealthManager($this->app);
        $manager->reset()->register(new class implements HealthCheck {
            public function name(): string { return 'sample'; }
            public function run(): HealthCheckResult
            {
                return HealthCheckResult::healthy('sample', 'Everything is fine.');
            }
        });

        $summary = $manager->summary();

        $this->assertSame('healthy', $summary['status']);
        $this->assertSame(1, $summary['summary']['healthy']);
        $this->assertSame('sample', $summary['checks'][0]->name);
    }

    public function test_critical_check_makes_overall_status_critical(): void
    {
        $manager = new HealthManager($this->app);
        $manager->reset()->register(new class implements HealthCheck {
            public function name(): string { return 'sample'; }
            public function run(): HealthCheckResult
            {
                return HealthCheckResult::critical('sample', 'Unavailable.');
            }
        });

        $this->assertSame('critical', $manager->summary()['status']);
    }
}
