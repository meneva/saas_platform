<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Stripe\StripeBillingService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function __construct(private readonly StripeBillingService $stripe)
    {
    }

    /**
     * This is a CENTRAL route (see routes/web.php) — Stripe doesn't know
     * about tenant subdomains, so it always posts here. The event payload
     * tells us which tenant it's about via client_reference_id/metadata,
     * which StripeBillingService resolves on the `central` connection.
     */
    public function handle(Request $request): Response
    {
        try {
            $event = $this->stripe->constructWebhookEvent(
                $request->getContent(),
                $request->header('Stripe-Signature', '')
            );
        } catch (SignatureVerificationException|\UnexpectedValueException $e) {
            Log::warning('Stripe webhook signature verification failed', ['error' => $e->getMessage()]);
            return response('Invalid signature', 400);
        }

        $this->stripe->applyEvent($event);

        return response('OK', 200);
    }
}
