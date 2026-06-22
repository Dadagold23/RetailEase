<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetailEase | Smart POS & Retail Operations</title>

    <meta name="description" content="RetailEase is a smart POS and retail operations platform for checkout, inventory, customers, suppliers, reports, and business management.">
    <meta name="keywords" content="RetailEase, POS, retail software, inventory management, cashier system, store management">
    <meta name="author" content="RetailEase">

    <!-- Open Graph -->
    <meta property="og:title" content="RetailEase | Smart POS & Retail Operations">
    <meta property="og:description" content="Manage POS checkout, inventory, customers, suppliers, reports, and cashier operations from one retail platform.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/retailease-meta.png') }}">
    <meta property="og:image:alt" content="RetailEase POS and Retail Operations">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="RetailEase | Smart POS & Retail Operations">
    <meta name="twitter:description" content="Smart POS and retail operations platform for modern stores.">
    <meta name="twitter:image" content="{{ asset('images/retailease-meta.png') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/retailease-meta.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --re-primary: #2563eb;
            --re-dark: #0f172a;
            --re-slate: #334155;
            --re-light: #f8fafc;
            --re-border: #e2e8f0;
        }

        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(8px);
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            object-fit: contain;
            border-radius: 12px;
            background: rgba(255,255,255,0.08);
            padding: 6px;
        }

        .hero {
            background:
                linear-gradient(rgba(15, 23, 42, 0.78), rgba(15, 23, 42, 0.88)),
                radial-gradient(circle at top right, rgba(37,99,235,0.35), transparent 30%),
                url('https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat;
            min-height: 88vh;
            display: flex;
            align-items: center;
            color: white;
        }

        .hero-card {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.14);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(37,99,235,0.18);
            border: 1px solid rgba(147,197,253,0.25);
            color: #dbeafe;
            border-radius: 999px;
            padding: 8px 14px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .feature-card, .portal-card {
            border: 1px solid var(--re-border);
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(15,23,42,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .feature-card:hover, .portal-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(15,23,42,0.10);
        }

        .icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: rgba(37,99,235,0.10);
            color: var(--re-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .section-title {
            font-weight: 700;
            color: var(--re-dark);
        }

        .section-subtitle {
            color: #475569;
            max-width: 760px;
        }

        .mock-screen {
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 24px 50px rgba(0,0,0,0.25);
            background: #fff;
        }

        .mock-topbar {
            background: #eff6ff;
            color: #1e3a8a;
            font-weight: 600;
            padding: 12px 16px;
            border-bottom: 1px solid #dbeafe;
        }

        .mock-body {
            background: white;
            color: #0f172a;
            padding: 18px;
        }

        .mock-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            min-height: 84px;
        }

        .portal-card a {
            text-decoration: none;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
        }

        .footer a {
            color: #93c5fd;
            text-decoration: none;
        }

        .btn-re-primary {
            background: var(--re-primary);
            border-color: var(--re-primary);
            color: white;
        }

        .btn-re-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: white;
        }

        .pos-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            min-height: 88px;
        }

        .pos-line {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 0.92rem;
        }

        .pos-search {
            background: #fff;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            padding: 10px 14px;
            color: #64748b;
            font-size: 0.92rem;
        }

        .pos-checkout-strip {
            background: linear-gradient(135deg, #f8fbff, #eef6ff);
            border: 1px solid #dbeafe;
            border-radius: 16px;
            padding: 14px;
        }

        .mini-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Welcome overlay */
        .welcome-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                radial-gradient(circle at top, rgba(37,99,235,0.20), transparent 35%),
                linear-gradient(135deg, #020617 0%, #0f172a 45%, #111827 100%);
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }

        .welcome-overlay.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .welcome-card {
            text-align: center;
            padding: 2rem 1.5rem;
            width: min(92vw, 520px);
        }

        .welcome-logo-wrap {
            position: relative;
            width: 110px;
            height: 110px;
            margin: 0 auto 1.5rem;
        }

        .welcome-logo-glow {
            position: absolute;
            inset: 0;
            background: rgba(37, 99, 235, 0.30);
            filter: blur(22px);
            border-radius: 32px;
            animation: pulseGlow 1.8s infinite ease-in-out;
        }

        .welcome-logo-box {
            position: relative;
            width: 110px;
            height: 110px;
            border-radius: 32px;
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.30);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .welcome-logo-box img {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .welcome-title {
            color: #ffffff;
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            letter-spacing: 0.02em;
            margin-bottom: 0.5rem;
        }

        .welcome-text {
            color: #cbd5e1;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }

        .welcome-dots {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        .welcome-dots span {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #60a5fa;
            animation: bounceDot 0.9s infinite ease-in-out;
        }

        .welcome-dots span:nth-child(2) {
            animation-delay: 0.15s;
        }

        .welcome-dots span:nth-child(3) {
            animation-delay: 0.3s;
        }

        .welcome-progress {
            width: min(260px, 100%);
            height: 8px;
            margin: 0 auto;
            background: rgba(255,255,255,0.12);
            border-radius: 999px;
            overflow: hidden;
        }

        .welcome-progress-bar {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #2563eb, #60a5fa);
            border-radius: 999px;
            transition: width 1.8s ease;
        }

        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); opacity: 0.8; }
            50% { transform: scale(1.08); opacity: 1; }
        }

        @keyframes bounceDot {
            0%, 80%, 100% { transform: translateY(0); opacity: 0.7; }
            40% { transform: translateY(-8px); opacity: 1; }
        }

        .hero,
        #features,
        #portals,
        .footer {
            animation: pageReveal 0.9s ease;
        }

        @keyframes pageReveal {
            from {
                opacity: 0.85;
                transform: scale(0.985);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>

</head>
<body> 
    
    <!-- Welcome Overlay -->
    <div id="retaileaseWelcomeOverlay" class="welcome-overlay">
        <div class="welcome-card">
            <div class="welcome-logo-wrap">
                <div class="welcome-logo-glow"></div>
                <div class="welcome-logo-box">
                    <img src="{{ asset('images/retailease-logo.png') }}"
                        alt="RetailEase Logo"
                        onerror="this.style.display='none'">
                </div>
            </div>

            <h1 class="welcome-title">Welcome to RetailEase</h1>
            <p class="welcome-text">Smart POS & Retail Operations</p>

            <div class="welcome-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="welcome-progress">
                <div id="retaileaseWelcomeBar" class="welcome-progress-bar"></div>
            </div>
        </div>
    </div>

<nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="/">
            <img src="{{ asset('branding/retailease-logo-square.png') }}"
                 alt="RetailEase Logo"
                 class="brand-logo"
                 onerror="this.style.display='none'">
            <div>
                <div class="fw-bold fs-4 lh-1">RetailEase</div>
                <small class="text-light-emphasis">Smart POS & Retail Operations</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#reNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="reNavbar">
            <ul class="navbar-nav ms-auto me-3">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#portals">Portals</a></li>
                <li class="nav-item"><a class="nav-link" href="#overview">Overview</a></li>
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
                <a href="{{ route('register') }}" class="btn btn-re-primary">Get Started</a>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hero-badge">
                    <i class="bi bi-lightning-charge-fill"></i>
                    Installable retail software for modern stores
                </div>

                <h1 class="display-4 fw-bold mb-3">
                    Power your store with <span class="text-info">RetailEase</span>
                </h1>

                <p class="lead text-light-emphasis mb-4">
                    Manage POS checkout, inventory, customers, suppliers, reporting, and cashier operations from one practical retail platform.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ route('register') }}" class="btn btn-re-primary btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Get Started
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-lock me-2"></i>Login
                    </a>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="hero-card p-3">
                            <div class="fw-semibold">Fast Checkout</div>
                            <small class="text-light-emphasis">Cashier-friendly POS workflow</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="hero-card p-3">
                            <div class="fw-semibold">Inventory Control</div>
                            <small class="text-light-emphasis">Stock, suppliers, and purchasing</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" id="overview">
                <div class="mock-screen">
                    <div class="mock-topbar d-flex justify-content-between">
                        <span>RetailEase POS Dashboard</span>
                        <span><i class="bi bi-shield-check"></i> Secure Session</span>
                    </div>
                    <div class="mock-body">
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="mock-box p-3">
                                    <div class="text-muted small">Today Sales</div>
                                    <div class="fs-4 fw-bold">₦245,000</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="mock-box p-3">
                                    <div class="text-muted small">Transactions</div>
                                    <div class="fs-4 fw-bold">128</div>
                                </div>
                            </div>
                        </div>

                        <div class="pos-checkout-strip mb-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div class="fw-semibold">Cashier Checkout</div>
                                <div class="d-flex gap-2 flex-wrap">
                                    <span class="mini-chip"><i class="bi bi-upc-scan"></i> Barcode Ready</span>
                                    <span class="mini-chip"><i class="bi bi-receipt"></i> Receipt Print</span>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="pos-search">
                                        <i class="bi bi-search me-2"></i>Search product or scan barcode
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="pos-search">
                                        <i class="bi bi-person me-2"></i>Select customer
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="pos-search">
                                        <i class="bi bi-credit-card me-2"></i>Payment method
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-7">
                                <div class="mock-box p-3">
                                    <div class="fw-semibold mb-3">Products</div>

                                    <div class="row g-2">
                                        @forelse(($previewProducts ?? collect()) as $product)
                                            <div class="col-6">
                                                <div class="pos-item">
                                                    <div class="fw-semibold small">{{ $product->name }}</div>
                                                    <div class="text-muted small">{{ $product->sku }}</div>
                                                    <div class="text-primary fw-bold mt-2">₦{{ number_format($product->selling_price, 2) }}</div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-6">
                                                <div class="pos-item">
                                                    <div class="fw-semibold small">Coca-Cola 50cl</div>
                                                    <div class="text-muted small">SKU-COKE50</div>
                                                    <div class="text-primary fw-bold mt-2">₦350.00</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="pos-item">
                                                    <div class="fw-semibold small">Bread Loaf</div>
                                                    <div class="text-muted small">SKU-BREAD1</div>
                                                    <div class="text-primary fw-bold mt-2">₦900.00</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="pos-item">
                                                    <div class="fw-semibold small">Indomie Noodles</div>
                                                    <div class="text-muted small">SKU-INDOMI</div>
                                                    <div class="text-primary fw-bold mt-2">₦450.00</div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="pos-item">
                                                    <div class="fw-semibold small">Bottled Water</div>
                                                    <div class="text-muted small">SKU-WATR75</div>
                                                    <div class="text-primary fw-bold mt-2">₦200.00</div>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <div class="col-5">
                                <div class="mock-box p-3 h-100">
                                    <div class="fw-semibold mb-2">Cart Summary</div>

                                    <div class="pos-line">
                                        <span>Coca-Cola 50cl x 2</span>
                                        <span>₦700</span>
                                    </div>
                                    <div class="pos-line">
                                        <span>Bread Loaf x 1</span>
                                        <span>₦900</span>
                                    </div>
                                    <div class="pos-line">
                                        <span>Indomie Noodles x 3</span>
                                        <span>₦1,350</span>
                                    </div>

                                    <hr>

                                    <div class="pos-line">
                                        <span class="text-muted">Subtotal</span>
                                        <span>₦2,950</span>
                                    </div>
                                    <div class="pos-line">
                                        <span class="text-muted">Discount</span>
                                        <span>₦150</span>
                                    </div>
                                    <div class="pos-line">
                                        <span class="text-muted">Tax</span>
                                        <span>₦210</span>
                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between fw-bold mb-3">
                                        <span>Total</span>
                                        <span>₦3,010</span>
                                    </div>

                                    <button class="btn btn-re-primary btn-sm mt-1 w-100 py-2">Pay</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
</section>

<section class="py-5" id="features">
    <div class="container py-4">
        <h2 class="section-title mb-2">Core capabilities built for real retail operations</h2>
        <p class="section-subtitle mb-5">
            RetailEase combines POS, store management, inventory control, customer engagement, and operational reporting in one installable platform.
        </p>

        <div class="row g-4">
            <div class="col-md-6 col-xl-3">
                <div class="feature-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-cart-check"></i></div>
                    <h5 class="fw-bold">POS Checkout</h5>
                    <p class="text-secondary mb-0">
                        Fast cashier workflow with receipts, shift control, refunds, and transaction history.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="feature-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-box-seam"></i></div>
                    <h5 class="fw-bold">Inventory Control</h5>
                    <p class="text-secondary mb-0">
                        Products, categories, stock adjustments, low-stock alerts, and purchasing workflow.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="feature-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="fw-bold">Customer & Loyalty</h5>
                    <p class="text-secondary mb-0">
                        Customer profiles, loyalty earning and redemption, discounts, and coupons.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="feature-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5 class="fw-bold">Reports & Finance</h5>
                    <p class="text-secondary mb-0">
                       Profit and loss, reconciliation, cashier summary, expenses, and business insights.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5 bg-light" id="portals">
    <div class="container py-4">
        <h2 class="section-title mb-2">Access your main RetailEase portals</h2>
        <p class="section-subtitle mb-5">
            Choose how you want to enter the system based on your role and store activity.
        </p>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="portal-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-person-circle"></i></div>
                    <h4 class="fw-bold">Login Portal</h4>
                    <p class="text-secondary">
                        Sign in to your RetailEase account to continue to your assigned dashboard and business tools.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-re-primary">Open Login</a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="portal-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-upc-scan"></i></div>
                    <h4 class="fw-bold">POS Terminal</h4>
                    <p class="text-secondary">
                        Open the cashier terminal for product search, barcode entry, checkout, and printable receipts.
                    </p>
                    <a href="{{ auth()->check() ? route('pos.index') : route('login') }}" class="btn btn-dark">Open POS</a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="portal-card h-100 p-4">
                    <div class="icon-wrap mb-3"><i class="bi bi-speedometer2"></i></div>
                    <h4 class="fw-bold">Admin Dashboard</h4>
                    <p class="text-secondary">
                        Access business-wide controls for products, staff, suppliers, settings, transactions, and reports.
                    </p>
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="btn btn-outline-dark">Open Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <div>
            <strong>RetailEase</strong> — Smart POS & Retail Operations
        </div>
        <div>
            © {{ date('Y') }} RetailEase
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('load', function () {
        const overlay = document.getElementById('retaileaseWelcomeOverlay');
        const progress = document.getElementById('retaileaseWelcomeBar');

        if (progress) {
            setTimeout(() => {
                progress.style.width = '100%';
            }, 150);
        }

        setTimeout(() => {
            if (overlay) {
                overlay.classList.add('hide');
            }
        }, 2300);
    });
</script>

</body>
</html>
