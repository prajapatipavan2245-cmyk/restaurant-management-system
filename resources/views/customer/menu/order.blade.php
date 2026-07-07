<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu — Table {{ $table->table_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
        --ink:       #0F172A;
        --ink-2:     #334155;
        --ink-3:     #64748B;
        --ink-4:     #94A3B8;
        --line:      #E2E8F0;
        --line-2:    #F1F5F9;
        --surface:   #FFFFFF;
        --canvas:    #F8FAFC;
        --blue:      #2563EB;
        --blue-bg:   #EFF6FF;
        --blue-dim:  #DBEAFE;
        --green:     #059669;
        --green-bg:  #ECFDF5;
        --red:       #DC2626;
        --red-bg:    #FEF2F2;
        --amber:     #D97706;
        --amber-bg:  #FFFBEB;
        --font:      'Inter', system-ui, -apple-system, sans-serif;
        --mono:      'SF Mono', 'Fira Code', ui-monospace, monospace;
        --topbar-h:  52px;
    }

    html, body { height: 100%; font-family: var(--font); color: var(--ink); background: var(--canvas); -webkit-font-smoothing: antialiased; font-size: 14px; }

    /* TOPBAR */
    .cm-topbar {
        height: var(--topbar-h);
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        display: flex; align-items: center; justify-content: space-between;
        padding: 0 20px;
        position: sticky; top: 0; z-index: 40;
    }
    .cm-logo { display:flex; align-items:center; gap:8px; text-decoration:none; }
    .cm-logo-icon { width:28px; height:28px; background:var(--blue); border-radius:7px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .cm-logo-icon svg { width:14px; height:14px; color:#fff; }
    .cm-logo-text { font-size:13px; font-weight:600; color:var(--ink); letter-spacing:-0.01em; }
    .cm-logo-text span { color:var(--blue); }
    .cm-topbar-meta { display:flex; align-items:center; gap:16px; }
    .cm-table-info { text-align:right; }
    .cm-table-label { font-size:10.5px; color:var(--ink-4); text-transform:uppercase; letter-spacing:0.04em; }
    .cm-table-val { font-size:13px; font-weight:600; color:var(--ink); font-family:var(--mono); }
    .cm-refresh-btn { width:32px; height:32px; border-radius:7px; border:1px solid var(--line); background:transparent; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--ink-3); transition:background .1s; }
    .cm-refresh-btn:hover { background:var(--canvas); }
    .cm-refresh-btn svg { width:14px; height:14px; }

    /* PAGE */
    .cm-page { max-width: 1200px; margin: 0 auto; padding: 20px; display:grid; grid-template-columns: 1fr 320px; gap:16px; align-items:start; }
    @media(max-width:1024px){ .cm-page{grid-template-columns:1fr;} .cm-cart-col{order:-1;} }

    /* CATEGORY TABS */
    .cm-cat-tabs { display:flex; flex-wrap:wrap; gap:6px; margin-bottom:16px; }
    .cat-tab {
        padding: 6px 13px;
        border-radius: 99px;
        border: 1px solid var(--line);
        background: var(--surface);
        font-size: 12px; font-weight:500;
        color: var(--ink-3);
        cursor: pointer;
        display: flex; align-items:center; gap:6px;
        transition: all .12s;
    }
    .cat-tab:hover { background: var(--canvas); color:var(--ink); }
    .cat-tab.active { background: var(--ink); color: #fff; border-color: var(--ink); }
    .cat-count { font-size:10px; background: rgba(255,255,255,0.2); padding:1px 5px; border-radius:99px; }
    .cat-tab:not(.active) .cat-count { background: var(--line-2); color:var(--ink-4); }

    /* PRODUCT GRID */
    .product-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:10px; }

    .product-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 10px;
        padding: 13px 14px;
        display: flex; gap: 12px;
        transition: box-shadow .12s, border-color .12s;
    }
    .product-card:hover:not(.is-out) { box-shadow: 0 3px 12px rgba(15,23,42,0.06); border-color: var(--blue-dim); }
    .product-card.is-out { opacity: 0.52; }

    .product-thumb {
        width: 76px; height: 76px; border-radius: 8px;
        overflow: hidden; flex-shrink: 0;
        background: var(--canvas);
        border: 1px solid var(--line);
        display:flex; align-items:center; justify-content:center;
    }
    .product-thumb img { width:100%; height:100%; object-fit:cover; }
    .product-thumb svg { width:28px; height:28px; color:var(--ink-4); }

    .product-info { flex:1; min-width:0; display:flex; flex-direction:column; }
    .product-name { font-size:13px; font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .product-desc { font-size:11.5px; color:var(--ink-3); margin-top:2px; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
    .product-footer { display:flex; align-items:center; justify-content:space-between; margin-top:auto; padding-top:8px; }
    .product-price { font-size:15px; font-weight:700; color:var(--ink); font-family:var(--mono); }
    .product-stock-ok  { font-size:10px; color:var(--green); font-weight:500; }
    .product-stock-out { font-size:10px; color:var(--red); font-weight:500; }

    .add-btn {
        width:30px; height:30px; border-radius:7px;
        background:var(--blue); border:none;
        display:flex; align-items:center; justify-content:center;
        cursor:pointer; flex-shrink:0;
        transition:background .1s;
    }
    .add-btn:hover { background:#1D4ED8; }
    .add-btn svg { width:14px; height:14px; color:#fff; }
    .add-btn:disabled { background:var(--line); cursor:not-allowed; }
    .add-btn:disabled svg { color:var(--ink-4); }

    /* EMPTY */
    .cm-empty { text-align:center; padding:56px 20px; background:var(--surface); border:1px solid var(--line); border-radius:10px; }
    .cm-empty svg { width:36px; height:36px; color:var(--line); margin:0 auto 10px; }
    .cm-empty p { font-size:13px; color:var(--ink-2); font-weight:500; }
    .cm-empty p + p { font-size:12px; color:var(--ink-4); margin-top:3px; }

    /* CART PANEL */
    .cm-cart { background:var(--surface); border:1px solid var(--line); border-radius:10px; overflow:hidden; position:sticky; top:calc(var(--topbar-h) + 16px); }
    .cm-cart-head { display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid var(--line); }
    .cm-cart-title { font-size:12px; font-weight:600; color:var(--ink); text-transform:uppercase; letter-spacing:0.04em; display:flex; align-items:center; gap:6px; }
    .cm-cart-title svg { width:14px; height:14px; color:var(--ink-3); }
    .cm-cart-count { font-size:11px; font-weight:700; background:var(--canvas); border:1px solid var(--line); color:var(--ink-2); padding:1px 8px; border-radius:99px; font-family:var(--mono); }

    .cm-cart-list { padding:12px 14px; max-height:340px; overflow-y:auto; }
    .cm-cart-list::-webkit-scrollbar { width:4px; }
    .cm-cart-list::-webkit-scrollbar-track { background:var(--canvas); }
    .cm-cart-list::-webkit-scrollbar-thumb { background:var(--line); border-radius:4px; }

    .cm-cart-empty { text-align:center; padding:36px 12px; color:var(--ink-4); font-size:12px; }
    .cm-cart-empty svg { width:28px; height:28px; color:var(--line); margin:0 auto 8px; }

    .cart-item { background:var(--canvas); border:1px solid var(--line); border-radius:8px; padding:10px 11px; margin-bottom:8px; }
    .cart-item:last-child { margin-bottom:0; }
    .cart-item-top { display:flex; justify-content:space-between; align-items:flex-start; gap:8px; }
    .cart-item-name { font-size:12px; font-weight:600; color:var(--ink); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
    .cart-item-price { font-size:11px; color:var(--ink-4); font-family:var(--mono); margin-top:1px; }
    .cart-stepper { display:flex; align-items:center; gap:4px; flex-shrink:0; background:var(--surface); border:1px solid var(--line); border-radius:6px; padding:2px; }
    .cart-qty-btn { width:20px; height:20px; border-radius:4px; border:none; background:transparent; display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--ink-3); transition:background .1s; }
    .cart-qty-btn:hover { background:var(--canvas); }
    .cart-qty-btn svg { width:10px; height:10px; }
    .cart-qty-val { font-size:12px; font-weight:600; width:18px; text-align:center; font-family:var(--mono); }
    .cart-item-bot { display:flex; justify-content:space-between; align-items:center; margin-top:8px; padding-top:8px; border-top:1px solid var(--line); }
    .cart-item-total { font-size:13px; font-weight:700; color:var(--blue); font-family:var(--mono); }
    .cart-item-remove { font-size:11px; font-weight:500; color:var(--ink-4); background:none; border:none; cursor:pointer; }
    .cart-item-remove:hover { color:var(--red); }

    /* TOTALS */
    .cm-totals { border-top:1px solid var(--line); padding:13px 16px; }
    .cm-totals-row { display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--ink-3); padding:4px 0; }
    .cm-totals-row .tv { font-weight:600; color:var(--ink); font-family:var(--mono); }
    .cm-totals-row.grand { border-top:1px solid var(--line); margin-top:6px; padding-top:10px; font-size:14px; font-weight:700; color:var(--ink); }
    .cm-totals-row.grand .tv { color:var(--blue); font-size:16px; }

    /* CART ACTIONS */
    .cm-cart-actions { padding:12px 16px 16px; display:flex; flex-direction:column; gap:8px; }
    .cm-submit-btn { width:100%; display:flex; align-items:center; justify-content:center; gap:7px; padding:10px; background:var(--blue); color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; transition:background .12s; }
    .cm-submit-btn:hover { background:#1D4ED8; }
    .cm-submit-btn:disabled { background:var(--line); color:var(--ink-4); cursor:not-allowed; }
    .cm-submit-btn svg { width:15px; height:15px; }
    .cm-clear-btn { width:100%; padding:8px; background:transparent; border:1px solid var(--line); color:var(--ink-3); border-radius:8px; font-size:12px; font-weight:500; cursor:pointer; transition:background .1s; }
    .cm-clear-btn:hover { background:var(--canvas); color:var(--ink-2); }

    /* MODAL */
    .cm-modal-bg { position:fixed; inset:0; background:rgba(15,23,42,0.4); backdrop-filter:blur(2px); z-index:200; display:none; align-items:center; justify-content:center; }
    .cm-modal-bg.open { display:flex; }
    .cm-modal { background:var(--surface); border:1px solid var(--line); border-radius:12px; padding:22px 24px; max-width:380px; width:calc(100% - 32px); box-shadow:0 16px 48px rgba(0,0,0,0.12); }
    .cm-modal h3 { font-size:14px; font-weight:600; color:var(--ink); margin-bottom:4px; }
    .cm-modal p { font-size:12px; color:var(--ink-3); margin-bottom:12px; }
    .cm-modal-textarea { width:100%; padding:9px 11px; border-radius:7px; border:1px solid var(--line); font-size:12.5px; font-family:var(--font); color:var(--ink); resize:vertical; min-height:80px; transition:border-color .12s; }
    .cm-modal-textarea:focus { outline:none; border-color:var(--blue); box-shadow:0 0 0 3px var(--blue-bg); }
    .cm-modal-actions { display:flex; gap:8px; margin-top:16px; }
    .cm-modal-cancel { flex:1; padding:9px; background:var(--canvas); border:1px solid var(--line); border-radius:7px; font-size:12.5px; font-weight:500; color:var(--ink-2); cursor:pointer; }
    .cm-modal-cancel:hover { background:var(--line-2); }
    .cm-modal-confirm { flex:1; padding:9px; background:var(--blue); border:none; border-radius:7px; font-size:12.5px; font-weight:600; color:#fff; cursor:pointer; transition:background .1s; }
    .cm-modal-confirm:hover { background:#1D4ED8; }

    /* TOAST */
    .cm-toast-wrap { position:fixed; top:16px; right:16px; z-index:999; display:flex; flex-direction:column; gap:6px; }
    .cm-toast { padding:9px 15px; border-radius:8px; font-size:12px; font-weight:500; border:1px solid; min-width:200px; max-width:280px; box-shadow:0 4px 14px rgba(0,0,0,0.08); animation: cmFadeIn .2s ease; }
    @keyframes cmFadeIn { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
    .toast-success { background:var(--green-bg); border-color:#A7F3D0; color:#065F46; }
    .toast-warning { background:var(--amber-bg); border-color:#FDE68A; color:#92400E; }
    .toast-error   { background:var(--red-bg);   border-color:#FECACA; color:#991B1B; }
    </style>
</head>
<body>

<header class="cm-topbar">
    <div class="cm-logo">
        <div class="cm-logo-icon">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <span class="cm-logo-text">Restaurant<span>MS</span></span>
    </div>
    <div class="cm-topbar-meta">
        <div class="cm-table-info" style="text-align:right;border-right:1px solid var(--line);padding-right:14px;">
            <div class="cm-table-label">Table</div>
            <div class="cm-table-val">{{ $table->table_number }}</div>
        </div>
        <div class="cm-table-info" style="text-align:right;">
            <div class="cm-table-label">Capacity</div>
            <div class="cm-table-val">{{ $table->capacity }} pax</div>
        </div>
        <button onclick="location.reload()" class="cm-refresh-btn" title="Refresh menu">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
        </button>
    </div>
</header>

<div class="cm-page">
    {{-- Left: Menu --}}
    <div>
        <div class="cm-cat-tabs" id="categoryTabs">
            <button onclick="filterCategory('all')" class="cat-tab active" data-category="all">
                All items
            </button>
            @foreach($categories as $category => $items)
            <button onclick="filterCategory('{{ Str::slug($category) }}')" class="cat-tab" data-category="{{ Str::slug($category) }}">
                {{ $category }}
                <span class="cat-count">{{ $items->count() }}</span>
            </button>
            @endforeach
        </div>

        @if($categories->isEmpty())
        <div class="cm-empty">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5"/></svg>
            <p>No menu items available</p>
            <p>Please check back soon</p>
        </div>
        @else
        <div class="product-grid" id="productGrid">
            @foreach($categories as $category => $items)
                @foreach($items as $product)
                <div class="product-card {{ $product->stock_quantity <= 0 ? 'is-out' : '' }}" data-category="{{ Str::slug($category) }}">
                    <div class="product-thumb">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @endif
                    </div>
                    <div class="product-info">
                        <div class="product-name">{{ $product->name }}</div>
                        @if($product->description)
                        <div class="product-desc">{{ $product->description }}</div>
                        @endif
                        <div class="product-footer">
                            <div>
                                <div class="product-price">₹{{ number_format($product->price, 2) }}</div>
                                @if($product->stock_quantity > 0)
                                    <div class="product-stock-ok">In stock</div>
                                @else
                                    <div class="product-stock-out">Out of stock</div>
                                @endif
                            </div>
                            <button class="add-btn"
                                onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})"
                                {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
        @endif
    </div>

    {{-- Right: Cart --}}
    <div class="cm-cart-col">
        <div class="cm-cart">
            <div class="cm-cart-head">
                <div class="cm-cart-title">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Order basket
                </div>
                <span class="cm-cart-count" id="cartCount">0</span>
            </div>

            <div class="cm-cart-list" id="cartItems">
                <div class="cm-cart-empty">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    No items added yet
                </div>
            </div>

            <div class="cm-totals">
                <div class="cm-totals-row"><span>Subtotal</span><span class="tv" id="subtotal">₹0.00</span></div>
                <div class="cm-totals-row"><span>Tax (5%)</span><span class="tv" id="tax">₹0.00</span></div>
                <div class="cm-totals-row grand"><span>Total</span><span class="tv" id="grandTotal">₹0.00</span></div>
            </div>

            <div class="cm-cart-actions">
                <button onclick="submitOrder()" class="cm-submit-btn" id="submitOrderBtn" disabled>
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    Place order
                </button>
                <button onclick="clearCart()" class="cm-clear-btn">Clear basket</button>
            </div>
        </div>
    </div>
</div>

{{-- Special instructions modal --}}
<div id="instructionsModal" class="cm-modal-bg">
    <div class="cm-modal">
        <h3>Special instructions</h3>
        <p>Any kitchen notes? (e.g. non-spicy, no onion, allergy info)</p>
        <textarea id="specialInstructions" class="cm-modal-textarea" placeholder="Enter instructions here..."></textarea>
        <div class="cm-modal-actions">
            <button onclick="closeInstructions()" class="cm-modal-cancel">Cancel</button>
            <button onclick="confirmOrder()" class="cm-modal-confirm">Confirm order</button>
        </div>
    </div>
</div>

<div class="cm-toast-wrap" id="toastWrap"></div>

<script>
let cart = [];
const taxRate = 0.05;
const tableId = {{ $table->id }};
const orderStatusRoute = '{{ route("customer.order.status", ["orderId" => "PLACEHOLDER"]) }}';

function filterCategory(category) {
    document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
    document.querySelector(`[data-category="${category}"]`).classList.add('active');
    document.querySelectorAll('.product-card').forEach(p => {
        p.style.display = (category === 'all' || p.dataset.category === category) ? '' : 'none';
    });
}

function addToCart(productId, name, price) {
    const existing = cart.find(i => i.product_id === productId);
    if (existing) existing.quantity++;
    else cart.push({ product_id: productId, name, price, quantity: 1 });
    updateCart();
    showToast(`${name} added`, 'success');
}

function removeFromCart(index) {
    const item = cart[index];
    cart.splice(index, 1);
    updateCart();
    showToast(`${item.name} removed`, 'warning');
}

function updateQuantity(index, change) {
    cart[index].quantity += change;
    if (cart[index].quantity <= 0) cart.splice(index, 1);
    updateCart();
}

function updateCart() {
    const cartItems = document.getElementById('cartItems');
    const submitBtn = document.getElementById('submitOrderBtn');

    if (cart.length === 0) {
        cartItems.innerHTML = `<div class="cm-cart-empty"><svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>No items added yet</div>`;
        document.getElementById('subtotal').textContent = '₹0.00';
        document.getElementById('tax').textContent = '₹0.00';
        document.getElementById('grandTotal').textContent = '₹0.00';
        document.getElementById('cartCount').textContent = '0';
        submitBtn.disabled = true;
        return;
    }

    let html = '';
    let subtotal = 0;
    cart.forEach((item, index) => {
        const total = item.price * item.quantity;
        subtotal += total;
        html += `<div class="cart-item">
            <div class="cart-item-top">
                <div style="flex:1;min-width:0;">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">₹${item.price.toFixed(2)} each</div>
                </div>
                <div class="cart-stepper">
                    <button type="button" onclick="updateQuantity(${index}, -1)" class="cart-qty-btn"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg></button>
                    <span class="cart-qty-val">${item.quantity}</span>
                    <button type="button" onclick="updateQuantity(${index}, 1)" class="cart-qty-btn"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg></button>
                </div>
            </div>
            <div class="cart-item-bot">
                <span class="cart-item-total">₹${total.toFixed(2)}</span>
                <button onclick="removeFromCart(${index})" class="cart-item-remove">Remove</button>
            </div>
        </div>`;
    });

    cartItems.innerHTML = html;
    const tax = subtotal * taxRate;
    const grand = subtotal + tax;
    document.getElementById('subtotal').textContent = `₹${subtotal.toFixed(2)}`;
    document.getElementById('tax').textContent = `₹${tax.toFixed(2)}`;
    document.getElementById('grandTotal').textContent = `₹${grand.toFixed(2)}`;
    document.getElementById('cartCount').textContent = cart.reduce((s, i) => s + i.quantity, 0);
    submitBtn.disabled = false;
}

function clearCart() {
    if (!cart.length) return;
    if (confirm('Clear all items from basket?')) { cart = []; updateCart(); showToast('Basket cleared', 'warning'); }
}

function submitOrder() {
    if (!cart.length) { showToast('Add at least one item first', 'error'); return; }
    document.getElementById('instructionsModal').classList.add('open');
}

function closeInstructions() {
    document.getElementById('instructionsModal').classList.remove('open');
}

function confirmOrder() {
    const instructions = document.getElementById('specialInstructions').value;
    closeInstructions();
    const submitBtn = document.getElementById('submitOrderBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>Placing order...</span>';

    fetch('{{ route("customer.submit.order") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ table_id: tableId, items: cart.map(i => ({ product_id: i.product_id, quantity: i.quantity })), special_instructions: instructions })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Order placed! #' + data.order_number, 'success');
            cart = []; updateCart();
            document.getElementById('specialInstructions').value = '';
            setTimeout(() => { window.location.href = orderStatusRoute.replace('PLACEHOLDER', data.order_id); }, 1800);
        } else {
            showToast('Failed to place order. Please try again.', 'error');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width:15px;height:15px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg> Place order';
        }
    })
    .catch(() => {
        showToast('Network error. Please try again.', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Place order';
    });
}

function showToast(message, type) {
    const wrap = document.getElementById('toastWrap');
    const t = document.createElement('div');
    t.className = `cm-toast toast-${type}`;
    t.textContent = message;
    wrap.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transition = 'opacity .2s'; setTimeout(() => t.remove(), 200); }, 2600);
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeInstructions(); });
</script>
</body>
</html>