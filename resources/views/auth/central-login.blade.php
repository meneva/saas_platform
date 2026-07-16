<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow rounded-lg p-8 w-full max-w-sm">
        <h1 class="text-lg font-semibold mb-1 text-center">Log in</h1>
        <p class="text-xs text-slate-400 text-center mb-6">Use your company ID and username, e.g. <code class="bg-slate-100 px-1 rounded">acme.jane</code></p>

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-100 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Company &amp; username</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus
                       placeholder="acme.jane"
                       class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <button type="submit"
                    class="w-full bg-slate-900 text-white rounded-md py-2 font-medium hover:bg-slate-800">
                Continue
            </button>
        </form>

        <p class="text-xs text-slate-400 text-center mt-6">
            You can also log in directly at your company's own address
            (e.g. acme.saas.localhost/login).
        </p>
    </div>
</body>
</html>
