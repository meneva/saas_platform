<?php

declare(strict_types=1);

namespace App\Tenancy\Bootstrappers;

use Stancl\Tenancy\Contracts\TenancyBootstrapper;
use Stancl\Tenancy\Contracts\Tenant;
use Illuminate\Support\Facades\Config;

/**
 * Something in the tenancy init pipeline creates its own "tenant" database
 * connection (copying template config from the original default connection)
 * and switches database.default to it — separately from whatever we do to
 * "mysql". So this bootstrapper patches BOTH connection names defensively,
 * then forces database.default back to "mysql" so every model is
 * guaranteed to hit the one we've configured correctly, regardless of
 * whatever else ran before this in the pipeline.
 */
class TenantCredentialsBootstrapper implements TenancyBootstrapper
{
    private array $original = [];

    public function bootstrap(Tenant $tenant): void
    {
        $this->original = [
            'default' => Config::get('database.default'),
            'mysql' => Config::get('database.connections.mysql'),
        ];

        $databaseName = $tenant->database()->getName();
        $username = $tenant->db_username ?: Config::get('database.connections.mysql.username');
        $password = $tenant->db_username ? $tenant->db_password : Config::get('database.connections.mysql.password');

        foreach (['mysql', 'tenant'] as $connectionName) {
            Config::set("database.connections.{$connectionName}.database", $databaseName);
            Config::set("database.connections.{$connectionName}.username", $username);
            Config::set("database.connections.{$connectionName}.password", $password);
            app('db')->purge($connectionName);
        }

        Config::set('database.default', 'mysql');
    }

    public function revert(): void
    {
        Config::set('database.default', $this->original['default']);
        Config::set('database.connections.mysql', $this->original['mysql']);
        app('db')->purge('mysql');
        app('db')->purge('tenant');
    }
}