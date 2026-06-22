<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic Title --}}
    <title>@yield('title', 'RetailEase | Smart POS & Retail Operations')</title>

    {{-- Default Meta --}}
    <meta name="description" content="@yield('meta_description', 'RetailEase is a smart POS and retail operations platform for modern stores.')">
    <meta name="keywords" content="@yield('meta_keywords', 'RetailEase, POS, retail software, inventory system, cashier system')">
    <meta name="author" content="RetailEase">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', 'RetailEase | Smart POS & Retail Operations')">
    <meta property="og:description" content="@yield('og_description', 'Manage POS checkout, inventory, customers, suppliers, and reporting.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('branding/og-image.png'))">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'RetailEase POS')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Smart POS and retail management system.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('branding/retailease-logo.png'))">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('branding/favicon.ico') }}">

    {{-- Styles --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
      
    @stack('styles')
</head>
<body>
    
    <div class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    @yield('content')

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
