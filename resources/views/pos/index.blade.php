<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetailEase POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background:#f4f7fb;
            font-family:Arial, Helvetica, sans-serif;
        }
        .topbar{
            background:#0f172a;
            color:#fff;
            padding:14px 22px;
        }
        .layout{
            min-height:calc(100vh - 64px);
        }
        .product-panel{
            background:#ffffff;
            border-right:1px solid #e5e7eb;
            min-height:calc(100vh - 64px);
            padding:20px;
        }
        .cart-panel{
            background:#f8fafc;
            min-height:calc(100vh - 64px);
            padding:20px;
        }
        .product-card{
            border:1px solid #e5e7eb;
            border-radius:14px;
            padding:14px;
            background:#fff;
            transition:.2s ease;
            height:100%;
        }
        .product-card:hover{
            box-shadow:0 8px 20px rgba(0,0,0,.08);
            transform:translateY(-2px);
        }
        .product-name{
            font-weight:700;
            font-size:15px;
            margin-bottom:6px;
        }
        .product-meta{
            color:#64748b;
            font-size:13px;
        }
        .price-tag{
            font-size:18px;
            font-weight:700;
            color:#0f172a;
        }
        .cart-box{
            background:#fff;
            border:1px solid #e5e7eb;
            border-radius:16px;
            padding:16px;
        }
        .cart-item{
            border-bottom:1px solid #eef2f7;
            padding:10px 0;
        }
        .cart-item:last-child{
            border-bottom:none;
        }
        .summary-row{
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
        }
        .checkout-btn{
            width:100%;
            padding:14px;
            border:none;
            border-radius:12px;
            background:#1d4ed8;
            color:white;
            font-weight:700;
        }
        .checkout-btn:hover{
            background:#1e40af;
        }
        .qty-btn{
            width:30px;
            height:30px;
            border:none;
            border-radius:8px;
            background:#e2e8f0;
            font-weight:bold;
        }
        .badge-soft{
            display:inline-block;
            background:#dbeafe;
            color:#1d4ed8;
            border-radius:999px;
            padding:4px 10px;
            font-size:12px;
            font-weight:600;
        }
    </style>
</head>
<body>
    <div class="topbar d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-0">RetailEase POS Terminal</h4>
            <small class="text-light-emphasis">Fast checkout, shift-based cashier workflow</small>
        </div>
        <div class="text-end">
            <div><strong>Cashier:</strong> {{ auth()->user()->name ?? 'Cashier' }}</div>
            <div><strong>Shift:</strong> {{ $shift->status ?? 'Open' }}</div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row layout">
            <div class="col-lg-8 product-panel">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="mb-1">Products</h5>
                        <small class="text-muted">Search and add products to cart</small>
                    </div>
                    <div class="w-50">
                        <input type="text" id="productSearch" class="form-control" placeholder="Search product by name">
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row g-3" id="productGrid">
                    @forelse($products as $product)
                        <div class="col-md-4 product-item"
                             data-name="{{ strtolower($product->name) }}"
                             data-id="{{ $product->id }}"
                             data-price="{{ $product->selling_price ?? $product->price ?? 0 }}"
                             data-stock="{{ $product->stock_qty ?? 0 }}">
                            <div class="product-card">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <span class="badge-soft">SKU: {{ $product->sku ?? 'N/A' }}</span>
                                    <span class="price-tag">
                                        ₦{{ number_format($product->selling_price ?? $product->price ?? 0, 2) }}
                                    </span>
                                </div>

                                <div class="product-name">{{ $product->name }}</div>
                                <div class="product-meta mb-3">
                                    Stock: {{ $product->stock_qty ?? 0 }}
                                </div>

                                <button
                                    type="button"
                                    class="btn btn-dark w-100"
                                    onclick="addToCart(
                                        '{{ $product->id }}',
                                        '{{ addslashes($product->name) }}',
                                        {{ (float) ($product->selling_price ?? $product->price ?? 0) }},
                                        {{ (int) ($product->stock_qty ?? 0) }}
                                    )"
                                >
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning">No active products found.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4 cart-panel">
                <div class="cart-box mb-3">
                    <h5 class="mb-3">Customer</h5>
                    <select id="customer_id" class="form-select">
                        <option value="">Walk-in Customer</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="cart-box mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Cart</h5>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCart()">Clear</button>
                    </div>

                    <div id="cartItems">
                        <p class="text-muted mb-0">No items in cart.</p>
                    </div>
                </div>

                <div class="cart-box">
                    <h5 class="mb-3">Checkout</h5>

                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select id="payment_method" class="form-select">
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                            <option value="card">Card</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cash Received</label>
                        <input type="number" id="cash_received" class="form-control" min="0" step="0.01" value="0">
                    </div>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <strong id="subtotalText">₦0.00</strong>
                    </div>
                    <div class="summary-row">
                        <span>Items</span>
                        <strong id="itemsCount">0</strong>
                    </div>
                    <div class="summary-row">
                        <span>Balance</span>
                        <strong id="balanceText">₦0.00</strong>
                    </div>

                    <hr>

                    <div class="summary-row">
                        <span>Total</span>
                        <strong id="totalText">₦0.00</strong>
                    </div>

                    <button type="button" class="checkout-btn mt-3" onclick="submitCheckout()">
                        Complete Sale
                    </button>

                    <form id="checkoutForm" method="POST" action="{{ route('checkout') }}" class="d-none">
                        @csrf
                        <input type="hidden" name="customer_id" id="form_customer_id">
                        <input type="hidden" name="payment_method" id="form_payment_method">
                        <input type="hidden" name="cash_received" id="form_cash_received">
                        <div id="hiddenCartFields"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script>
    let cart = [];

    function addToCart(id, name, price, stock) {
        let existing = cart.find(item => item.id == id);

        if (existing) {
            if (existing.qty < stock) {
                existing.qty++;
            } else {
                alert('No more stock available for this product.');
            }
        } else {
            if (stock < 1) {
                alert('This product is out of stock.');
                return;
            }

            cart.push({
                id: id,
                name: name,
                price: Number(price),
                qty: 1,
                stock: Number(stock)
            });
        }

        renderCart();
    }

    function changeQty(id, action) {
        let item = cart.find(i => i.id == id);
        if (!item) return;

        if (action === 'inc') {
            if (item.qty < item.stock) {
                item.qty++;
            }
        }

        if (action === 'dec') {
            item.qty--;
            if (item.qty <= 0) {
                cart = cart.filter(i => i.id != id);
            }
        }

        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function formatMoney(value) {
        return '₦' + Number(value).toLocaleString(undefined, {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function renderCart() {
        const cartItems = document.getElementById('cartItems');
        const subtotalText = document.getElementById('subtotalText');
        const totalText = document.getElementById('totalText');
        const balanceText = document.getElementById('balanceText');
        const itemsCount = document.getElementById('itemsCount');

        if (cart.length === 0) {
            cartItems.innerHTML = '<p class="text-muted mb-0">No items in cart.</p>';
            subtotalText.textContent = formatMoney(0);
            totalText.textContent = formatMoney(0);
            balanceText.textContent = formatMoney(0);
            itemsCount.textContent = 0;
            return;
        }

        let subtotal = 0;
        let totalItems = 0;

        cartItems.innerHTML = '';

        cart.forEach(item => {
            let lineTotal = item.price * item.qty;
            subtotal += lineTotal;
            totalItems += item.qty;

            cartItems.innerHTML += `
                <div class="cart-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>${item.name}</strong><br>
                            <small class="text-muted">${formatMoney(item.price)} x ${item.qty}</small>
                        </div>
                        <div class="text-end">
                            <strong>${formatMoney(lineTotal)}</strong>
                        </div>
                    </div>
                    <div class="mt-2 d-flex gap-2">
                        <button type="button" class="qty-btn" onclick="changeQty('${item.id}', 'dec')">-</button>
                        <button type="button" class="qty-btn" onclick="changeQty('${item.id}', 'inc')">+</button>
                    </div>
                </div>
            `;
        });

        const cashReceived = Number(document.getElementById('cash_received').value || 0);
        const balance = cashReceived - subtotal;

        subtotalText.textContent = formatMoney(subtotal);
        totalText.textContent = formatMoney(subtotal);
        balanceText.textContent = formatMoney(balance < 0 ? 0 : balance);
        itemsCount.textContent = totalItems;
    }

    function submitCheckout() {
        if (cart.length === 0) {
            alert('Cart is empty.');
            return;
        }

        const customerId = document.getElementById('customer_id').value;
        const paymentMethod = document.getElementById('payment_method').value;
        const cashReceived = document.getElementById('cash_received').value || 0;
        const hiddenFields = document.getElementById('hiddenCartFields');

        hiddenFields.innerHTML = '';

        cart.forEach((item, index) => {
            hiddenFields.innerHTML += `
                <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
            `;
        });

        document.getElementById('form_customer_id').value = customerId;
        document.getElementById('form_payment_method').value = paymentMethod;
        document.getElementById('form_cash_received').value = cashReceived;

        document.getElementById('checkoutForm').submit();
    }

    document.getElementById('cash_received').addEventListener('input', renderCart);

    document.getElementById('productSearch').addEventListener('keyup', function () {
        let term = this.value.toLowerCase();
        let items = document.querySelectorAll('.product-item');

        items.forEach(item => {
            let name = item.dataset.name;
            item.style.display = name.includes(term) ? '' : 'none';
        });
    });

    renderCart();
</script>
</body>
</html>
