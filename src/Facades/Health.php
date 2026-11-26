<?php

namespace ItmoSoft\Health\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \ItmoSoft\Health\HealthManager register(\ItmoSoft\Health\Contracts\HealthCheck|string $check)
 * @method static \ItmoSoft\Health\HealthManager registerMany(array $checks)
 * @method static array run(?array $only = null)
 * @method static array summary(?array $only = null)
 * @method static \ItmoSoft\Health\HealthManager reset()
 */
class Health extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \ItmoSoft\Health\HealthManager::class;
    }
}
