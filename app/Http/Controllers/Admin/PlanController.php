<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::orderBy('price_cents')->get();

        return view('admin.plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('admin.plans.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:63', 'unique:central.plans,slug'],
            'price_cents' => ['required', 'integer', 'min:0'],
            'billing_interval' => ['required', 'in:monthly,yearly'],
            'trial_days' => ['required', 'integer', 'min:0', 'max:365'],
            'features' => ['nullable', 'string'], // one feature per line in the form
        ]);

        Plan::create([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'price_cents' => $validated['price_cents'],
            'billing_interval' => $validated['billing_interval'],
            'trial_days' => $validated['trial_days'],
            'features' => array_filter(array_map('trim', explode("\n", $validated['features'] ?? ''))),
            'is_active' => true,
        ]);

        return redirect()->route('admin.plans.index')->with('status', 'Plan created.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->update(['is_active' => false]);

        return redirect()->route('admin.plans.index')->with('status', 'Plan deactivated.');
    }
}
