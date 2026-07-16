<?php

use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Auth\CentralLoginController;
use App\Http\Controllers\Marketing\ContactController;
use App\Http\Controllers\Marketing\MarketingController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Central app routes
|--------------------------------------------------------------------------
| routes/tenant.php ALSO defines a "/" route (the tenant landing page) with
| no host restriction of its own — so central routes must be explicitly
| bound to the configured central domain(s) via Route::domain(), or Laravel
| treats two unconstrained "GET /" routes as a plain override (whichever
| was registered last wins for ALL hosts, central included). Tenant routes
| stay unconstrained on purpose: they're the fallback for any host that
| ISN'T one of these central domains — subdomains and arbitrary custom
| domains alike.
*/
foreach (config('tenancy.central_domains', []) as $centralDomain) {
    Route::domain($centralDomain)->group(function () {

        // --- Public marketing site ---
        Route::get('/', [MarketingController::class, 'home'])->name('marketing.home');
        Route::get('/pricing', [MarketingController::class, 'pricing'])->name('marketing.pricing');
        Route::get('/offers', [MarketingController::class, 'offers'])->name('marketing.offers');
        Route::get('/about', [MarketingController::class, 'about'])->name('marketing.about');
        Route::get('/blog', [MarketingController::class, 'blogIndex'])->name('marketing.blog.index');
        Route::get('/blog/{slug}', [MarketingController::class, 'blogShow'])->name('marketing.blog.show');

        Route::get('/contact', [ContactController::class, 'show'])->name('marketing.contact');
        Route::post('/contact', [ContactController::class, 'submit'])->name('marketing.contact.submit');

        // --- Stripe webhook (central, fixed endpoint — Stripe doesn't know
        // about tenant subdomains). Must be excluded from CSRF verification;
        // see BOOTSTRAP_NOTES.md.
        Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

        // --- Customer login from the main domain: "tenant_slug.username" +
        // password. Verifies against the right tenant DB, then redirects to
        // that tenant's own domain to actually establish the session there.
        // See CentralLoginController.
        Route::middleware('guest')->group(function () {
            Route::get('/login', [CentralLoginController::class, 'show'])->name('login');
            Route::post('/login', [CentralLoginController::class, 'login']);
        });

        // --- Super Admin auth (milestone 1) — deliberately a separate
        // area/guard from the customer login above.
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('login', function () {
                return view('admin.login');
            })->middleware('guest')->name('login');

            Route::post('login', function (\Illuminate\Http\Request $request) {
                $credentials = $request->validate([
                    'email' => ['required', 'email'],
                    'password' => ['required'],
                ]);

                if (Auth::attempt($credentials, $request->boolean('remember'))) {
                    $request->session()->regenerate();

                    if (!Auth::user()->is_super_admin) {
                        Auth::logout();
                        return back()->withErrors(['email' => 'Not authorized as Super Admin.']);
                    }

                    return redirect()->route('admin.tenants.index');
                }

                return back()->withErrors(['email' => 'Invalid credentials.']);
            });

            Route::post('logout', function (\Illuminate\Http\Request $request) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('admin.login');
            })->middleware('auth')->name('logout');

            // --- Tenant management (milestones 2, 3, 4, 5) ---
            Route::middleware(['auth', 'super_admin'])->group(function () {
                Route::resource('tenants', TenantController::class)
                    ->except(['show', 'edit', 'update']);

                Route::resource('plans', PlanController::class)
                    ->only(['index', 'create', 'store', 'destroy']);
            });
        });
    });
}