@extends('layouts.app')

@section('title', 'Create Order')

@push('styles')
<style>
/* ─── HEADER ─── */
.oc-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:10px; }
.oc-title { font-size:18px; font-weight:600; color:var(--ink); letter-spacing:-0.01em; }
.oc-sub { font-size:12px; color:var(--ink-4); margin-top:2px; }
.btn-outline { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:1px solid var(--line); background:var(--surface); font-size:12px; font-weight:500; color:var(--ink-2); cursor:pointer; text-decoration:none; transition:background .1s,border-color .1s; }
.btn-outline:hover { background:var(--canvas); border-color:var(--ink-4); }
.btn-outline svg { width:13px; height:13px; }

/* ─── LAYOUT ─── */
.oc-grid { display:grid; grid-template-columns:1fr 340px; gap:16px; margin-bottom:16px; align-items:start; }
@media(max-width:1024px){ .oc-grid{grid-template-columns:1fr;} }

/* ─── PANEL ─── */
.oc-panel { background:var(--surface); border:1px solid var(--line); border-radius:10px; overflow:hidden; }
.oc-panel-head { display:flex; align-items:center; justify-content:space-between; padding:13px 18px; border-bottom:1px solid var(--line); flex-wrap:wrap; gap:10px; }
.oc-panel-title { font-size:12px; font-weight:600; color:var(--ink); text-transform:uppercase; letter-spacing:0.04em; }
.oc-panel-body { padding:18px; }

/* ─── FORM FIELDS ─── */
.field-group { margin-bottom: 16px; }
.field-label { display:block; font-size:12px; font-weight:500; color:var(--ink-2); margin-bottom:6px; }
.field-label .req { color: var(--red); }
.field-input, .field-select, .field-textarea {
    width: 100%;
    padding: 8px 11px;
    border-radius: 7px;
    border: 1px solid var(--line);
    background: var(--surface);
    font-size: 13px;
    color: var(--ink);
    font-family: var(--font);
    transition: border-color .12s;
}
.field-input:focus, .field-select:focus, .field-textarea:focus { outline:none; border-color: var(--blue); box-shadow: 0 0 0 3px var(--blue-bg); }
.field-input.has-error, .field-select.has-error { border-color: var(--red); }
.field-error { font-size: 11px; color: var(--red); margin-top: 4px; }
.field-textarea { resize: vertical; min-height: 70px; }

/* ─── ORDER SUMMARY ─── */
.summary-panel { position: sticky; top: calc(var(--topbar-h) + 16px); }
.cart-list { padding: 14px 16px; max-height: 320px; overflow-y: auto; }
.cart-empty { text-align:center; padding: 36px 12px; color: var(--ink-4); font-size: 12.5px; }
.cart-empty svg { width: 32px; height: 32px; margin: 0 auto 10px; color: var(--line); }

.cart-item {
    background: var(--canvas);
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 10px 12px;
    margin-bottom: 8px;
}
.cart-item:last-child { margin-bottom: 0; }
.cart-item-top { display:flex; justify-content:space-between; align-items:flex-start; gap:8px; }
.cart-item-name { font-size: 12.5px; font-weight: 600; color: var(--ink); }
.cart-item-unit { font-size: 11px; color: var(--ink-4); margin-top: 2px; font-family: var(--mono); }
.cart-qty-stepper { display:flex; align-items:center; gap:4px; flex-shrink:0; }
.qty-btn { width:22px; height:22px; border-radius:5px; border:1px solid var(--line); background:var(--surface); display:flex; align-items:center; justify-content:center; cursor:pointer; color:var(--ink-3); transition:background .1s; }
.qty-btn:hover { background: var(--canvas); }
.qty-btn svg { width:11px; height:11px; }
.qty-val { font-size:12px; font-weight:600; width:18px; text-align:center; font-family:var(--mono); }
.cart-item-bottom { display:flex; justify-content:space-between; align-items:center; margin-top:8px; }
.cart-item-total { font-size: 13px; font-weight: 700; color: var(--blue); font-family: var(--mono); }
.cart-remove { font-size: 11px; color: var(--red); background:none; border:none; cursor:pointer; font-weight:500; }
.cart-remove:hover { text-decoration: underline; }

/* ─── TOTALS ─── */
.totals-block { border-top: 1px solid var(--line); padding: 14px 16px; }
.totals-row { display:flex; justify-content:space-between; align-items:center; font-size:12.5px; color:var(--ink-3); padding: 5px 0; }
.totals-row .t-val { font-weight:600; color: var(--ink); font-family: var(--mono); }
.discount-input { width: 80px; text-align:right; padding: 4px 8px; border-radius:5px; border:1px solid var(--line); font-size:12px; font-family: var(--mono); }
.totals-row.grand { border-top:1px solid var(--line); margin-top:6px; padding-top:10px; font-size:15px; font-weight:700; color:var(--ink); }
.totals-row.grand .t-val { color: var(--blue); font-size:17px; }

.submit-btn {
    width:100%;
    display:flex; align-items:center; justify-content:center; gap:8px;
    background: var(--blue);
    color: #fff;
    font-weight: 600;
    font-size: 13.5px;
    padding: 11px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    margin: 14px 16px 16px;
    width: calc(100% - 32px);
    transition: background .12s;
}
.submit-btn:hover { background: #1D4ED8; }
.submit-btn svg { width: 15px; height: 15px; }

/* ─── PRODUCT TOOLBAR ─── */
.product-toolbar { display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
.search-wrap { position: relative; }
.search-wrap svg { position:absolute; left:9px; top:50%; transform:translateY(-50%); width:13px; height:13px; color:var(--ink-4); }
.search-input { width: 200px; padding: 6px 10px 6px 28px; border-radius: 7px; border: 1px solid var(--line); background: var(--canvas); font-size: 12px; }
.search-input:focus { outline:none; border-color: var(--blue); background: var(--surface); }
.cat-select { padding: 6px 10px; border-radius: 7px; border: 1px solid var(--line); background: var(--canvas); font-size: 12px; color: var(--ink-2); }

/* ─── PRODUCT GRID ─── */
.product-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(168px, 1fr)); gap:12px; padding: 18px; }
.product-card {
    background: var(--surface);
    border: 1px solid var(--line);
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: box-shadow .12s, transform .12s, border-color .12s;
}
.product-card:hover { box-shadow: 0 4px 14px rgba(15,23,42,0.07); transform: translateY(-1px); border-color: var(--blue-dim); }
.product-card.is-out { opacity: 0.55; }

.product-img-wrap { position: relative; width: 100%; height: 110px; background: var(--canvas); }
.product-img-wrap img { width:100%; height:100%; object-fit:cover; }
.product-img-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; }
.product-img-placeholder svg { width: 32px; height: 32px; color: var(--ink-4); }
.out-overlay {
    position: absolute; inset: 0;
    background: rgba(15,23,42,0.55);
    display:flex; align-items:center; justify-content:center;
}
.out-tag { font-size: 10px; font-weight: 700; color:#fff; background: var(--red); padding: 3px 9px; border-radius: 5px; letter-spacing:0.03em; }

.product-info { padding: 10px 11px; }
.product-name { font-size: 12.5px; font-weight: 600; color: var(--ink); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.product-cat { font-size: 10.5px; color: var(--ink-4); margin-top: 1px; }
.product-price { font-size: 15px; font-weight: 700; color: var(--blue); font-family: var(--mono); margin-top: 5px; }
.product-stock { font-size: 10.5px; color: var(--green); margin-top: 2px; font-family: var(--mono); }

.add-btn {
    width: 100%;
    margin-top: 8px;
    padding: 7px;
    background: var(--blue);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 600;
    display: flex; align-items:center; justify-content:center; gap:5px;
    cursor: pointer;
    transition: background .12s;
}
.add-btn:hover { background: #1D4ED8; }
.add-btn svg { width: 12px; height: 12px; }
.add-btn:disabled { background: var(--line); color: var(--ink-4); cursor: not-allowed; }

/* ─── TOAST ─── */
.oc-toast-container { position: fixed; top: 16px; right: 16px; z-index: 999; display:flex; flex-direction:column; gap:8px; }
.oc-toast {
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 12.5px;
    font-weight: 500;
    color: #fff;
    min-width: 220px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    transition: transform .4s ease, opacity .4s ease;
}
</style>
@endpush

@section('content')

<div class="oc-header">
    <div>
        <div class="oc-title">Create Order</div>
        <div class="oc-sub">Build a new order ticket</div>
    </div>
    <a href="{{ route('orders.index') }}" class="btn-outline">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to orders
    </a>
</div>

<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
    @csrf

    <div class="oc-grid">
        {{-- Left column — order details --}}
        <div class="oc-panel">
            <div class="oc-panel-head"><span class="oc-panel-title">Order Details</span></div>
            <div class="oc-panel-body">

                <div class="field-group">
                    <label class="field-label" for="table_id">Table <span class="req">*</span></label>
                    <select name="table_id" id="table_id" class="field-select @error('table_id') has-error @enderror" required>
                        <option value="">Select table</option>
                        @foreach($tables as $table)
                            <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                {{ $table->table_number }} (Capacity: {{ $table->capacity }}) — {{ ucfirst($table->status) }}
                            </option>
                        @endforeach
                    </select>
                    @error('table_id')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="customer_id">Customer (optional)</label>
                    <select name="customer_id" id="customer_id" class="field-select">
                        <option value="">Walk-in customer</option>
                        @foreach($customers ?? [] as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone ?? 'N/A' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group">
                    <label class="field-label" for="staff_id">Staff</label>
                    <select name="staff_id" id="staff_id" class="field-select">
                        <option value="">Select staff</option>
                        @foreach($staff as $staff_member)
                            <option value="{{ $staff_member->id }}" {{ auth()->id() == $staff_member->id ? 'selected' : '' }}>
                                {{ $staff_member->name }} ({{ ucfirst($staff_member->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group" style="margin-bottom:0;">
                    <label class="field-label" for="special_instructions">Special instructions</label>
                    <textarea name="special_instructions" id="special_instructions" rows="3" class="field-textarea" placeholder="Any special requests for this order?">{{ old('special_instructions') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Right column — order summary --}}
        <div class="oc-panel summary-panel">
            <div class="oc-panel-head"><span class="oc-panel-title">Order Summary</span></div>

            <div id="cartItems" class="cart-list">
                <div class="cart-empty">
                    <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    No items added yet
                </div>
            </div>

            <div class="totals-block">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span class="t-val" id="subtotal">₹0.00</span>
                </div>
                <div class="totals-row">
                    <span>Discount</span>
                    <input type="number" name="discount" id="discount" value="0" class="discount-input" onchange="updateTotals()">
                </div>
                <div class="totals-row">
                    <span>Tax (5%)</span>
                    <span class="t-val" id="tax">₹0.00</span>
                </div>
                <div class="totals-row grand">
                    <span>Total</span>
                    <span class="t-val" id="grandTotal">₹0.00</span>
                </div>
            </div>

            <input type="hidden" name="items" id="itemsInput">
            <input type="hidden" name="total_amount" id="totalAmount">
            <input type="hidden" name="grand_total" id="grandTotalInput">

            <button type="submit" class="submit-btn" id="submitOrder">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Place order
            </button>
        </div>
    </div>
</form>

{{-- Product selection --}}
<div class="oc-panel">
    <div class="oc-panel-head">
        <span class="oc-panel-title">Select Products</span>
        <div class="product-toolbar">
            <div class="search-wrap">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/></svg>
                <input type="text" id="searchProduct" placeholder="Search products..." class="search-input">
            </div>
            <select id="categoryFilter" class="cat-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="product-grid" id="productGrid">
        @foreach($products as $product)
        <div class="product-card {{ $product->stock_quantity <= 0 ? 'is-out' : '' }}"
             data-product-id="{{ $product->id }}"
             data-product-name="{{ $product->name }}"
             data-product-price="{{ $product->price }}"
             data-category-id="{{ $product->category_id }}">

            <div class="product-img-wrap">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <div class="product-img-placeholder">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                @if($product->stock_quantity <= 0)
                <div class="out-overlay"><span class="out-tag">Out of stock</span></div>
                @endif
            </div>

            <div class="product-info">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-cat">{{ $product->category->name ?? 'N/A' }}</div>
                <div class="product-price">₹{{ number_format($product->price, 2) }}</div>
                @if($product->stock_quantity > 0)
                <div class="product-stock">{{ $product->stock_quantity }} in stock</div>
                @endif

                <button type="button" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})"
                        class="add-btn" {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Add to cart
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
let cart = [];
const taxRate = 0.05;

function addToCart(productId, name, price) {
    const existing = cart.find(item => item.product_id === productId);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ product_id: productId, name, price, quantity: 1 });
    }
    updateCart();
    showNotification(`${name} added to cart`, 'success');
}

function removeFromCart(index) {
    const item = cart[index];
    cart.splice(index, 1);
    updateCart();
    showNotification(`${item.name} removed from cart`, 'warning');
}

function updateQuantity(index, change) {
    const item = cart[index];
    item.quantity += change;
    if (item.quantity <= 0) cart.splice(index, 1);
    updateCart();
}

function updateCart() {
    const cartItems = document.getElementById('cartItems');
    const subtotalEl = document.getElementById('subtotal');
    const taxEl = document.getElementById('tax');
    const grandTotalEl = document.getElementById('grandTotal');
    const itemsInput = document.getElementById('itemsInput');
    const totalAmountInput = document.getElementById('totalAmount');
    const grandTotalInput = document.getElementById('grandTotalInput');

    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div class="cart-empty">
                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                No items added yet
            </div>`;
        subtotalEl.textContent = '₹0.00';
        taxEl.textContent = '₹0.00';
        grandTotalEl.textContent = '₹0.00';
        itemsInput.value = '';
        totalAmountInput.value = '0';
        grandTotalInput.value = '0';
        return;
    }

    let html = '';
    let subtotal = 0;

    cart.forEach((item, index) => {
        const total = item.price * item.quantity;
        subtotal += total;
        html += `
            <div class="cart-item">
                <div class="cart-item-top">
                    <div>
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-unit">₹${item.price.toFixed(2)} each</div>
                    </div>
                    <div class="cart-qty-stepper">
                        <button type="button" onclick="updateQuantity(${index}, -1)" class="qty-btn">
                            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4"/></svg>
                        </button>
                        <span class="qty-val">${item.quantity}</span>
                        <button type="button" onclick="updateQuantity(${index}, 1)" class="qty-btn">
                            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                </div>
                <div class="cart-item-bottom">
                    <span class="cart-item-total">₹${total.toFixed(2)}</span>
                    <button type="button" onclick="removeFromCart(${index})" class="cart-remove">Remove</button>
                </div>
            </div>
        `;
    });

    cartItems.innerHTML = html;

    const discountAmount = parseFloat(document.getElementById('discount').value) || 0;
    const taxAmount = subtotal * taxRate;
    const grandTotal = subtotal - discountAmount + taxAmount;

    subtotalEl.textContent = `₹${subtotal.toFixed(2)}`;
    taxEl.textContent = `₹${taxAmount.toFixed(2)}`;
    grandTotalEl.textContent = `₹${grandTotal.toFixed(2)}`;

    itemsInput.value = JSON.stringify(cart.map(item => ({ product_id: item.product_id, quantity: item.quantity })));
    totalAmountInput.value = subtotal;
    grandTotalInput.value = grandTotal;
}

function updateTotals() { updateCart(); }

document.getElementById('searchProduct').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(item => {
        const name = item.dataset.productName.toLowerCase();
        item.style.display = name.includes(searchTerm) ? '' : 'none';
    });
});

document.getElementById('categoryFilter').addEventListener('change', function() {
    const categoryId = this.value;
    document.querySelectorAll('.product-card').forEach(item => {
        item.style.display = (!categoryId || item.dataset.categoryId === categoryId) ? '' : 'none';
    });
});

function showNotification(message, type = 'success') {
    const colors = { success: '#059669', warning: '#D97706', error: '#DC2626' };
    const container = document.querySelector('.oc-toast-container') || (() => {
        const c = document.createElement('div');
        c.className = 'oc-toast-container';
        document.body.appendChild(c);
        return c;
    })();

    const notification = document.createElement('div');
    notification.className = 'oc-toast';
    notification.style.background = colors[type];
    notification.textContent = message;
    container.appendChild(notification);

    setTimeout(() => {
        notification.style.transform = 'translateX(20px)';
        notification.style.opacity = '0';
        setTimeout(() => notification.remove(), 400);
    }, 2600);
}

document.getElementById('orderForm').addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        showNotification('Please add at least one item to the order.', 'error');
        return;
    }
    const tableId = document.getElementById('table_id').value;
    if (!tableId) {
        e.preventDefault();
        showNotification('Please select a table.', 'error');
        return;
    }
});

document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'Enter') {
        document.getElementById('orderForm').dispatchEvent(new Event('submit'));
    }
    if (e.key === 'Escape') {
        document.getElementById('searchProduct').value = '';
        document.getElementById('searchProduct').dispatchEvent(new Event('keyup'));
    }
});
</script>
@endpush
@endsection