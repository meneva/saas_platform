<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in — {{ tenant('name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow rounded-lg p-8 w-full max-w-sm">
        <h1 class="text-lg font-semibold mb-6 text-center">{{ tenant('name') }}</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-100 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('tenant.login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                       class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <button type="submit"
                    class="w-full bg-slate-900 text-white rounded-md py-2 font-medium hover:bg-slate-800">
                Log in
            </button>
        </form>

        <p class="text-sm text-center mt-6 text-slate-500">
            No account? <a href="{{ route('tenant.register') }}" class="text-blue-600 hover:underline">Register</a>
            &middot;
            <a href="{{ route('tenant.password.request') }}" class="text-blue-600 hover:underline">Forgot password?</a>
        </p>
    </div>
</body>
</html>
