<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::with(['domains', 'plan'])->latest()->paginate(20);

        return view('admin.tenants.index', compact('tenants'));
    }

    public function create(): View
    {
        $plans = Plan::where('is_active', true)->orderBy('price_cents')->get();

        return view('admin.tenants.create', compact('plans'));
    }

    /**
     * Milestones 2, 3, 4, 5:
     * - Creating the Tenant model row fires TenantCreated, which (per
     *   config/tenancy.php) queues CreateDatabase -> MigrateDatabase ->
     *   SeedDatabase automatically.
     * - Attaching a Domain assigns the subdomain/custom domain used for
     *   request resolution (milestone 6).
     * - `slug` is the separate, domain-independent identifier used for the
     *   "tenant.username" central login (see AuthController@login).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subdomain' => [
                'required',
                'string',
                'alpha_dash',
                'max:63',
                'unique:domains,domain',
            ],
            'custom_domain' => ['nullable', 'string', 'max:255', 'unique:domains,domain'],
            'plan_id' => ['nullable', 'exists:central.plans,id'],
        ]);

        $centralDomain = config('tenancy.central_domains')[0];
        $plan = $validated['plan_id'] ?? null ? Plan::find($validated['plan_id']) : null;
        $slug = Tenant::generateSlugFrom($validated['name']);
        $tenant = Tenant::create([
            'id' => $slug,
            'name' => $validated['name'],
            'slug' => $slug,
            'status' => 'active',
            'plan_id' => $plan?->id,
            'subscription_status' => 'trialing',
            'trial_ends_at' => now()->addDays($plan?->trial_days ?? 14),
        ]);

        $tenant->domains()->create([
            'domain' => "{$validated['subdomain']}.{$centralDomain}",
        ]);

        if (! empty($validated['custom_domain'])) {
            $tenant->domains()->create([
                'domain' => $validated['custom_domain'],
            ]);
        }

        return redirect()
            ->route('admin.tenants.index')
            ->with('status', "Tenant \"{$tenant->name}\" created (login id: {$tenant->slug}). Database provisioning is running in the background.");
    }

    public function destroy(Tenant $tenant): RedirectResponse
    {
        $tenant->delete(); // fires TenantDeleted -> DeleteDatabase job

        return redirect()
            ->route('admin.tenants.index')
            ->with('status', 'Tenant deleted.');
    }
}
