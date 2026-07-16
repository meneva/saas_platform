<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * stancl/tenancy's own create_tenants_table migration only creates
     * `id`, `data` (json), and timestamps — `name` and `status` are OUR
     * custom columns (see Tenant::getCustomColumns()), so this migration
     * has to create them too, not just the billing/Stripe fields.
     */
    public function up(): void
    {
        Schema::connection('central')->table('tenants', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->string('slug')->unique()->after('name');
            $table->string('status')->default('active')->after('slug');
            $table->foreignId('plan_id')->nullable()->after('status')
                ->constrained('plans')->nullOnDelete();
            $table->string('subscription_status')->default('trialing')->after('plan_id');
            $table->timestamp('trial_ends_at')->nullable()->after('subscription_status');
            $table->string('stripe_customer_id')->nullable()->after('trial_ends_at');
            $table->string('stripe_subscription_id')->nullable()->after('stripe_customer_id');
        });
    }

    public function down(): void
    {
        Schema::connection('central')->table('tenants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('plan_id');
            $table->dropColumn(['name', 'slug', 'status', 'subscription_status', 'trial_ends_at', 'stripe_customer_id', 'stripe_subscription_id']);
        });
    }
};
