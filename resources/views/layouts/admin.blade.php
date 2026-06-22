<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <x-site-meta
        :title="trim($__env->yieldContent('title', config('branding.app_name')) . ' - ' . config('branding.app_name'))"
        :description="config('branding.description')"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<div x-data="{ open: false }" class="min-h-screen flex">
    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed z-40 inset-y-0 left-0 w-72 bg-slate-900 text-white p-5 transform lg:translate-x-0 lg:static lg:inset-0 transition duration-200"
    >
        <div class="flex items-center justify-between mb-8">
            <x-brand-logo size="md" class="text-white" />
            <button @click="open = false" class="lg:hidden text-white text-2xl leading-none">&times;</button>
        </div>

        <nav class="space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800' : '' }}">Dashboard</a>

            <a href="{{ route('admin.tenants.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.tenants.*') ? 'bg-slate-800' : '' }}">Tenants</a>
            <a href="{{ route('admin.stores.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.stores.*') ? 'bg-slate-800' : '' }}">Stores</a>
            <a href="{{ route('admin.devices.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.devices.*') ? 'bg-slate-800' : '' }}">Devices</a>
            <a href="{{ route('admin.licenses.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.licenses.*') ? 'bg-slate-800' : '' }}">Licenses</a>

            <a href="{{ route('admin.roles.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.roles.*') ? 'bg-slate-800' : '' }}">Roles</a>
            <a href="{{ route('admin.permissions.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.permissions.*') ? 'bg-slate-800' : '' }}">Permissions</a>
            <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800' : '' }}">Staff Users</a>

            <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-800' : '' }}">Categories</a>
            <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.products.*') ? 'bg-slate-800' : '' }}">Products</a>
            <a href="{{ route('admin.transactions.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.transactions.*') ? 'bg-slate-800' : '' }}">Transactions</a>

            <a href="{{ route('admin.customers.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.customers.*') ? 'bg-slate-800' : '' }}">Customers</a>
            <a href="{{ route('pos.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('pos.*') ? 'bg-slate-800' : '' }}">Web POS</a>

            <a href="{{ route('admin.stock-adjustments.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.stock-adjustments.*') ? 'bg-slate-800' : '' }}">Stock Adjustments</a>
            <a href="{{ route('admin.purchase-orders.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.purchase-orders.*') ? 'bg-slate-800' : '' }}">Purchase Orders</a>
            <a href="{{ route('admin.suppliers.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.suppliers.*') ? 'bg-slate-800' : '' }}">Suppliers</a>

            <a href="{{ route('admin.coupons.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.coupons.*') ? 'bg-slate-800' : '' }}">Coupons</a>
            <a href="{{ route('admin.expenses.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.expenses.*') ? 'bg-slate-800' : '' }}">Expenses</a>
            <a href="{{ route('admin.reconciliations.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.reconciliations.*') ? 'bg-slate-800' : '' }}">Reconciliation</a>

            <a href="{{ route('admin.configurations.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.configurations.*') ? 'bg-slate-800' : '' }}">Configurations</a>
            <a href="{{ route('admin.sync-logs.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.sync-logs.*') ? 'bg-slate-800' : '' }}">Sync Logs</a>
            <a href="{{ route('admin.software-packages.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.software-packages.*') ? 'bg-slate-800' : '' }}">Software Packages</a>
            <a href="{{ route('admin.media-assets.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.media-assets.*') ? 'bg-slate-800' : '' }}">Media Assets</a>
            <a href="{{ route('admin.integrations.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.integrations.*') ? 'bg-slate-800' : '' }}">Integrations</a>

            <a href="{{ route('admin.notifications.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.notifications.*') ? 'bg-slate-800' : '' }}">Notifications</a>
            <a href="{{ route('admin.audit-logs.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.audit-logs.*') ? 'bg-slate-800' : '' }}">Audit Logs</a>

            <a href="{{ route('admin.reports.dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.reports.dashboard') ? 'bg-slate-800' : '' }}">Reports</a>
            <a href="{{ route('admin.reports.cashier-summary') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.reports.cashier-summary') ? 'bg-slate-800' : '' }}">Cashier Summary</a>
            <a href="{{ route('admin.reports.profit-loss') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.reports.profit-loss') ? 'bg-slate-800' : '' }}">Profit & Loss</a>

            <a href="{{ route('admin.settings.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.settings.*') ? 'bg-slate-800' : '' }}">Settings</a>
            <a href="{{ route('admin.onboarding.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.onboarding.*') ? 'bg-slate-800' : '' }}">Onboarding</a>
            <a href="{{ route('admin.imports.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.imports.*') ? 'bg-slate-800' : '' }}">Data Imports</a>
            <a href="{{ route('admin.api-docs.index') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.api-docs.*') ? 'bg-slate-800' : '' }}">API Docs</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-h-screen">
        <header class="bg-white shadow px-4 md:px-6 py-4 flex justify-between items-center border-b border-slate-200">
            <div class="flex items-center gap-3">
                <button @click="open = true" class="lg:hidden bg-slate-900 text-white px-3 py-2 rounded">
                    Menu
                </button>
                <div>
                    <h2 class="text-lg md:text-xl font-semibold text-slate-900">@yield('title', 'Admin Panel')</h2>
                    <p class="text-xs text-slate-500">{{ config('branding.tagline') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right">
                    <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name ?? 'User' }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->email ?? '' }}</p>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="p-4 md:p-6 flex-1">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                    {{ session('error') }}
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
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
