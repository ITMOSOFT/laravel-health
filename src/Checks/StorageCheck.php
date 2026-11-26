<?php

namespace ItmoSoft\Health\Checks;

use Illuminate\Support\Facades\Storage;
use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;
use Throwable;

class StorageCheck implements HealthCheck
{
    public function name(): string
    {
        return 'storage';
    }

    public function run(): HealthCheckResult
    {
        $diskName = config('health.storage.disk') ?: config('filesystems.default');
        $disk = Storage::disk($diskName);

        if (! config('health.storage.probe', true)) {
            return HealthCheckResult::unknown('storage', 'Storage probe is disabled.', null, [
                'disk' => $diskName,
            ]);
        }

        $path = '.health-check/'.bin2hex(random_bytes(12)).'.tmp';
        $contents = bin2hex(random_bytes(16));

        try {
            $disk->put($path, $contents);

            if ($disk->get($path) !== $contents) {
                return HealthCheckResult::critical('storage', 'Storage read-after-write test failed.', null, [
                    'disk' => $diskName,
                ]);
            }

            return HealthCheckResult::healthy('storage', 'Storage read/write test succeeded.', null, [
                'disk' => $diskName,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return HealthCheckResult::critical('storage', 'Storage probe failed.', null, [
                'disk' => $diskName,
            ]);
        } finally {
            try {
                $disk->delete($path);
            } catch (Throwable) {
                // Best-effort cleanup.
            }
        }
    }
}
