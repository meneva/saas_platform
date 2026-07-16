<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) · {{ config('app.name') }}</title>
    <meta name="description" content="@yield('description', 'Launch a multi-tenant SaaS with isolated databases per customer, custom domains, and billing built in.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/marketing.css') }}">
</head>
<body>

    <header class="site-header">
        <div class="container nav">
            <a href="{{ route('marketing.home') }}" class="brand">
                <span class="brand-mark"></span>
                {{ config('app.name') }}
            </a>

            <nav class="nav-links">
                <a href="{{ route('marketing.pricing') }}">Pricing</a>
                <a href="{{ route('marketing.offers') }}">Offers</a>
                <a href="{{ route('marketing.blog.index') }}">Blog</a>
                <a href="{{ route('marketing.about') }}">About</a>
                <a href="{{ route('marketing.contact') }}">Contact</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('login') }}" class="btn-ghost btn">Log in</a>
                <a href="{{ route('marketing.pricing') }}" class="btn btn-primary">Start free</a>
                <button class="nav-toggle" aria-label="Menu">☰</button>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a href="{{ route('marketing.home') }}" class="brand" style="margin-bottom: 12px;">
                        <span class="brand-mark"></span>{{ config('app.name') }}
                    </a>
                    <p style="color: var(--muted); font-size: 0.9rem; max-width: 280px;">
                        Multi-tenant SaaS infrastructure — one deployment, an isolated database per customer.
                    </p>
                </div>
                <div class="footer-col">
                    <h4>Product</h4>
                    <a href="{{ route('marketing.pricing') }}">Pricing</a>
                    <a href="{{ route('marketing.offers') }}">Offers</a>
                    <a href="{{ route('login') }}">Log in</a>
                </div>
                <div class="footer-col">
                    <h4>Company</h4>
                    <a href="{{ route('marketing.about') }}">About</a>
                    <a href="{{ route('marketing.blog.index') }}">Blog</a>
                    <a href="{{ route('marketing.contact') }}">Contact</a>
                </div>
                <div class="footer-col">
                    <h4>Admin</h4>
                    <a href="{{ route('admin.login') }}">Super Admin</a>
                </div>
            </div>
            <div class="divider-line"></div>
            <div class="footer-bottom" style="margin-top: 24px;">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
                <span>tenant_id: isolated · db: per-customer · uptime: —</span>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/marketing.js') }}"></script>
</body>
</html>
