<?php

declare(strict_types=1);

namespace App\Models;

use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;

/**
 * @property string $id
 * @property string $name
 * @property string $slug            Stable identifier used for the "tenant.username" central login — independent of domains, so it survives custom-domain changes.
 * @property string $status          active|suspended
 * @property int|null $plan_id
 * @property string|null $subscription_status  trialing|active|past_due|canceled
 * @property \Illuminate\Support\Carbon|null $trial_ends_at
 */
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    protected $casts = [
        'data' => 'array',
        'trial_ends_at' => 'datetime',
    ];

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * The tenant's "main" domain — used when redirecting a user back to
     * their tenant after a successful central `tenant.username` login.
     */
    public function primaryDomainUrl(): string
    {
        $domain = $this->domains->first()?->domain;

        return 'http://' . $domain; // switch to https:// once TLS is terminated in front of nginx
    }

    public function plan(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function isOnTrial(): bool
    {
        return $this->subscription_status === 'trialing'
            && $this->trial_ends_at
            && $this->trial_ends_at->isFuture();
    }

    public function hasActiveSubscription(): bool
    {
        return $this->subscription_status === 'active' || $this->isOnTrial();
    }

    public static function generateSlugFrom(string $name): string
    {
        $base = \Illuminate\Support\Str::slug($name, '');
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}" . $i++;
        }

        return $slug;
    }

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'status',
            'plan_id',
            'subscription_status',
            'trial_ends_at',
            'stripe_customer_id',
            'stripe_subscription_id',
            'db_username',
            'db_password',
        ];
    }
}
