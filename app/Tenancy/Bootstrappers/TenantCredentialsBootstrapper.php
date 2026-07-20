<?php

declare(strict_types=1);

namespace App\Tenancy\Bootstrappers;

use Stancl\Tenancy\Contracts\TenancyBootstrapper;
use Stancl\Tenancy\Contracts\Tenant;
use Illuminate\Support\Facades\Config;

/**
 * Hostinger-style shared hosting gives each database its own dedicated
 * MySQL user — there's no shared "central" user with access to every
 * tenant's database. This bootstrapper swaps in that tenant's own
 * username/password (stored on the tenant row) right after
 * DatabaseTenancyBootstrapper has already swapped the database name.
 * Falls back to the central credentials if a tenant has none set yet.
 */
class TenantCredentialsBootstrapper implements TenancyBootstrapper
{
    private ?string $originalUsername = null;
    private ?string $originalPassword = null;

    public function bootstrap(Tenant $tenant): void
    {
        $this->originalUsername = Config::get('database.connections.mysql.username');
        $this->originalPassword = Config::get('database.connections.mysql.password');

        if ($tenant->db_username) {
            Config::set('database.connections.mysql.username', $tenant->db_username);
            Config::set('database.connections.mysql.password', $tenant->db_password);
            app('db')->purge('mysql');
        }
    }

    public function revert(): void
    {
        Config::set('database.connections.mysql.username', $this->originalUsername);
        Config::set('database.connections.mysql.password', $this->originalPassword);
        app('db')->purge('mysql');
    }
}