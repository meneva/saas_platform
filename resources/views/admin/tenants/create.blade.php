@extends('layouts.admin')

@section('title', 'New Tenant')

@section('content')
    <h1 class="text-xl font-semibold mb-6">New Tenant</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-100 text-red-700 px-4 py-3 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.tenants.store') }}" class="bg-white shadow rounded-lg p-6 space-y-5 max-w-lg">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Tenant name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Acme Inc.">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Subdomain</label>
            <div class="flex items-center">
                <input type="text" name="subdomain" value="{{ old('subdomain') }}" required
                       class="w-full rounded-l-md border-gray-300 shadow-sm" placeholder="acme">
                <span class="bg-slate-100 border border-l-0 rounded-r-md px-3 py-2 text-slate-500 text-sm">
                    .{{ config('tenancy.central_domains')[0] }}
                </span>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Custom domain (optional)</label>
            <input type="text" name="custom_domain" value="{{ old('custom_domain') }}"
                   class="w-full rounded-md border-gray-300 shadow-sm" placeholder="www.acme.com">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Plan (optional — starts on trial)</label>
            <select name="plan_id" class="w-full rounded-md border-gray-300 shadow-sm">
                <option value="">No plan yet</option>
                @foreach ($plans as $plan)
                    <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                        {{ $plan->name }} — {{ $plan->priceFormatted() }} ({{ $plan->trial_days }}-day trial)
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                class="bg-slate-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-slate-800">
            Create tenant
        </button>
    </form>
@endsection
