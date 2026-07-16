<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TenantLoginToken;
use App\Models\Tenant\User as TenantUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class CentralLoginController extends Controller
{
    public function show(): View
    {
        return view('auth.central-login');
    }

    /**
     * Accepts a single "login" field formatted as "<tenant_slug>.<username>"
     * plus a password. We never reveal whether the failure was "unknown
     * tenant" vs "unknown user" vs "wrong password" — always the same
     * generic message, to avoid leaking which tenant slugs exist.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'central-login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => "Too many attempts. Try again in {$seconds} seconds."]);
        }

        [$tenantSlug, $username] = $this->splitLogin($request->string('login')->toString());

        $genericError = ['login' => 'Those credentials don\'t match any account.'];

        if ($tenantSlug === null || $username === null) {
            RateLimiter::hit($throttleKey);
            return back()->withInput($request->only('login'))->withErrors([
                'login' => 'Enter your login as "yourcompany.username".',
            ]);
        }

        $tenant = Tenant::where('slug', $tenantSlug)->first();

        if (! $tenant || ! $tenant->isActive()) {
            RateLimiter::hit($throttleKey);
            return back()->withInput($request->only('login'))->withErrors($genericError);
        }

        // Briefly switch DB connection into this tenant to check credentials
        // against ITS users table, then immediately switch back.
        tenancy()->initialize($tenant);

        $user = TenantUser::where('username', $username)->first();
        $passwordOk = $user && Hash::check($request->string('password'), $user->password);

        tenancy()->end();

        if (! $passwordOk) {
            RateLimiter::hit($throttleKey);
            return back()->withInput($request->only('login'))->withErrors($genericError);
        }

        RateLimiter::clear($throttleKey);

        $token = TenantLoginToken::issue($tenant->id, $user->id);

        return redirect()->away(
            $tenant->primaryDomainUrl() . '/auth/continue?token=' . $token->token
        );
    }

    /**
     * Splits "acme.jane" into ["acme", "jane"]. Only the FIRST dot is
     * significant, so usernames containing dots still work.
     */
    private function splitLogin(string $login): array
    {
        if (! str_contains($login, '.')) {
            return [null, null];
        }

        [$slug, $username] = explode('.', $login, 2);

        if ($slug === '' || $username === '') {
            return [null, null];
        }

        return [$slug, $username];
    }
}
