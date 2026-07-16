@extends('layouts.admin')

@section('title', 'New Plan')

@section('content')
    <h1 class="text-xl font-semibold mb-6">New Plan</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-100 text-red-700 px-4 py-3 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.plans.store') }}" class="bg-white shadow rounded-lg p-6 space-y-5 max-w-lg">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-md border-gray-300 shadow-sm" placeholder="Pro">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Slug</label>
            <input type="text" name="slug" value="{{ old('slug') }}" required
                   class="w-full rounded-md border-gray-300 shadow-sm" placeholder="pro">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Price (in cents)</label>
            <input type="number" name="price_cents" value="{{ old('price_cents') }}" required min="0"
                   class="w-full rounded-md border-gray-300 shadow-sm" placeholder="2900">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Billing interval</label>
            <select name="billing_interval" class="w-full rounded-md border-gray-300 shadow-sm">
                <option value="monthly">Monthly</option>
                <option value="yearly">Yearly</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Trial days</label>
            <input type="number" name="trial_days" value="{{ old('trial_days', 14) }}" required min="0"
                   class="w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Features (one per line)</label>
            <textarea name="features" rows="4" class="w-full rounded-md border-gray-300 shadow-sm">{{ old('features') }}</textarea>
        </div>

        <button type="submit"
                class="bg-slate-900 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-slate-800">
            Create plan
        </button>
    </form>
@endsection
