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

        tenancy()->initialize($tenant);

        $this->info('After tenancy()->initialize():');
        $this->info('  connection database: ' . config('database.connections.mysql.database'));
        $this->info('  connection username: ' . config('database.connections.mysql.username'));

        try {
            DB::connection('mysql')->getPdo();
            $this->info('  PDO connection: SUCCESS');
        } catch (\Exception $e) {
            $this->error('  PDO connection FAILED: ' . $e->getMessage());
        }

        return self::SUCCESS;
    }
}