<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\Stripe\StripeBillingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function __construct(private readonly StripeBillingService $stripe)
    {
    }

    public function show(Request $request): View
    {
        $tenant = tenant();
        $plans = Plan::where('is_active', true)->orderBy('price_cents')->get();

        return view('tenant.billing', [
            'tenant' => $tenant,
            'plans' => $plans,
            'checkoutResult' => $request->query('checkout'), // 'success' | 'cancel' | null
        ]);
    }

    /**
     * Creates a real Stripe Checkout Session for the chosen plan and
     * redirects the browser there. Nothing on our side is marked "active"
     * yet — that only happens once Stripe calls our webhook back after
     * payment actually succeeds (see StripeWebhookController).
     */
    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'exists:central.plans,id'],
        ]);

        $tenant = tenant();
        $plan = Plan::findOrFail($validated['plan_id']);

        if (! $plan->stripe_price_id) {
            return back()->withErrors(['plan_id' => 'This plan isn\'t connected to a Stripe price yet.']);
        }

        $session = $this->stripe->createCheckoutSession(
            $tenant,
            $plan,
            successUrl: route('tenant.billing') . '?checkout=success',
            cancelUrl: route('tenant.billing') . '?checkout=cancel',
        );

        return redirect()->away($session->url);
    }

    /**
     * Sends the tenant to Stripe's hosted Billing Portal, where they can
     * update payment methods, change plans, or cancel — no custom UI needed.
     */
    public function portal(): RedirectResponse
    {
        $tenant = tenant();

        if (! $tenant->stripe_customer_id) {
            return redirect()->route('tenant.billing')->withErrors(['plan_id' => 'No billing account yet — choose a plan first.']);
        }

        $session = $this->stripe->createBillingPortalSession(
            $tenant,
            returnUrl: route('tenant.billing'),
        );

        return redirect()->away($session->url);
    }
}
