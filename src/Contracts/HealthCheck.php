<?php

namespace ItmoSoft\Health\Contracts;

use ItmoSoft\Health\DTOs\HealthCheckResult;

interface HealthCheck
{
    public function name(): string;

    public function run(): HealthCheckResult;
}
