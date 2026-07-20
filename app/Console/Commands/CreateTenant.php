<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Console\Command;

class CreateTenant extends Command
{
    protected $signature = 'tenant:create {name} {subdomain} {--custom-domain=} {--plan=}';

    protected $description = 'Create a tenant, assign a domain, and provision its database (migrate + seed).';

    public function handle(): int
    {
        $name = $this->argument('name');
        $subdomain = $this->argument('subdomain');
        $customDomain = $this->option('custom-domain');
        $centralDomain = config('tenancy.central_domains')[0];

        $plan = $this->option('plan') ? Plan::where('slug', $this->option('plan'))->first() : null;
        $slug = Tenant::generateSlugFrom($name);

        $tenant = Tenant::create([
            'id' => $slug,
            'name' => $name,
            'slug' => $slug,
            'status' => 'active',
            'plan_id' => $plan?->id,
            'subscription_status' => 'trialing',
            'trial_ends_at' => now()->addDays($plan?->trial_days ?? 14),
        ]);

        $tenant->domains()->create(['domain' => "{$subdomain}.{$centralDomain}"]);

        if ($customDomain) {
            $tenant->domains()->create(['domain' => $customDomain]);
        }

        $this->info("Tenant '{$name}' created (id: {$tenant->id}, login id: {$tenant->slug}).");
        $this->info("Domain: {$subdomain}.{$centralDomain}");
        $this->comment('Database creation/migration/seeding is queued — check `queue` container logs.');

        return self::SUCCESS;
    }
}
