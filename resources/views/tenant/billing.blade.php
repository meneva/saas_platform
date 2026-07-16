<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Billing — {{ tenant('name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
        <span class="font-semibold">{{ tenant('name') }}</span>
        <a href="{{ route('tenant.dashboard') }}" class="text-slate-300 hover:text-white text-sm">← Dashboard</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        @if ($checkoutResult === 'success')
            <div class="mb-6 rounded-md bg-green-100 text-green-800 px-4 py-3 text-sm">
                Payment received — Stripe will confirm shortly and your plan will switch to active automatically.
            </div>
        @elseif ($checkoutResult === 'cancel')
            <div class="mb-6 rounded-md bg-yellow-100 text-yellow-800 px-4 py-3 text-sm">
                Checkout was cancelled — no charge was made.
            </div>
        @endif

        @if (session('status'))
            <div class="mb-6 rounded-md bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-md bg-red-100 text-red-700 px-4 py-3 text-sm">{{ $errors->first() }}</div>
        @endif

        <div class="flex items-center justify-between mb-1">
            <h1 class="text-xl font-semibold">Billing</h1>
            @if ($tenant->stripe_customer_id)
                <a href="{{ route('tenant.billing.portal') }}" class="text-sm text-blue-600 hover:underline">Manage subscription →</a>
            @endif
        </div>
        <p class="text-sm text-slate-500 mb-6">
            Status: <span class="font-medium">{{ $tenant->subscription_status }}</span>
            @if ($tenant->isOnTrial())
                — trial ends {{ $tenant->trial_ends_at->diffForHumans() }}
            @endif
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach ($plans as $plan)
                <div class="bg-white shadow rounded-lg p-6 flex flex-col {{ $tenant->plan_id === $plan->id ? 'ring-2 ring-slate-900' : '' }}">
                    <h2 class="font-semibold">{{ $plan->name }}</h2>
                    <p class="text-2xl font-bold my-2">{{ $plan->priceFormatted() }}</p>
                    <ul class="text-sm text-slate-500 mb-4 space-y-1 flex-1">
                        @foreach ($plan->features ?? [] as $feature)
                            <li>✓ {{ $feature }}</li>
                        @endforeach
                    </ul>

                    @if ($tenant->plan_id === $plan->id && $tenant->subscription_status === 'active')
                        <span class="text-center text-sm text-slate-400">Current plan</span>
                    @else
                        <form method="POST" action="{{ route('tenant.billing.subscribe') }}">
                            @csrf
                            <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                            <button class="w-full bg-slate-900 text-white rounded-md py-2 text-sm font-medium hover:bg-slate-800">
                                {{ $plan->stripe_price_id ? 'Checkout with Stripe' : 'Not connected to Stripe yet' }}
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>

        <p class="text-xs text-slate-400 mt-6">
            Checkout is handled by Stripe. Your plan only switches to "active" once Stripe confirms
            payment via webhook — this page never marks itself paid.
        </p>
    </main>
</body>
</html>
