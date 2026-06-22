@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
    <div class="hidden lg:flex items-center justify-center bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 p-12 text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-12 left-12 h-40 w-40 rounded-full bg-blue-500 blur-3xl"></div>
            <div class="absolute bottom-12 right-12 h-56 w-56 rounded-full bg-cyan-400 blur-3xl"></div>
        </div>

        <div class="relative max-w-md">
            <div class="mb-8">
                <img src="{{ asset(config('branding.logo')) }}" alt="{{ config('branding.app_name') }} Logo" class="h-16 object-contain">
            </div>

            <h2 class="text-4xl font-extrabold leading-tight">
                {{ config('branding.app_name') }}
            </h2>

            <p class="mt-3 text-lg text-slate-300">
                {{ config('branding.tagline') }}
            </p>

            <p class="mt-6 text-slate-300 leading-8">
                Sign in to manage your POS, inventory, customers, purchasing workflow, sales reports, and retail operations.
            </p>

            <div class="mt-8 space-y-3 text-sm text-slate-200">
                <p>• Smart POS and cashier operations</p>
                <p>• Inventory, stock, and purchasing control</p>
                <p>• Customers, coupons, and loyalty tools</p>
                <p>• Reports, reconciliation, and analytics</p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-center bg-slate-100 px-6 py-10">
        <div class="w-full max-w-md">
            <div class="mb-8 lg:hidden">
                <x-brand-logo size="lg" />
            </div>

            <div class="rounded-3xl bg-white shadow-xl border border-slate-200 p-8">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-slate-900">Welcome back</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Sign in to continue to {{ config('branding.app_name') }}.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            class="mt-1 block w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            class="mt-1 block w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                            <span class="ms-2 text-sm text-slate-600">Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-sm text-blue-600 hover:text-blue-800" href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700 transition">
                        Sign In
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="mt-6 text-center text-sm text-slate-500">
                        Don’t have an account?
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800">
                            Create one
                        </a>
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
