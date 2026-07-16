@extends('marketing.layout')

@section('title', 'Pricing')
@section('description', 'Simple per-tenant pricing. Every plan starts on a free trial.')

@section('content')

    <section style="padding-top: 64px;">
        <div class="container">
            <div class="section-head center" style="max-width: 620px;">
                <p class="eyebrow">Pricing</p>
                <h2>One plan per tenant. No usage surprises.</h2>
                <p class="lede" style="margin: 0 auto;">Every plan includes an isolated database, unlimited subdomains, and one custom domain. Trials run automatically — no card required to start.</p>
            </div>

            <div class="pricing-grid">
                @foreach ($plans as $plan)
                    <div class="plan-card {{ $plan->slug === 'pro' ? 'featured' : '' }}">
                        <div class="plan-name">{{ $plan->name }}</div>
                        <div class="plan-price">{{ '$' . number_format($plan->price_cents / 100, 0) }}<span>/{{ $plan->billing_interval === 'yearly' ? 'yr' : 'mo' }}</span></div>
                        <div class="plan-trial">{{ $plan->trial_days }}-day free trial</div>
                        <ul class="plan-features">
                            @foreach ($plan->features ?? [] as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('marketing.contact') }}?plan={{ $plan->slug }}" class="btn btn-primary btn-block">Start with {{ $plan->name }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="section-head center">
                <p class="eyebrow">Common questions</p>
                <h2>Before you start a trial</h2>
            </div>
            <div class="value-grid" style="max-width: 820px; margin: 0 auto;">
                <div class="card">
                    <h3>What happens when a trial ends?</h3>
                    <p style="color: var(--muted);">The tenant's app redirects to a billing page instead of the dashboard. Nothing is deleted — choosing a plan picks up right where the trial left off.</p>
                </div>
                <div class="card">
                    <h3>Can I bring my own domain?</h3>
                    <p style="color: var(--muted);">Yes — every plan includes at least one custom domain in addition to your free subdomain.</p>
                </div>
                <div class="card">
                    <h3>Is my data really isolated?</h3>
                    <p style="color: var(--muted);">Each tenant gets a dedicated database, not a shared table with a tenant column. Exports and deletion are per-tenant operations.</p>
                </div>
                <div class="card">
                    <h3>Can I change plans later?</h3>
                    <p style="color: var(--muted);">Yes, any time, from the billing page inside your tenant dashboard — handled through a secure Stripe checkout.</p>
                </div>
            </div>
        </div>
    </section>

@endsection
