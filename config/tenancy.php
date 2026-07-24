<?php

declare(strict_types=1);

use Stancl\Tenancy\Database\Models\Tenant;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Bootstrappers;
use Stancl\Tenancy\Jobs;
use Stancl\Tenancy\Listeners;
use Stancl\Tenancy\Events;
use Stancl\Tenancy\Middleware;

return [

    'tenant_model' => \App\Models\Tenant::class,
    'id_generator' => Stancl\Tenancy\UUIDGenerator::class,

    'domain_model' => Domain::class,

    /*
     * Requests to these hosts are served by the CENTRAL app (e.g. the Super
     * Admin panel), never routed to a tenant. Milestone 6 depends on this
     * list being correct — everything else falls through to tenant resolution.
     */
    'central_domains' => explode(',', env('TENANCY_CENTRAL_DOMAINS', 'saas.localhost')),

    'bootstrappers' => [
        // This is what performs milestone 7: swapping the DB connection,
        // cache prefix, filesystem root, and (if enabled) redis prefix to the
        // current tenant automatically for the duration of the request.
        Bootstrappers\DatabaseTenancyBootstrapper::class,
        \App\Tenancy\Bootstrappers\TenantCredentialsBootstrapper::class,
        //Bootstrappers\CacheTenancyBootstrapper::class,
        Bootstrappers\FilesystemTenancyBootstrapper::class,
        Bootstrappers\QueueTenancyBootstrapper::class,
        // Bootstrappers\RedisTenancyBootstrapper::class, // needs phpredis, enabled in Dockerfile
    ],

    /*
     * Every tenant gets a fully separate database ("database per tenant").
     * `template_tenant_connection` lets you point at a specific DB connection
     * to clone config from — leave null to use the default `mysql` connection
     * as the template.
     */
    'database' => [
        // NOTE: 'central' is a distinct connection name from the default
        // 'mysql' one (see config/database.php + BOOTSTRAP_NOTES.md). Only
        // 'mysql' gets its host/database swapped per-request by
        // DatabaseTenancyBootstrapper — 'central' always points at the
        // landlord DB, so Tenant/Domain/Plan/User models stay queryable
        // even while a tenant's connection is active.
        'central_connection' => 'central',
        'template_tenant_connection' => null,
        'prefix' => 'u524370474_',
        'suffix' => '',

        'managers' => [
            'mysql' => Stancl\Tenancy\TenantDatabaseManagers\MySQLDatabaseManager::class,
        ],
    ],

    'cache' => [
        'tag_base' => 'tenant',
    ],

    'filesystem' => [
        'suffix_base' => 'tenant',
        'disks' => [
            'local',
            'public',
        ],
        'root_override' => [
            'local' => '%storage_path%/app/',
            'public' => '%storage_path%/app/public/',
        ],
        'suffix_storage_path' => true,
        'asset_helper_tenancy' => true,
    ],

    'features' => [
        // Stancl\Tenancy\Features\UserImpersonation::class,
        // Stancl\Tenancy\Features\TelescopeTag::class,
    ],

    'migration_parameters' => [
        '--force' => true,
        '--path' => [database_path('migrations/tenant')],
        '--realpath' => true,
    ],

    'seeder_parameters' => [
        '--class' => 'TenantDatabaseSeeder',
        '--force' => true,
    ],

    /*
     * This is what implements milestones 3 & 4: when a Tenant model is
     * created, this pipeline runs in order — create the database, migrate
     * it, seed it — as queued jobs so tenant creation doesn't block the
     * admin's HTTP request.
     */
    'events' => [
        Events\TenantCreated::class => [
            //Jobs\CreateDatabase::class, // skip it because shared hosting restricts Database creation via command
            Jobs\MigrateDatabase::class,
            Jobs\SeedDatabase::class,
        ],
        Events\TenantDeleted::class => [
            Jobs\DeleteDatabase::class,
        ],
        Events\TenancyInitialized::class => [
            Listeners\BootstrapTenancy::class,
        ],
        Events\TenancyEnded::class => [
            Listeners\RevertToCentralContext::class,
        ],

        Events\SavingTenant::class => [],
        Events\TenantSaved::class => [],
        Events\CreatingTenant::class => [],
        Events\DatabaseCreated::class => [],
        Events\DatabaseMigrated::class => [],
        Events\DatabaseSeeded::class => [],
        Events\DeletingTenant::class => [],
        Events\DatabaseDeleted::class => [],
        Events\InitializingTenancy::class => [],
        Events\EndingTenancy::class => [],
        Events\BootstrappingTenancy::class => [],
        Events\TenancyBootstrapped::class => [],
        Events\RevertingToCentralContext::class => [],
        Events\RevertedToCentralContext::class => [],
    ],

];
