<?php

namespace ItmoSoft\Health\Checks;

use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;

class PhpCheck implements HealthCheck
{
    public function name(): string
    {
        return 'php';
    }

    public function run(): HealthCheckResult
    {
        $version = PHP_VERSION;
        $required = version_compare($version, '8.3.0', '>=');

        return $required
            ? HealthCheckResult::healthy('php', 'PHP runtime meets the package minimum.', null, [
                'version' => $version,
                'memory_limit' => ini_get('memory_limit'),
            ])
            : HealthCheckResult::warning('php', 'PHP runtime is below the package minimum.', null, [
                'version' => $version,
                'required' => '8.3.0',
            ]);
    }
}
