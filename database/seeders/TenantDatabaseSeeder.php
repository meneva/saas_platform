<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Tenant\LandingContent;
use Illuminate\Database\Seeder;

class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        LandingContent::create([
            'title' => 'Welcome to your new site',
            'subtitle' => 'Your tenant workspace is ready.',
            'body' => 'This landing page is being served from your own dedicated tenant database.',
        ]);
    }
}
