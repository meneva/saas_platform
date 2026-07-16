<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $content->title ?? $tenant->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex items-center justify-center">
    <div class="text-center max-w-xl px-6">
        <p class="text-sm uppercase tracking-wide text-slate-400 mb-2">{{ $tenant->id }}</p>
        <h1 class="text-3xl font-bold mb-3">{{ $content->title ?? 'Welcome' }}</h1>
        @if ($content?->subtitle)
            <p class="text-lg text-slate-600 mb-4">{{ $content->subtitle }}</p>
        @endif
        @if ($content?->body)
            <p class="text-slate-500">{{ $content->body }}</p>
        @endif
    </div>
</body>
</html>
