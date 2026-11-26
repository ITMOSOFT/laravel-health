<?php

namespace ItmoSoft\Health\DTOs;

use JsonSerializable;

final class HealthCheckResult implements JsonSerializable
{
    public const HEALTHY = 'healthy';
    public const WARNING = 'warning';
    public const CRITICAL = 'critical';
    public const UNKNOWN = 'unknown';

    public function __construct(
        public readonly string $name,
        public readonly string $status,
        public readonly string $message,
        public readonly ?float $durationMs = null,
        public readonly array $meta = [],
        public readonly ?string $checkedAt = null,
    ) {
    }

    public static function healthy(string $name, string $message, ?float $durationMs = null, array $meta = []): self
    {
        return new self($name, self::HEALTHY, $message, $durationMs, $meta, now()->toIso8601String());
    }

    public static function warning(string $name, string $message, ?float $durationMs = null, array $meta = []): self
    {
        return new self($name, self::WARNING, $message, $durationMs, $meta, now()->toIso8601String());
    }

    public static function critical(string $name, string $message, ?float $durationMs = null, array $meta = []): self
    {
        return new self($name, self::CRITICAL, $message, $durationMs, $meta, now()->toIso8601String());
    }

    public static function unknown(string $name, string $message, ?float $durationMs = null, array $meta = []): self
    {
        return new self($name, self::UNKNOWN, $message, $durationMs, $meta, now()->toIso8601String());
    }

    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'status' => $this->status,
            'message' => $this->message,
            'duration_ms' => $this->durationMs,
            'meta' => $this->meta,
            'checked_at' => $this->checkedAt,
        ];
    }
}
