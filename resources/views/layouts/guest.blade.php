<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-site-meta
        :title="trim($__env->yieldContent('title', config('branding.app_name')) . ' - ' . config('branding.app_name'))"
        :description="config('branding.description')"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900">
    @yield('content')
</body>
</html>
