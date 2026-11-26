<?php

namespace ItmoSoft\Health\Checks;

use Illuminate\Support\Facades\Cache;
use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;
use Throwable;

class CacheCheck implements HealthCheck
{
    public function name(): string
    {
        return 'cache';
    }

    public function run(): HealthCheckResult
    {
        if (! config('health.cache.probe', true)) {
            return HealthCheckResult::unknown('cache', 'Cache probe is disabled.');
        }

        $key = 'itmosoft-health-probe-'.bin2hex(random_bytes(8));
        $value = bin2hex(random_bytes(16));

        try {
            Cache::put($key, $value, 10);

            if (Cache::get($key) !== $value) {
                return HealthCheckResult::critical('cache', 'Cache read-after-write test failed.');
            }

            return HealthCheckResult::healthy('cache', 'Cache read/write test succeeded.', null, [
                'driver' => config('cache.default'),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return HealthCheckResult::critical('cache', 'Cache probe failed.');
        } finally {
            try {
                Cache::forget($key);
            } catch (Throwable) {
                // Best-effort cleanup.
            }
        }
    }
}
