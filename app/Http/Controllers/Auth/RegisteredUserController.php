<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     *
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect($this->redirectToByRole($user));
    }
    private function redirectToByRole($user): string
    {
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
