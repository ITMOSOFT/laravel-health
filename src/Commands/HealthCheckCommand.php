<?php

namespace ItmoSoft\Health\Commands;

use Illuminate\Console\Command;
use ItmoSoft\Health\HealthManager;

class HealthCheckCommand extends Command
{
    protected $signature = 'health:check {--json : Output JSON}';

    protected $description = 'Run configured application health checks.';

    public function handle(HealthManager $health): int
    {
        $result = $health->summary();

        if ($this->option('json')) {
            $this->line(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            return $result['status'] === 'critical' ? self::FAILURE : self::SUCCESS;
        }

        $this->table(
            ['Check', 'Status', 'Message', 'Duration (ms)'],
            array_map(fn ($check) => [
                $check->name,
                $check->status,
                $check->message,
                $check->durationMs === null ? '-' : number_format($check->durationMs, 2),
            ], $result['checks'])
        );

        $this->info('Overall status: '.$result['status']);

        return $result['status'] === 'critical' ? self::FAILURE : self::SUCCESS;
    }
}
