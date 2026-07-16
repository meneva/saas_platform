# Wiring notes (apply after copying app-scaffold/ into your fresh Laravel app)

These are the small edits `tenancy:install` doesn't fully automate for you on
Laravel 11's slim `bootstrap/app.php` structure — now including tenant auth
and billing (Phase 2 additions).

## 1. `bootstrap/app.php`

```php
<?php

use App\Http\Middleware\EnsureUserIsSuperAdmin;
use App\Http\Middleware\EnsureTenantSubscribed;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Tenant routes are registered separately (not under the default
            // web group) so we can attach the tenancy-initializing middleware
            // ourselves in routes/tenant.php, per stancl/tenancy's docs.
            \Illuminate\Support\Facades\Route::middleware('web')
                ->group(__DIR__.'/../routes/tenant.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'super_admin' => EnsureUserIsSuperAdmin::class,
            'tenant_subscribed' => EnsureTenantSubscribed::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

> `routes/tenant.php` already lists `InitializeTenancyByDomain` and
> `PreventAccessFromCentralDomains` in its route group — just make sure the
> file gets loaded via the `then:` callback above.

## 2. `bootstrap/providers.php`

```php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\TenancyServiceProvider::class,
];
```

## 3. `composer.json`

```bash
composer require stancl/tenancy
composer require stripe/stripe-php
```

## 4. Migration ordering — don't skip this

`add_billing_fields_to_tenants_table.php` runs `Schema::table('tenants', ...)`,
which only works if it runs *after* `stancl/tenancy`'s own
`xxxx_create_tenants_table.php` (created by `php artisan tenancy:install`,
stamped with whatever date you ran that on). Laravel runs migrations in
filename order, so if you literally use the `2024_01_02_000001_...` filename
from this scaffold and you ran `tenancy:install` on, say, a 2026 date, the
create-table migration would sort *after* mine and the alter would fail.

Fix: re-stamp the file with the current timestamp right after copying it in
(see README.md step 5) — `mv ... $(date +%Y_%m_%d_%H%M%S)_add_billing_fields_to_tenants_table.php`.
`create_plans_table.php` has no such dependency and is safe to leave as-is.

## 5. `config/database.php` — add a dedicated `central` connection

**This is important and new.** `DatabaseTenancyBootstrapper` swaps the config
of the connection named in `config('tenancy.database.central_connection')`
(historically people leave that pointed at `mysql`, which then gets its
host/database silently swapped whenever a tenant is initialized). Central
models we now need to query *during* tenant context — `Tenant`, `Domain`,
`Plan`, `TenantLoginToken`, the super-admin `User` — must NOT live on that
swappable connection.

Add a second connection, identical credentials, different name, and point
`tenancy.database.central_connection` (already done in `config/tenancy.php`)
at it:

```php
// config/database.php — inside 'connections' =>

'central' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'central'),
    'username' => env('DB_USERNAME', 'root'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'strict' => true,
],
```

`mysql` (the default connection) is left exactly as Laravel ships it — that's
the one `DatabaseTenancyBootstrapper` repoints to each tenant's own database
per request.

## 6. `app/Models/User.php` — pin it to the `central` connection

```php
class User extends Authenticatable
{
    protected $connection = 'central';
    // ...
}
```

Without this, a super admin lookup that happens to run while a tenant is
initialized (e.g. inside a queued job, or a bug in middleware ordering) would
silently query the *tenant's* `users` table instead of the central one.

## 7. `config/auth.php` — add the `tenant` guard/provider

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users', // central super admins — unchanged
    ],

    'tenant' => [
        'driver' => 'session',
        'provider' => 'tenant_users',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    'tenant_users' => [
        'driver' => 'eloquent',
        'model' => App\Models\Tenant\User::class,
    ],
],

'passwords' => [
    'users' => [
        'provider' => 'users',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
    ],

    // Used by Password::broker('tenants') in ForgotPasswordController /
    // ResetPasswordController. The `password_reset_tokens` table this points
    // at lives in each TENANT's own database (see the tenant migration),
    // since it's swapped along with everything else once tenancy is active.
    'tenants' => [
        'provider' => 'tenant_users',
        'table' => 'password_reset_tokens',
        'expire' => 60,
        'throttle' => 60,
    ],
],
```

This is what lets `Auth::guard('tenant')` and the `auth:tenant` /
`guest:tenant` middleware work in `routes/tenant.php`, fully separate from the
central `web` guard used by the Super Admin panel. The `passwords.tenants`
broker is what `Password::broker('tenants')` in the forgot/reset password
controllers resolves against.

## 8. `config/services.php` — Stripe credentials

```php
'stripe' => [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
    'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
],
```

```bash
composer require stripe/stripe-php
```

Then in the Stripe Dashboard: create a Product per plan (Starter/Pro/Enterprise),
copy each recurring Price ID into `STRIPE_PRICE_STARTER` /
`STRIPE_PRICE_PRO` / `STRIPE_PRICE_ENTERPRISE` in `.env`, and re-run
`php artisan db:seed --class=PlansSeeder` so the `plans` rows pick them up.

For local development, forward webhooks with the Stripe CLI:

```bash
stripe listen --forward-to saas.localhost/stripe/webhook
```

Copy the `whsec_...` it prints into `STRIPE_WEBHOOK_SECRET`.

## 9. `bootstrap/app.php` — exclude the Stripe webhook from CSRF

Stripe posts to `/stripe/webhook` with no CSRF token (it can't have one), so
exclude that one route from CSRF verification:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'super_admin' => EnsureUserIsSuperAdmin::class,
        'tenant_subscribed' => EnsureTenantSubscribed::class,
    ]);

    $middleware->validateCsrfTokens(except: [
        'stripe/webhook',
    ]);
})
```

## 10. Register the CLI commands

Laravel 11 auto-discovers `app/Console/Commands`, so these work with no extra
registration:

```bash
php artisan tenant:create "Acme Inc" acme --plan=pro
php artisan tenant:prune-login-tokens
```

Add the prune command to your scheduler in `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

Schedule::command('tenant:prune-login-tokens')->hourly();
```

(The `scheduler` container in `docker-compose.yml` already runs
`php artisan schedule:run` every minute.)

## 11. Run order on a fresh machine

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate                       # central DB
docker compose exec app php artisan db:seed --class=SuperAdminSeeder
docker compose exec app php artisan db:seed --class=PlansSeeder    # do this before creating tenants
docker compose exec app php artisan db:seed --class=PostsSeeder    # sample blog content
docker compose exec app php artisan tenant:create "Acme Inc" acme --plan=pro

# separate terminal, optional but needed for real Checkout callbacks locally:
stripe listen --forward-to saas.localhost/stripe/webhook
```

Then:

- `http://saas.localhost` → marketing homepage (pricing, offers, blog, about, contact all linked from nav/footer)
- `http://acme.saas.localhost` → seeded landing page (milestones 3,4,6,7,8)
- `http://acme.saas.localhost/register` → create a tenant user
- `http://acme.saas.localhost/login` → log in directly on the tenant's own domain
- `http://acme.saas.localhost/forgot-password` → tenant password reset
- `http://acme.saas.localhost/billing` → real Stripe Checkout (once price IDs are set) + Billing Portal link
- `http://saas.localhost/login` → **central login**: type `acme.<username>` +
  password, get redirected to `acme.saas.localhost/auth/continue?token=...`
  and land on the dashboard already authenticated
- `http://saas.localhost/admin/login` → Super Admin (`admin@saas.localhost` / `password`)

## 12. How the `tenant.username` central login actually works

1. `CentralLoginController@login` splits `"acme.jane"` on the first dot.
2. Looks up `Tenant::where('slug', 'acme')` on the untouched `central`
   connection.
3. Calls `tenancy()->initialize($tenant)` — this is the ONLY place central
   code briefly borrows the swappable `mysql` connection on purpose — checks
   the password against that tenant's `users` table, then `tenancy()->end()`
   immediately reverts it.
4. On success, mints a single-use, 60-second `TenantLoginToken` (stored on the
   `central` connection, so it's readable both before and after tenancy is
   initialized again on the other end).
5. Redirects the browser to the tenant's own domain
   (`$tenant->primaryDomainUrl()`) with `?token=...`.
6. `TokenLoginController@continue` in `routes/tenant.php` — now running with
   tenancy already initialized by `InitializeTenancyByDomain` for that
   domain — validates the token belongs to *this* tenant, logs the matching
   `App\Models\Tenant\User` into the `tenant` guard, and redirects to the
   dashboard.

This pattern (verify centrally → single-use redirect token → establish the
real session on the tenant's own origin) is deliberately similar to how
Slack/Notion-style "type your workspace, we'll find it" logins work, and it's
required here because tenant custom domains (milestone 5) mean a shared
central-domain cookie can't reach every tenant anyway.

## 13. Phase 2 billing — what's wired up

Real, end to end:
- `plans` table (with `stripe_price_id`) + `Plan` model (central)
- `tenants.plan_id` / `subscription_status` / `trial_ends_at` /
  `stripe_customer_id` / `stripe_subscription_id`
- `EnsureTenantSubscribed` middleware, redirecting a lapsed tenant to
  `/billing` instead of the app
- `StripeBillingService` — creates/reuses a Stripe Customer per tenant,
  starts a Checkout Session in subscription mode, creates Billing Portal
  sessions, and verifies + applies webhook events
- `StripeWebhookController` (central `/stripe/webhook`) handling
  `checkout.session.completed`, `customer.subscription.updated`, and
  `customer.subscription.deleted` — this is the ONLY place that actually
  flips a tenant to `active`/`past_due`/`canceled`. `BillingController@subscribe`
  never marks anything active itself; it just starts the Checkout Session
  and waits for Stripe to confirm.
- Admin plan management (`/admin/plans`)
- Tenant-facing `/billing` page (plan picker → real Checkout) and
  `/billing/portal` (Stripe-hosted subscription management/cancellation)

Still on you before going live:
- Create the actual Products/Prices in the Stripe Dashboard and fill in
  `STRIPE_PRICE_*` env vars (see §8).
- Decide what happens on `past_due` beyond the existing middleware redirect —
  e.g. a dunning email via Stripe's built-in retry emails, or your own.
- Test the full loop with `stripe trigger checkout.session.completed` and
  `stripe listen` before trusting it with real cards.
  `canceled`.
