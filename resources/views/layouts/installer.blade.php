<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <x-site-meta
        :title="trim($__env->yieldContent('title', 'Installer') . ' - ' . config('branding.app_name'))"
        :description="config('branding.description')"
    />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[320px_1fr]">
        <aside class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 text-white p-8">
            <div class="mb-10">
                <img src="{{ asset(config('branding.logo')) }}" alt="{{ config('branding.app_name') }}" class="h-14 object-contain">
                <h1 class="mt-5 text-3xl font-bold">{{ config('branding.app_name') }}</h1>
                <p class="mt-2 text-sm text-slate-300">{{ config('branding.tagline') }}</p>
            </div>

            @yield('steps')

            <div class="mt-10 text-sm text-slate-300 leading-7">
                Install and configure your retail platform with guided setup for system checks, database access, admin user, and store information.
            </div>
        </aside>

        <main class="p-6 md:p-10 flex items-center justify-center">
            <div class="w-full max-w-4xl">
                @if(session('success'))
                    <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
