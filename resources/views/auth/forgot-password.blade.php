@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-100 px-6 py-10">
    <div class="w-full max-w-md">
        <div class="mb-8">
            <x-brand-logo size="lg" />
        </div>

        <div class="rounded-3xl bg-white shadow-xl border border-slate-200 p-8">
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-slate-900">Forgot your password?</h3>
                <p class="mt-2 text-sm text-slate-500 leading-6">
                    Enter your email address and we’ll send you a password reset link.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
                        class="mt-1 block w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                    >
                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700 transition">
                    Email Password Reset Link
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">
                    Back to login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
