@extends('layouts.admin')

@section('title', 'Tenants')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold">Tenants</h1>
        <a href="{{ route('admin.tenants.create') }}"
           class="bg-slate-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-slate-800">
            + New Tenant
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Login ID</th>
                    <th class="px-4 py-3">Plan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Domains</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($tenants as $tenant)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $tenant->name }}</td>
                        <td class="px-4 py-3 text-slate-500"><code>{{ $tenant->slug }}.username</code></td>
                        <td class="px-4 py-3">{{ $tenant->plan?->name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs
                                {{ $tenant->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $tenant->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @foreach ($tenant->domains as $domain)
                                <a href="http://{{ $domain->domain }}" target="_blank"
                                   class="text-blue-600 hover:underline block">
                                    {{ $domain->domain }}
                                </a>
                            @endforeach
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $tenant->created_at->diffForHumans() }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.tenants.destroy', $tenant) }}"
                                  onsubmit="return confirm('Delete this tenant and its database?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">
                            No tenants yet — create your first one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tenants->links() }}</div>
@endsection
