<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['name' => 'Starter', 'slug' => 'starter', 'price_cents' => 900, 'trial_days' => 14, 'features' => ['1 user', 'Basic support'], 'stripe_price_id' => env('STRIPE_PRICE_STARTER')],
            ['name' => 'Pro', 'slug' => 'pro', 'price_cents' => 2900, 'trial_days' => 14, 'features' => ['10 users', 'Priority support', 'Custom domain'], 'stripe_price_id' => env('STRIPE_PRICE_PRO')],
            ['name' => 'Enterprise', 'slug' => 'enterprise', 'price_cents' => 9900, 'trial_days' => 30, 'features' => ['Unlimited users', 'Dedicated support', 'SLA'], 'stripe_price_id' => env('STRIPE_PRICE_ENTERPRISE')],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
