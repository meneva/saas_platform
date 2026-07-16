<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\LandingContent;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * By the time we get here, tenancy() already points at the current
     * tenant and the `mysql` connection has been swapped to their database
     * — this query genuinely runs against the tenant's own DB, not central.
     */
    public function index(): View
    {
        $content = LandingContent::first();

        return view('tenant.landing', [
            'tenant' => tenant(),
            'content' => $content,
        ]);
    }
}
