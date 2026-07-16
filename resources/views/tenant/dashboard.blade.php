<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — {{ tenant('name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
        <span class="font-semibold">{{ tenant('name') }}</span>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('tenant.billing') }}" class="text-slate-300 hover:text-white">Billing</a>
            <form method="POST" action="{{ route('tenant.logout') }}">
                @csrf
                <button class="text-slate-300 hover:text-white">Log out</button>
            </form>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <div class="bg-white shadow rounded-lg p-6">
            <h1 class="text-xl font-semibold mb-2">Welcome, {{ auth('tenant')->user()->name }} 👋</h1>
            <p class="text-slate-500 text-sm">
                This page is served from the <code>{{ $tenant->id }}</code> database and is only reachable
                once you're authenticated on the <code>tenant</code> guard.
            </p>
        </div>
    </main>
</body>
</html>
