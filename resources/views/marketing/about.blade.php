@extends('marketing.layout')

@section('title', 'About')
@section('description', 'Why we built database-per-tenant infrastructure, and what we believe about isolation.')

@section('content')

    <section style="padding-top: 64px;">
        <div class="container" style="max-width: 760px;">
            <p class="eyebrow">About us</p>
            <h1 style="font-size: clamp(2rem, 4vw, 2.8rem);">We think isolation should be the default, not the upgrade.</h1>
            <p class="lede" style="max-width: none; font-size: 1.1rem;">
                Most multi-tenant products start with a shared schema and a tenant_id column, because it's the
                fastest way to ship. We started from the other end: what if every tenant had a genuinely separate
                database from day one, and the plumbing to make that painless was already built?
            </p>
        </div>
    </section>

    <section>
        <div class="container" style="max-width: 760px;">
            <div class="value-grid">
                <div class="card">
                    <span class="chip">01 · isolation first</span>
                    <h3 style="margin-top: 14px;">Structural, not disciplinary</h3>
                    <p style="color: var(--muted);">A missing WHERE clause shouldn't be the only thing standing between two customers' data.</p>
                </div>
                <div class="card">
                    <span class="chip ember">02 · boring on purpose</span>
                    <h3 style="margin-top: 14px;">Provisioning should be dull</h3>
                    <p style="color: var(--muted);">Creating a tenant should feel like filling out a form, not running a deployment checklist.</p>
                </div>
                <div class="card">
                    <span class="chip violet">03 · domains are identity</span>
                    <h3 style="margin-top: 14px;">Your customer's brand, not ours</h3>
                    <p style="color: var(--muted);">A custom domain shouldn't be a "contact sales" feature — it's a DNS record.</p>
                </div>
                <div class="card">
                    <span class="chip mint">04 · billing is infrastructure</span>
                    <h3 style="margin-top: 14px;">Trials that actually end</h3>
                    <p style="color: var(--muted);">An unenforced trial is a permanently free plan with extra steps. We check on every request.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-band">
                <p class="eyebrow" style="justify-content:center;">Get in touch</p>
                <h2>Questions before you start a trial?</h2>
                <p>We read every message that comes through the contact page.</p>
                <a href="{{ route('marketing.contact') }}" class="btn btn-primary">Contact us</a>
            </div>
        </div>
    </section>

@endsection
