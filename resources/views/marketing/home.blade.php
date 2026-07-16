@extends('marketing.layout')

@section('title', 'Give every customer their own SaaS')
@section('description', 'Database-per-tenant infrastructure: isolated data, custom domains, and billing — without building the multi-tenant plumbing yourself.')

@section('content')

    <section class="hero">
        <div class="container" style="display:contents;">
            <div>
                <p class="eyebrow">Multi-tenant infrastructure</p>
                <h1>Give every customer<br>their own SaaS —<br>without building it twice.</h1>
                <p class="lede">
                    One codebase. One deployment. Every customer gets an isolated database,
                    their own subdomain or custom domain, and a login that just works —
                    provisioned automatically the moment you create them.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('marketing.pricing') }}" class="btn btn-primary">Start free trial</a>
                    <a href="#how-it-works" class="btn btn-ghost">See how it works</a>
                </div>
            </div>

            <div class="resolver">
                <div class="resolver-bar">
                    <div class="resolver-dots"><span></span><span></span><span></span></div>
                    <div class="resolver-url">
                        <span data-resolver-slug class="tenant-slug">acme</span><span>.yourapp.com</span>
                    </div>
                </div>
                <div class="resolver-body">
                    <div class="resolver-line"><span class="dot"></span> resolving tenant from host header…</div>
                    <div class="resolver-line"><strong>tenant_8f2a1c</strong> found — status: active</div>
                    <div class="resolver-divider"></div>
                    <div class="resolver-line"><span class="dot"></span> database connection switched</div>
                    <div class="resolver-line"><strong>mysql</strong> → isolated tenant database</div>
                    <div class="resolver-divider"></div>
                    <div class="resolver-line"><span class="dot"></span> serving tenant landing page</div>
                </div>
            </div>
        </div>
    </section>

    <section id="how-it-works">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">The provisioning sequence</p>
                <h2>From "create tenant" to a live, isolated app</h2>
            </div>
            <div class="steps">
                <div class="step">
                    <div class="step-num">01</div>
                    <h3>Create the tenant</h3>
                    <p>A name and a subdomain — that's the whole form.</p>
                </div>
                <div class="step">
                    <div class="step-num">02</div>
                    <h3>Database is provisioned</h3>
                    <p>A dedicated database is created, migrated, and seeded automatically.</p>
                </div>
                <div class="step">
                    <div class="step-num">03</div>
                    <h3>Domain is assigned</h3>
                    <p>Their subdomain works instantly; a custom domain is one DNS record away.</p>
                </div>
                <div class="step">
                    <div class="step-num">04</div>
                    <h3>Requests resolve automatically</h3>
                    <p>Every request switches to the right database — no manual routing.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="section-head center">
                <p class="eyebrow">What you get</p>
                <h2>Built for the parts that are easy to get wrong</h2>
            </div>
            <div class="feature-grid">
                <div class="card feature-card">
                    <span class="chip">isolation</span>
                    <h3>A real database per customer</h3>
                    <p style="color: var(--muted);">Not a shared table with a tenant_id column — a genuinely separate database, so exports, deletion, and backups are per-customer operations, not surgery.</p>
                </div>
                <div class="card feature-card">
                    <span class="chip ember">domains</span>
                    <h3>Subdomains and custom domains</h3>
                    <p style="color: var(--muted);">Every tenant gets a subdomain the moment they're created. Pointing their own domain at it later is a config change, not a redeploy.</p>
                </div>
                <div class="card feature-card">
                    <span class="chip violet">identity</span>
                    <h3>One login, any origin</h3>
                    <p style="color: var(--muted);">Customers can log in on their own domain, or type "company.username" on your main site — either way lands them in the right place, safely.</p>
                </div>
                <div class="card feature-card">
                    <span class="chip mint">billing</span>
                    <h3>Trials and plans, enforced</h3>
                    <p style="color: var(--muted);">Trial windows and subscription status are checked on every request — lapsed accounts land on billing, not a broken page.</p>
                </div>
                <div class="card feature-card">
                    <span class="chip">automation</span>
                    <h3>Migrations run themselves</h3>
                    <p style="color: var(--muted);">New tenant databases are migrated and seeded the moment they're created — no manual step to forget.</p>
                </div>
                <div class="card feature-card">
                    <span class="chip ember">control</span>
                    <h3>A dashboard for you, too</h3>
                    <p style="color: var(--muted);">Manage every tenant, plan, and domain from a single super-admin panel — separate from any tenant's own app.</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="section-head" style="display:flex; align-items:flex-end; justify-content:space-between; max-width:none;">
                <div>
                    <p class="eyebrow">From the blog</p>
                    <h2>Notes on building this the hard way</h2>
                </div>
                <a href="{{ route('marketing.blog.index') }}" class="btn btn-ghost">All posts</a>
            </div>
            <div class="blog-grid">
                @foreach ($posts as $post)
                    <a href="{{ route('marketing.blog.show', $post->slug) }}" class="card post-card">
                        <div class="post-cover {{ $post->cover_color }}"></div>
                        <div class="post-date">{{ $post->published_at->format('M j, Y') }}</div>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ $post->excerpt }}</p>
                        <span class="read-more">Read post →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <div class="cta-band">
                <p class="eyebrow" style="justify-content:center;">Ready when you are</p>
                <h2>Your first tenant can be live in minutes.</h2>
                <p>Start on the free trial — no credit card until you pick a plan.</p>
                <a href="{{ route('marketing.pricing') }}" class="btn btn-primary">See pricing</a>
            </div>
        </div>
    </section>

@endsection
