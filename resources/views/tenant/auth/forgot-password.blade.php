<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password — {{ tenant('name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow rounded-lg p-8 w-full max-w-sm">
        <h1 class="text-lg font-semibold mb-2 text-center">Forgot your password?</h1>
        <p class="text-sm text-slate-500 text-center mb-6">We'll email you a link to reset it.</p>

        @if (session('status'))
            <div class="mb-4 rounded-md bg-green-100 text-green-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-md bg-red-100 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('tenant.password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <button type="submit"
                    class="w-full bg-slate-900 text-white rounded-md py-2 font-medium hover:bg-slate-800">
                Send reset link
            </button>
        </form>

        <p class="text-sm text-center mt-6 text-slate-500">
            <a href="{{ route('tenant.login') }}" class="text-blue-600 hover:underline">Back to login</a>
        </p>
    </div>
</body>
</html>
