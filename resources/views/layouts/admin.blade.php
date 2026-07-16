<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
        <a href="{{ route('admin.tenants.index') }}" class="font-semibold">{{ config('app.name') }} · Super Admin</a>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('admin.tenants.index') }}" class="text-slate-300 hover:text-white">Tenants</a>
            <a href="{{ route('admin.plans.index') }}" class="text-slate-300 hover:text-white">Plans</a>
            @auth
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="text-slate-300 hover:text-white">Log out</button>
            </form>
            @endauth
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-10">
        @if (session('status'))
            <div class="mb-6 rounded-md bg-green-100 text-green-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
