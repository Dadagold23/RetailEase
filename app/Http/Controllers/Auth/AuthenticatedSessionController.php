<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended($this->redirectToByRole());
    }
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Determine redirect path by user role.
     */
    private function redirectToByRole(): string
    {
        $user = Auth::user();

        if (! $user) {
            return '/';
        }

        $roleSlug = strtolower((string) ($user->role->slug ?? ''));
        $roleName = strtolower((string) ($user->role->name ?? ''));

        if (in_array($roleSlug, ['super-admin', 'super_admin', 'admin', 'manager'], true) ||
            in_array($roleName, ['super admin', 'admin', 'manager'], true)) {
            return '/admin/dashboard';
        }

        if (in_array($roleSlug, ['cashier'], true) ||
            in_array($roleName, ['cashier'], true)) {
            return '/pos';
        }

        return '/admin/dashboard';
    }

}
