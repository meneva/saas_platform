<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantSubscribed
{
    /**
     * Runs AFTER tenancy is initialized (routes/tenant.php), so tenant()
     * reflects the current tenant. Billing routes themselves must be
     * excluded from this middleware or admins could never pay to unlock.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = tenant();

        if ($tenant && ! $tenant->hasActiveSubscription()) {
            return redirect()->route('tenant.billing')
                ->with('status', 'Your trial has ended — choose a plan to continue.');
        }

        return $next($request);
    }
}
