@extends('layouts.app')
@section('title', 'Smart Inventory')

@push('styles')
<style>
.inv-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:10px; }
.inv-title { font-size:18px; font-weight:600; color:var(--ink); letter-spacing:-0.01em; }
.inv-sub { font-size:12px; color:var(--ink-4); margin-top:2px; }
.inv-actions { display:flex; gap:8px; }

.btn-outline { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:1px solid var(--line); background:var(--surface); font-size:12px; font-weight:500; color:var(--ink-2); cursor:pointer; text-decoration:none; transition:background .1s,border-color .1s; }
.btn-outline:hover { background:var(--canvas); border-color:var(--ink-4); }
.btn-fill { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:none; background:var(--blue); font-size:12px; font-weight:500; color:#fff; cursor:pointer; text-decoration:none; transition:background .1s; }
.btn-fill:hover { background:#1D4ED8; }
.btn-amber { background:var(--amber); } .btn-amber:hover { background:#B45309; }
.btn-outline svg, .btn-fill svg { width:13px; height:13px; }

/* Stats */
.inv-stat-row { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; margin-bottom:16px; }
@media(max-width:768px){ .inv-stat-row{grid-template-columns:repeat(2,1fr);} }
.inv-stat { background:var(--surface); border:1px solid var(--line); border-radius:10px; padding:14px 16px; position:relative; overflow:hidden; }
.inv-stat::before { content:''; position:absolute; top:0; left:0; bottom:0; width:3px; border-radius:0 2px 2px 0; }
.is-blue::before   { background:var(--blue); }
.is-green::before  { background:var(--green); }
.is-amber::before  { background:var(--amber); }
.is-red::before    { background:var(--red); }
.inv-stat-label { font-size:11px; color:var(--ink-3); text-transform:uppercase; letter-spacing:0.04em; font-weight:500; }
.inv-stat-value { font-size:24px; font-weight:700; font-family:var(--mono); margin-top:4px; line-height:1; }
.sv-blue  { color:var(--blue); }
.sv-green { color:var(--green); }
.sv-amber { color:var(--amber); }
.sv-red   { color:var(--red); }

/* Panels */
.inv-panel { background:var(--surface); border:1px solid var(--line); border-radius:10px; overflow:hidden; margin-bottom:16px; }
.inv-panel-head { display:flex; align-items:center; justify-content:space-between; padding:13px 18px; border-bottom:1px solid var(--line); }
.inv-panel-title { font-size:12px; font-weight:600; color:var(--ink); text-transform:uppercase; letter-spacing:0.04em; }
.inv-panel-sub { font-size:11px; color:var(--ink-4); }

/* Predictions table */
.inv-table { width:100%; border-collapse:collapse; }
.inv-table thead th { font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:var(--ink-4); text-align:left; padding:10px 18px; background:var(--canvas); border-bottom:1px solid var(--line); }
.inv-table tbody td { font-size:12.5px; color:var(--ink-3); padding:11px 18px; border-bottom:1px solid var(--line-2); vertical-align:middle; }
.inv-table tbody tr:last-child td { border-bottom:none; }
.inv-table tbody tr:hover td { background:var(--canvas); }

.days-ok    { color:var(--green); font-weight:600; font-family:var(--mono); }
.days-warn  { color:var(--amber); font-weight:600; font-family:var(--mono); }
.days-alert { color:var(--red);   font-weight:700; font-family:var(--mono); }

.stock-ok    { color:var(--green); font-weight:700; font-family:var(--mono); }
.stock-warn  { color:var(--amber); font-weight:700; font-family:var(--mono); }
.stock-alert { color:var(--red);   font-weight:700; font-family:var(--mono); }

.status-pill { display:inline-flex; align-items:center; gap:4px; padding:2px 9px; border-radius:4px; font-size:10.5px; font-weight:600; text-transform:uppercase; letter-spacing:0.02em; border:1px solid; }
.status-pill::before { content:''; width:4px; height:4px; border-radius:50%; background:currentColor; }
.sp-ok       { background:var(--green-bg); color:var(--green); border-color:#A7F3D0; }
.sp-warning  { background:var(--amber-bg); color:var(--amber); border-color:#FDE68A; }
.sp-critical { background:var(--red-bg);   color:var(--red);   border-color:#FECACA; }

.reorder-link { font-size:12px; color:var(--blue); font-weight:500; text-decoration:none; }
.reorder-link:hover { text-decoration:underline; }
.ok-text { font-size:12px; color:var(--ink-4); }

/* Low stock grid */
.low-stock-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(240px,1fr)); gap:12px; padding:16px 18px; }
.ls-card { border:1px solid var(--line); border-radius:8px; padding:13px 14px; }
.ls-card.critical { border-color:#FECACA; background:var(--red-bg); }
.ls-card.low      { border-color:#FDE68A; background:var(--amber-bg); }
.ls-card-head { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px; }
.ls-name { font-size:13px; font-weight:600; color:var(--ink); }
.ls-meta { font-size:11.5px; color:var(--ink-3); margin-top:2px; }
.ls-badge { font-size:9.5px; font-weight:700; padding:2px 7px; border-radius:4px; text-transform:uppercase; letter-spacing:0.04em; white-space:nowrap; }
.lsb-critical { background:var(--red);   color:#fff; }
.lsb-low      { background:var(--amber); color:#fff; }
.ls-actions { display:flex; gap:10px; padding-top:10px; border-top:1px solid rgba(0,0,0,0.06); }
.ls-actions a { font-size:11.5px; font-weight:500; text-decoration:none; }
.ls-actions a:first-child { color:var(--blue); }
.ls-actions a:last-child  { color:var(--green); }
.ls-actions a:hover { text-decoration:underline; }

/* Empty states */
.empty-state { text-align:center; padding:40px 24px; }
.empty-state svg { width:36px; height:36px; color:var(--line); margin:0 auto 10px; }
.empty-state p { font-size:13px; color:var(--ink-3); }
.empty-state p+p { font-size:12px; color:var(--ink-4); margin-top:3px; }
.empty-ok { color:var(--green); }
.empty-ok svg { color:var(--green); opacity:.5; }
</style>
@endpush

@section('content')

<div class="inv-header">
    <div>
        <div class="inv-title">Smart Inventory</div>
        <div class="inv-sub">Based on 30-day sales data</div>
    </div>
    <div class="inv-actions">
        <a href="{{ route('inventory.logs') }}" class="btn-outline">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            View logs
        </a>
        <a href="{{ route('inventory.reorder') }}" class="btn-fill btn-amber">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Auto-reorder
        </a>
    </div>
</div>

{{-- Stats --}}
<div class="inv-stat-row">
    <div class="inv-stat is-blue">
        <div class="inv-stat-label">Total products</div>
        <div class="inv-stat-value sv-blue">{{ \App\Models\Product::count() }}</div>
    </div>
    <div class="inv-stat is-green">
        <div class="inv-stat-label">Healthy stock</div>
        <div class="inv-stat-value sv-green">{{ \App\Models\Product::where('stock_quantity','>',20)->count() }}</div>
    </div>
    <div class="inv-stat is-amber">
        <div class="inv-stat-label">Low stock</div>
        <div class="inv-stat-value sv-amber">{{ $lowStock->count() }}</div>
    </div>
    <div class="inv-stat is-red">
        <div class="inv-stat-label">Critical stock</div>
        <div class="inv-stat-value sv-red">{{ $criticalStock->count() }}</div>
    </div>
</div>

{{-- Predictions table --}}
<div class="inv-panel">
    <div class="inv-panel-head">
        <span class="inv-panel-title">Stock predictions</span>
        <span class="inv-panel-sub">30-day sales average</span>
    </div>
    @if($predictions->isEmpty())
    <div class="empty-state">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        <p>No prediction data available yet</p>
        <p>Start selling products to get smart predictions</p>
    </div>
    @else
    <div style="overflow-x:auto;">
        <table class="inv-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Current stock</th>
                    <th>Daily sales</th>
                    <th>Days remaining</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($predictions as $p)
                <tr>
                    <td style="font-weight:500;color:var(--ink);">{{ $p['product'] }}</td>
                    <td>
                        <span class="{{ $p['current_stock'] <= 5 ? 'stock-alert' : ($p['current_stock'] <= 10 ? 'stock-warn' : 'stock-ok') }}">
                            {{ $p['current_stock'] }}
                        </span>
                    </td>
                    <td style="font-family:var(--mono);">{{ $p['daily_sales'] }}</td>
                    <td>
                        <span class="{{ $p['days_remaining'] < 7 ? 'days-alert' : ($p['days_remaining'] < 14 ? 'days-warn' : 'days-ok') }}">
                            {{ $p['days_remaining'] }}d
                        </span>
                    </td>
                    <td>
                        <span class="status-pill {{ $p['status'] == 'critical' ? 'sp-critical' : ($p['status'] == 'warning' ? 'sp-warning' : 'sp-ok') }}">
                            {{ ucfirst($p['status']) }}
                        </span>
                    </td>
                    <td>
                        @if($p['reorder_needed'])
                            <a href="{{ route('inventory.reorder') }}" class="reorder-link">Reorder →</a>
                        @else
                            <span class="ok-text">OK</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

{{-- Low stock grid --}}
<div class="inv-panel">
    <div class="inv-panel-head">
        <span class="inv-panel-title">Low stock alert</span>
        <span class="inv-panel-sub">Products with stock below 10</span>
    </div>
    @if($lowStock->isEmpty())
    <div class="empty-state empty-ok">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p>All products have healthy stock levels</p>
    </div>
    @else
    <div class="low-stock-grid">
        @foreach($lowStock as $product)
        <div class="ls-card {{ $product->stock_quantity <= 5 ? 'critical' : 'low' }}">
            <div class="ls-card-head">
                <div>
                    <div class="ls-name">{{ $product->name }}</div>
                    <div class="ls-meta">Stock: <strong style="font-family:var(--mono);">{{ $product->stock_quantity }}</strong></div>
                    <div class="ls-meta">{{ $product->category->name ?? 'Uncategorised' }}</div>
                </div>
                <span class="ls-badge {{ $product->stock_quantity <= 5 ? 'lsb-critical' : 'lsb-low' }}">
                    {{ $product->stock_quantity <= 5 ? 'Critical' : 'Low' }}
                </span>
            </div>
            <div class="ls-actions">
                <a href="{{ route('products.edit', $product) }}">Edit stock</a>
                <a href="{{ route('inventory.reorder') }}">Reorder →</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@endsection