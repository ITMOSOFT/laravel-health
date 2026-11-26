<?php

namespace ItmoSoft\Health\Checks;

use Illuminate\Support\Facades\DB;
use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;
use Throwable;

class DatabaseCheck implements HealthCheck
{
    public function name(): string
    {
        return 'database';
    }

    public function run(): HealthCheckResult
    {
        if (! config('health.database.probe', true)) {
            return HealthCheckResult::unknown('database', 'Database probe is disabled.');
        }

        try {
            DB::select('SELECT 1');

            return HealthCheckResult::healthy('database', 'Database connection and query succeeded.', null, [
                'driver' => DB::connection()->getDriverName(),
                'connection' => config('database.default'),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return HealthCheckResult::critical('database', 'Database connection or query failed.');
        }
    }
}
