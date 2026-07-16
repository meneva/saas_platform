<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Lives in the CENTRAL database. Explicit connection so it's always readable
 * even if called while a tenant's connection happens to be active.
 */
class Plan extends Model
{
    protected $connection = 'central';

    protected $fillable = [
        'name',
        'slug',
        'price_cents',
        'billing_interval', // monthly|yearly
        'features',
        'is_active',
        'trial_days',
        'stripe_price_id',
    ];

    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
        'price_cents' => 'integer',
        'trial_days' => 'integer',
    ];

    public function priceFormatted(): string
    {
        return '$' . number_format($this->price_cents / 100, 2) . '/' . ($this->billing_interval === 'yearly' ? 'yr' : 'mo');
    }
}
