@extends('layouts.guest')

@section('title', 'Register')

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
                Start with {{ config('branding.app_name') }}
            </h2>

            <p class="mt-3 text-lg text-slate-300">
                {{ config('branding.tagline') }}
            </p>

            <p class="mt-6 text-slate-300 leading-8">
                Create your account and begin managing retail sales, stock movement, customers, staff, and reporting from one platform.
            </p>
        </div>
    </div>

    <div class="flex items-center justify-center bg-slate-100 px-6 py-10">
        <div class="w-full max-w-md">
            <div class="mb-8 lg:hidden">
                <x-brand-logo size="lg" />
            </div>

            <div class="rounded-3xl bg-white shadow-xl border border-slate-200 p-8">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-slate-900">Create account</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Set up your user account for {{ config('branding.app_name') }}.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Full Name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            class="mt-1 block w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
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
                            autocomplete="new-password"
                            class="mt-1 block w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="mt-1 block w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                        @error('password_confirmation')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700 transition">
                        Create Account
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
