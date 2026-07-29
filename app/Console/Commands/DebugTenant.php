<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DebugTenant extends Command
{
    protected $signature = 'tenant:debug {slug}';
    protected $description = 'Print tenant DB credential wiring and test the connection';

    public function handle(): int
    {
        $tenant = Tenant::find($this->argument('slug'));

        if (! $tenant) {
            $this->error('Tenant not found.');
            return self::FAILURE;
        }

        $this->info('db_username: ' . ($tenant->db_username ?: '(empty)'));
        $this->info('db_password: ' . ($tenant->db_password ? strlen($tenant->db_password) . ' chars set' : '(empty)'));

        $this->info('BEFORE tenancy()->initialize():');
        $this->info('  database.default: ' . config('database.default'));
        $this->info('  configured connections: ' . implode(', ', array_keys(config('database.connections'))));

        tenancy()->initialize($tenant);

        $this->info('AFTER tenancy()->initialize():');
        $this->info('  database.default: ' . config('database.default'));
        $this->info('  configured connections: ' . implode(', ', array_keys(config('database.connections'))));
        $this->info('  mysql database: ' . config('database.connections.mysql.database'));
        $this->info('  mysql username: ' . config('database.connections.mysql.username'));

        // Whatever the App\Models\Tenant\User model actually resolves to:
        $userModel = new \App\Models\Tenant\User;
        $this->info('  Tenant\User connection name: ' . ($userModel->getConnectionName() ?? '(default/null)'));

        try {
            DB::connection($userModel->getConnectionName())->getPdo();
            $this->info('  PDO connection: SUCCESS');
        } catch (\Exception $e) {
            $this->error('  PDO connection FAILED: ' . $e->getMessage());
        }

        return self::SUCCESS;
    }
}