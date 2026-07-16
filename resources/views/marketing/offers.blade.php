@extends('marketing.layout')

@section('title', 'Offers')
@section('description', 'Current launch offers and referral discounts.')

@section('content')

    <section style="padding-top: 64px;">
        <div class="container">
            <div class="section-head center" style="max-width: 620px;">
                <p class="eyebrow">Current offers</p>
                <h2>A couple of ways to get started for less</h2>
            </div>

            <div class="offer-hero" style="margin-bottom: 24px;">
                <div>
                    <span class="chip ember" style="margin-bottom: 14px;">Launch offer</span>
                    <h3 style="margin-bottom: 8px;">3 months at 50% off any plan</h3>
                    <p style="color: var(--muted); max-width: 460px; margin: 0;">
                        For the first 100 tenants created this quarter. Applies automatically at checkout — no code needed if you sign up from this page.
                    </p>
                </div>
                <a href="{{ route('marketing.pricing') }}" class="btn btn-primary">Claim this offer</a>
            </div>

            <div class="offer-hero">
                <div>
                    <span class="chip violet" style="margin-bottom: 14px;">Referral credit</span>
                    <h3 style="margin-bottom: 8px;">Refer a team, get a free month</h3>
                    <p style="color: var(--muted); max-width: 460px; margin: 0;">
                        Share your code below. When a referred tenant subscribes to a paid plan, you both get a free month.
                    </p>
                </div>
                <div class="offer-code">REFER-{{ strtoupper(substr(md5('demo'), 0, 6)) }}</div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-band">
                <p class="eyebrow" style="justify-content:center;">Offers end when the trial does</p>
                <h2>Lock in your rate before the launch window closes.</h2>
                <a href="{{ route('marketing.pricing') }}" class="btn btn-primary">See plans</a>
            </div>
        </div>
    </section>

@endsection
