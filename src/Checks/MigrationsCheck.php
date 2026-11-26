<?php

namespace ItmoSoft\Health\Checks;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ItmoSoft\Health\Contracts\HealthCheck;
use ItmoSoft\Health\DTOs\HealthCheckResult;
use Throwable;

class MigrationsCheck implements HealthCheck
{
    public function name(): string
    {
        return 'migrations';
    }

    public function run(): HealthCheckResult
    {
        if (! config('health.database.check_migrations', true)) {
            return HealthCheckResult::unknown('migrations', 'Migration check is disabled.');
        }

        try {
            if (! Schema::hasTable('migrations')) {
                return HealthCheckResult::warning('migrations', 'Migrations table does not exist yet.');
            }

            $ran = DB::table('migrations')->count();
            $pending = 0;

            // Laravel's migrator provides the authoritative pending migration list.
            $repository = app('migration.repository');
            $files = app('migrator')->getMigrationFiles(database_path('migrations'));
            $ranNames = $repository->getRan();
            $pending = count(array_diff(array_keys($files), $ranNames));

            return $pending === 0
                ? HealthCheckResult::healthy('migrations', 'No pending application migrations.', null, [
                    'ran' => $ran,
                    'pending' => 0,
                ])
                : HealthCheckResult::warning('migrations', 'Pending application migrations were detected.', null, [
                    'ran' => $ran,
                    'pending' => $pending,
                ]);
        } catch (Throwable $exception) {
            report($exception);

            return HealthCheckResult::unknown('migrations', 'Migration status could not be determined.');
        }
    }
}
