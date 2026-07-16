<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function show(): View
    {
        return view('tenant.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        // Always show the same "check your email" message whether or not the
        // address exists, so we don't leak which emails have accounts.
        Password::broker('tenants')->sendResetLink(
            $request->only('email')
        );

        return back()->with('status', 'If that email has an account, a reset link is on its way.');
    }
}
