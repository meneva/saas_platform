<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant\User as TenantUser;
use App\Models\TenantLoginToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TokenLoginController extends Controller
{
    /**
     * This route lives inside routes/tenant.php, so by the time we get here
     * tenancy is ALREADY initialized for the current domain (the tenant we
     * redirected to) — we just need to validate the token was actually
     * issued for THIS tenant, then log the matching user in.
     */
    public function continue(Request $request): RedirectResponse
    {
        $request->validate(['token' => ['required', 'string']]);

        $loginToken = TenantLoginToken::where('token', $request->string('token'))->first();

        $currentTenantId = tenant('id');

        if (! $loginToken || ! $loginToken->isValid() || $loginToken->tenant_id !== $currentTenantId) {
            abort(403, 'This login link is invalid or has expired.');
        }

        $user = TenantUser::find($loginToken->tenant_user_id);

        if (! $user) {
            abort(403, 'This login link is invalid or has expired.');
        }

        $loginToken->markUsed();

        Auth::guard('tenant')->login($user);
        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard');
    }
}
