<?php

namespace ItmoSoft\Health\Checks;

use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;

class ApplicationCheck implements HealthCheck
{
    public function name(): string
    {
        return 'application';
    }

    public function run(): HealthCheckResult
    {
        return HealthCheckResult::healthy('application', 'Laravel application is bootstrapped.', null, [
            'environment' => app()->environment(),
            'debug' => (bool) config('app.debug'),
            'laravel_version' => app()->version(),
        ]);
    }
}
