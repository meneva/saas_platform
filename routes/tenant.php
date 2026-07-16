<?php

use App\Http\Controllers\Tenant\Auth\ForgotPasswordController;
use App\Http\Controllers\Tenant\Auth\LoginController;
use App\Http\Controllers\Tenant\Auth\RegisterController;
use App\Http\Controllers\Tenant\Auth\ResetPasswordController;
use App\Http\Controllers\Tenant\Auth\TokenLoginController;
use App\Http\Controllers\Tenant\BillingController;
use App\Http\Controllers\Tenant\DashboardController;
use App\Http\Controllers\Tenant\LandingController;
use App\Http\Middleware\EnsureTenantSubscribed;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant routes
|--------------------------------------------------------------------------
| Any request whose Host header is NOT in TENANCY_CENTRAL_DOMAINS lands here.
|
| InitializeTenancyByDomain: resolves the Tenant from the domains table for
| the current Host header (milestone 6), then fires TenancyInitialized,
| which runs the bootstrappers in config/tenancy.php — swapping the DB
| connection (and cache/filesystem/queue) to the tenant's own database
| (milestone 7).
|
| PreventAccessFromCentralDomains: safety net so central-domain requests
| never accidentally get treated as a tenant.
*/
Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    Route::get('/', [LandingController::class, 'index'])->name('tenant.landing');

    // --- Tenant auth (direct visit to acme.saas.localhost/login) ---
    Route::middleware('guest:tenant')->group(function () {
        Route::get('/login', [LoginController::class, 'show'])->name('tenant.login');
        Route::post('/login', [LoginController::class, 'login']);
        Route::get('/register', [RegisterController::class, 'show'])->name('tenant.register');
        Route::post('/register', [RegisterController::class, 'register']);

        Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('tenant.password.request');
        Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('tenant.password.email');
        Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('tenant.password.reset');
        Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('tenant.password.update');
    });

    Route::post('/logout', [LoginController::class, 'logout'])
        ->middleware('auth:tenant')
        ->name('tenant.logout');

    // --- Cross-domain handoff from the central "tenant.username" login ---
    // No auth middleware here on purpose: the token itself IS the proof of
    // identity for this one request.
    Route::get('/auth/continue', [TokenLoginController::class, 'continue'])
        ->name('tenant.auth.continue');

    // --- Billing (excluded from EnsureTenantSubscribed so a lapsed tenant
    // can still get to the page that lets them pay) ---
    Route::middleware('auth:tenant')->group(function () {
        Route::get('/billing', [BillingController::class, 'show'])->name('tenant.billing');
        Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('tenant.billing.subscribe');
        Route::get('/billing/portal', [BillingController::class, 'portal'])->name('tenant.billing.portal');
    });

    // --- Protected app area ---
    Route::middleware(['auth:tenant', EnsureTenantSubscribed::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('tenant.dashboard');
    });
});
