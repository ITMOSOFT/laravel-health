<?php

namespace ItmoSoft\Health;

use Illuminate\Contracts\Container\Container;
use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;
use Throwable;

class HealthManager
{
    /** @var array<int, HealthCheck|string> */
    protected array $checks = [];

    public function __construct(protected Container $container)
    {
        foreach (config('health.checks', []) as $check) {
            $this->register($check);
        }
    }

    public function register(HealthCheck|string $check): static
    {
        $this->checks[] = $check;

        return $this;
    }

    public function registerMany(array $checks): static
    {
        foreach ($checks as $check) {
            $this->register($check);
        }

        return $this;
    }

    /** @return array<int, HealthCheckResult> */
    public function run(?array $only = null): array
    {
        $results = [];

        foreach ($this->checks as $definition) {
            try {
                $check = is_string($definition)
                    ? $this->container->make($definition)
                    : $definition;

                if (! $check instanceof HealthCheck) {
                    throw new \InvalidArgumentException('Registered health check must implement '.HealthCheck::class);
                }

                if ($only !== null && ! in_array($check->name(), $only, true)) {
                    continue;
                }

                $started = microtime(true);
                $result = $check->run();
                $duration = (microtime(true) - $started) * 1000;

                if (! $result instanceof HealthCheckResult) {
                    throw new \UnexpectedValueException('Health checks must return '.HealthCheckResult::class);
                }

                $results[] = new HealthCheckResult(
                    $result->name,
                    $result->status,
                    $result->message,
                    $result->durationMs ?? $duration,
                    $result->meta,
                    $result->checkedAt ?? now()->toIso8601String(),
                );
            } catch (Throwable $exception) {
                $results[] = HealthCheckResult::critical(
                    is_string($definition) ? class_basename($definition) : 'Custom check',
                    'Health check failed. Inspect application logs for details.',
                    null,
                );

                report($exception);
            }
        }

        return $results;
    }

    public function summary(?array $only = null): array
    {
        $results = $this->run($only);
        $statuses = array_column(array_map(
            fn (HealthCheckResult $result) => ['status' => $result->status],
            $results
        ), 'status');

        $overall = match (true) {
            in_array(HealthCheckResult::CRITICAL, $statuses, true) => HealthCheckResult::CRITICAL,
            in_array(HealthCheckResult::WARNING, $statuses, true) => HealthCheckResult::WARNING,
            in_array(HealthCheckResult::UNKNOWN, $statuses, true) => HealthCheckResult::UNKNOWN,
            default => HealthCheckResult::HEALTHY,
        };

        return [
            'status' => $overall,
            'summary' => [
                'total' => count($results),
                'healthy' => count(array_filter($statuses, fn ($status) => $status === HealthCheckResult::HEALTHY)),
                'warning' => count(array_filter($statuses, fn ($status) => $status === HealthCheckResult::WARNING)),
                'critical' => count(array_filter($statuses, fn ($status) => $status === HealthCheckResult::CRITICAL)),
                'unknown' => count(array_filter($statuses, fn ($status) => $status === HealthCheckResult::UNKNOWN)),
            ],
            'checked_at' => now()->toIso8601String(),
            'checks' => $results,
        ];
    }

    public function reset(): static
    {
        $this->checks = [];

        return $this;
    }
}
