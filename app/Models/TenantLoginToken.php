<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Why this exists:
 *
 * A user can log in from the CENTRAL domain by typing "tenant.username" +
 * password. We can verify those credentials by briefly switching into the
 * tenant's database — but we can't just "log them in" on the central domain,
 * because:
 *   1. The tenant's `users` table only exists in the tenant DB, and normal
 *      requests to the tenant's own domain won't have a central-domain
 *      session cookie available (different domain => different cookie jar,
 *      especially for custom domains like www.acme.com).
 *   2. We don't want a tenant-guard session persisted under the central
 *      domain's cookie anyway — it would be meaningless on the next request.
 *
 * So: verify credentials centrally, mint a short-lived single-use token tied
 * to (tenant_id, tenant_user_id), then redirect the browser to
 * https://{tenant-domain}/auth/continue?token=... where a route (already
 * inside the tenant's own domain + session) exchanges the token for a real
 * `Auth::guard('tenant')->login($user)` session.
 */
class TenantLoginToken extends Model
{
    protected $connection = 'central';

    protected $table = 'tenant_login_tokens';

    public $timestamps = false;

    protected $fillable = [
        'token',
        'tenant_id',
        'tenant_user_id',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public static function issue(string $tenantId, int $tenantUserId, int $ttlSeconds = 60): self
    {
        return static::create([
            'token' => Str::random(64),
            'tenant_id' => $tenantId,
            'tenant_user_id' => $tenantUserId,
            'expires_at' => Carbon::now()->addSeconds($ttlSeconds),
        ]);
    }

    public function isValid(): bool
    {
        return is_null($this->used_at) && $this->expires_at->isFuture();
    }

    public function markUsed(): void
    {
        $this->update(['used_at' => Carbon::now()]);
    }
}
