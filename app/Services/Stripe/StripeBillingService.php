<?php

declare(strict_types=1);

namespace App\Services\Stripe;

use App\Models\Plan;
use App\Models\Tenant;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\Customer;
use Stripe\StripeClient;
use Stripe\Webhook;

/**
 * Requires: composer require stripe/stripe-php
 * Config: config/services.php -> 'stripe' => ['key' => ..., 'secret' => ..., 'webhook_secret' => ...]
 * (see BOOTSTRAP_NOTES.md for exact env vars + config snippet)
 */
class StripeBillingService
{
    private StripeClient $client;

    public function __construct()
    {
        $this->client = new StripeClient(config('services.stripe.secret'));
    }

    /**
     * Finds or creates a Stripe Customer for this tenant, persisting the ID
     * back onto the tenant row (central connection) so we don't create
     * duplicates on repeat checkouts.
     */
    public function customerFor(Tenant $tenant): Customer
    {
        if ($tenant->stripe_customer_id) {
            return $this->client->customers->retrieve($tenant->stripe_customer_id);
        }

        $customer = $this->client->customers->create([
            'name' => $tenant->name,
            'metadata' => ['tenant_id' => $tenant->id],
        ]);

        $tenant->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }

    /**
     * Creates a Checkout Session in subscription mode for the given plan.
     * Returns the session so the caller can redirect the browser to
     * $session->url.
     */
    public function createCheckoutSession(Tenant $tenant, Plan $plan, string $successUrl, string $cancelUrl): CheckoutSession
    {
        $customer = $this->customerFor($tenant);

        return $this->client->checkout->sessions->create([
            'customer' => $customer->id,
            'mode' => 'subscription',
            'line_items' => [[
                'price' => $plan->stripe_price_id,
                'quantity' => 1,
            ]],
            'client_reference_id' => $tenant->id,
            'metadata' => ['tenant_id' => $tenant->id, 'plan_id' => (string) $plan->id],
            'subscription_data' => [
                'metadata' => ['tenant_id' => $tenant->id, 'plan_id' => (string) $plan->id],
            ],
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
        ]);
    }

    /**
     * Creates a Stripe-hosted Billing Portal session so a tenant can manage
     * or cancel their own subscription without us building that UI.
     */
    public function createBillingPortalSession(Tenant $tenant, string $returnUrl): \Stripe\BillingPortal\Session
    {
        return $this->client->billingPortal->sessions->create([
            'customer' => $tenant->stripe_customer_id,
            'return_url' => $returnUrl,
        ]);
    }

    /**
     * Verifies the webhook signature and returns the parsed Event, or throws
     * \UnexpectedValueException / \Stripe\Exception\SignatureVerificationException
     * on failure — let the controller catch these and return 4xx.
     */
    public function constructWebhookEvent(string $payload, string $signatureHeader): \Stripe\Event
    {
        return Webhook::constructEvent(
            $payload,
            $signatureHeader,
            config('services.stripe.webhook_secret')
        );
    }

    /**
     * Applies the effect of a webhook event onto our own `tenants` row.
     * Called by StripeWebhookController after signature verification.
     */
    public function applyEvent(\Stripe\Event $event): void
    {
        match ($event->type) {
            'checkout.session.completed' => $this->onCheckoutCompleted($event->data->object),
            'customer.subscription.updated' => $this->onSubscriptionUpdated($event->data->object),
            'customer.subscription.deleted' => $this->onSubscriptionDeleted($event->data->object),
            default => null, // ignore anything else we don't act on yet
        };
    }

    private function onCheckoutCompleted(CheckoutSession $session): void
    {
        $tenant = $this->resolveTenant($session->client_reference_id, $session->metadata->tenant_id ?? null);

        if (! $tenant) {
            return;
        }

        $tenant->update([
            'stripe_customer_id' => $session->customer,
            'stripe_subscription_id' => $session->subscription,
            'subscription_status' => 'active',
            'plan_id' => $session->metadata->plan_id ?? $tenant->plan_id,
        ]);
    }

    private function onSubscriptionUpdated(\Stripe\Subscription $subscription): void
    {
        $tenant = $this->resolveTenant(null, $subscription->metadata->tenant_id ?? null)
            ?? Tenant::where('stripe_subscription_id', $subscription->id)->first();

        if (! $tenant) {
            return;
        }

        $tenant->update([
            'subscription_status' => match ($subscription->status) {
                'active', 'trialing' => $subscription->status === 'trialing' ? 'trialing' : 'active',
                'past_due', 'unpaid' => 'past_due',
                'canceled', 'incomplete_expired' => 'canceled',
                default => $tenant->subscription_status,
            },
        ]);
    }

    private function onSubscriptionDeleted(\Stripe\Subscription $subscription): void
    {
        $tenant = Tenant::where('stripe_subscription_id', $subscription->id)->first();

        $tenant?->update(['subscription_status' => 'canceled']);
    }

    private function resolveTenant(?string $clientReferenceId, ?string $metadataTenantId): ?Tenant
    {
        $tenantId = $clientReferenceId ?: $metadataTenantId;

        return $tenantId ? Tenant::find($tenantId) : null;
    }
}
