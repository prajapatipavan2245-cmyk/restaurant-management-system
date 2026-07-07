@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
/* ─── DASHBOARD GRID ─── */
.dash-stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 12px; }
.dash-mini-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 20px; }
.dash-main-grid { display: grid; grid-template-columns: 1fr 300px; gap: 16px; }
@media(max-width:1100px){ .dash-main-grid{grid-template-columns:1fr;} }
@media(max-width:768px){ .dash-stat-row,.dash-mini-row{grid-template-columns:repeat(2,1fr);} }
@media(max-width:480px){ .dash-stat-row,.dash-mini-row{grid-template-columns:1fr;} }

/* Page header */
.dash-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:18px; flex-wrap:wrap; gap:10px; }
.dash-title { font-size:18px; font-weight:600; color:var(--ink); letter-spacing:-0.01em; }
.dash-sub { font-size:12px; color:var(--ink-4); margin-top:2px; font-family:var(--mono); }
.dash-actions { display:flex; gap:8px; }
.btn-outline { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:1px solid var(--line); background:var(--surface); font-size:12px; font-weight:500; color:var(--ink-2); cursor:pointer; text-decoration:none; transition:background .1s,border-color .1s; }
.btn-outline:hover { background:var(--canvas); border-color:var(--ink-4); }
.btn-fill { display:inline-flex; align-items:center; gap:6px; padding:7px 13px; border-radius:6px; border:none; background:var(--blue); font-size:12px; font-weight:500; color:#fff; cursor:pointer; text-decoration:none; transition:background .1s; }
.btn-fill:hover { background:#1D4ED8; }
.btn-outline svg, .btn-fill svg { width:13px; height:13px; }

/* Stat card */
.dash-stat { background:var(--surface); border:1px solid var(--line); border-radius:10px; padding:14px 16px; }
.dash-stat-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
.dash-stat-label { font-size:11px; font-weight:500; color:var(--ink-3); text-transform:uppercase; letter-spacing:0.04em; }
.dash-stat-icon { width:26px; height:26px; border-radius:6px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.dash-stat-icon svg { width:14px; height:14px; }
.dash-stat-value { font-size:24px; font-weight:600; color:var(--ink); font-family:var(--mono); letter-spacing:-0.02em; line-height:1; }
.dash-stat-meta { font-size:11px; margin-top:8px; display:flex; align-items:center; gap:4px; font-weight:500; }
.dash-stat-meta svg { width:11px; height:11px; }
.meta-up   { color: var(--green); }
.meta-down { color: var(--red); }
.meta-warn { color: var(--amber); }
.meta-flat { color: var(--ink-4); }

.icon-blue   { background: var(--blue-bg); }   .icon-blue svg   { color: var(--blue); }
.icon-green  { background: var(--green-bg); }  .icon-green svg  { color: var(--green); }
.icon-amber  { background: var(--amber-bg); }  .icon-amber svg  { color: var(--amber); }
.icon-purple { background: var(--purple-bg); } .icon-purple svg { color: var(--purple); }

/* Mini card */
.dash-mini { background:var(--surface); border:1px solid var(--line); border-radius:8px; padding:12px 14px; display:flex; align-items:center; justify-content:space-between; }
.mini-meta-label { font-size:11px; color:var(--ink-3); }
.mini-meta-value { font-size:18px; font-weight:600; color:var(--ink); margin-top:2px; font-family:var(--mono); }
.mini-icon { width:30px; height:30px; border-radius:7px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.mini-icon svg { width:15px; height:15px; }

/* Panel */
.dash-panel { background:var(--surface); border:1px solid var(--line); border-radius:10px; overflow:hidden; }
.dash-panel-head { display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid var(--line); }
.dash-panel-title { font-size:12px; font-weight:600; color:var(--ink); text-transform:uppercase; letter-spacing:0.04em; }
.dash-link { font-size:11px; color:var(--blue); text-decoration:none; display:flex; align-items:center; gap:3px; font-weight:500; }
.dash-link svg { width:11px; height:11px; }
.dash-link:hover { text-decoration:underline; }

/* Table */
.dash-table { width:100%; border-collapse:collapse; }
.dash-table thead th { font-size:10px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:var(--ink-4); text-align:left; padding:9px 16px; background:var(--canvas); border-bottom:1px solid var(--line); }
.dash-table tbody td { font-size:12.5px; color:var(--ink-3); padding:11px 16px; border-bottom:1px solid var(--line-2); vertical-align:middle; }
.dash-table tbody tr:last-child td { border-bottom:none; }
.dash-table tbody tr:hover td { background:var(--canvas); }
.order-id { font-family:var(--mono); font-size:12px; font-weight:600; color:var(--blue); text-decoration:none; }
.order-id:hover { text-decoration:underline; }
.order-amt { font-weight:600; color:var(--ink); font-family:var(--mono); }

/* Status badge */
.status-badge { display:inline-flex; align-items:center; gap:5px; padding:2px 9px; border-radius:4px; font-size:10.5px; font-weight:600; text-transform:uppercase; letter-spacing:0.02em; border:1px solid; }
.status-badge::before { content:''; width:5px; height:5px; border-radius:50%; background:currentColor; flex-shrink:0; }
.s-pending   { background:var(--amber-bg);  color:var(--amber);  border-color:#FDE68A; }
.s-confirmed { background:var(--blue-bg);   color:var(--blue);   border-color:var(--blue-dim); }
.s-preparing { background:var(--purple-bg); color:var(--purple); border-color:#DDD6FE; }
.s-ready     { background:var(--green-bg);  color:var(--green);  border-color:#A7F3D0; }
.s-served    { background:#ECFEFF;          color:#0E7490;       border-color:#A5F3FC; }
.s-completed { background:var(--line-2);    color:var(--ink-3);  border-color:var(--line); }
.s-cancelled { background:var(--red-bg);    color:var(--red);    border-color:#FECACA; }

/* Quick actions */
.qa-grid { display:grid; grid-template-columns:1fr 1fr; gap:8px; padding:14px; }
.qa-btn { display:flex; flex-direction:column; align-items:center; gap:6px; padding:14px 8px; border-radius:8px; border:1px solid var(--line); background:var(--canvas); text-align:center; text-decoration:none; color:var(--ink-2); transition:background .1s,border-color .1s; cursor:pointer; }
.qa-btn:hover { background:var(--blue-bg); border-color:var(--blue-dim); color:var(--blue); }
.qa-btn svg { width:18px; height:18px; color:var(--ink-3); }
.qa-btn:hover svg { color:var(--blue); }
.qa-btn span { font-size:11px; font-weight:500; line-height:1.2; }

/* Activity list */
.activity-list { padding:0 16px 6px; }
.activity-row { display:flex; justify-content:space-between; align-items:center; padding:9px 0; border-bottom:1px solid var(--line-2); }
.activity-row:last-child { border-bottom:none; }
.al { font-size:12px; color:var(--ink-3); }
.av { font-size:12.5px; font-weight:600; color:var(--ink); font-family:var(--mono); }
.av-pos { color:var(--green); }

/* Stock alert */
.stock-panel { background:var(--surface); border:1px solid #FECACA; border-radius:10px; overflow:hidden; }
.stock-head { display:flex; align-items:center; gap:6px; padding:11px 14px; background:var(--red-bg); border-bottom:1px solid #FECACA; }
.stock-head svg { width:13px; height:13px; color:var(--red); }
.stock-head span { font-size:11px; font-weight:600; color:var(--red); text-transform:uppercase; letter-spacing:0.04em; }
.stock-list { padding:0 14px 8px; }
.stock-row { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--line-2); }
.stock-row:last-child { border-bottom:none; }
.sn { font-size:12px; color:var(--ink-2); }
.sq { font-size:11px; font-weight:600; color:var(--red); font-family:var(--mono); }

/* Empty state */
.empty-state { text-align:center; padding:36px 20px; }
.empty-state svg { width:36px; height:36px; color:var(--line); margin:0 auto 10px; }
.empty-state p { font-size:12.5px; color:var(--ink-4); }
.empty-state a { display:inline-block; margin-top:8px; font-size:12px; color:var(--blue); text-decoration:none; font-weight:500; }
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="dash-header">
    <div>
        <div class="dash-title">Dashboard</div>
        <div class="dash-sub">{{ now()->format('D, d M Y · H:i') }}</div>
    </div>
    <div class="dash-actions">
        <a href="{{ route('orders.index') }}" class="btn-outline">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export
        </a>
        <a href="{{ route('orders.create') }}" class="btn-fill">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New order
        </a>
    </div>
</div>

{{-- Primary stats --}}
<div class="dash-stat-row">
    <div class="dash-stat">
        <div class="dash-stat-top">
            <span class="dash-stat-label">Total Orders</span>
            <div class="dash-stat-icon icon-blue">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
        <div class="dash-stat-value">{{ number_format($stats['total_orders'] ?? 0) }}</div>
        @if(isset($stats['orders_growth']))
        <div class="dash-stat-meta {{ $stats['orders_growth'] >= 0 ? 'meta-up' : 'meta-down' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stats['orders_growth'] >= 0 ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6' }}"/></svg>
            {{ abs($stats['orders_growth']) }}% MoM
        </div>
        @endif
    </div>

    <div class="dash-stat">
        <div class="dash-stat-top">
            <span class="dash-stat-label">Pending Orders</span>
            <div class="dash-stat-icon icon-amber">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="dash-stat-value">{{ $stats['pending_orders'] ?? 0 }}</div>
        @if(($stats['pending_orders'] ?? 0) > 0)
        <div class="dash-stat-meta meta-warn">
            <span style="width:6px;height:6px;border-radius:50%;background:var(--amber);display:inline-block;animation:livePulse 1.5s infinite;"></span>
            Needs attention
        </div>
        @else
        <div class="dash-stat-meta meta-flat">All clear</div>
        @endif
    </div>

    <div class="dash-stat">
        <div class="dash-stat-top">
            <span class="dash-stat-label">Available Tables</span>
            <div class="dash-stat-icon icon-green">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            </div>
        </div>
        <div class="dash-stat-value">{{ $stats['available_tables'] ?? 0 }}</div>
        <div class="dash-stat-meta meta-flat">of {{ $stats['total_tables'] ?? 0 }} total</div>
    </div>

    <div class="dash-stat">
        <div class="dash-stat-top">
            <span class="dash-stat-label">Today's Revenue</span>
            <div class="dash-stat-icon icon-purple">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1"/></svg>
            </div>
        </div>
        <div class="dash-stat-value">₹{{ number_format($stats['revenue_today'] ?? 0, 0) }}</div>
        @if(isset($stats['revenue_growth']))
        <div class="dash-stat-meta {{ $stats['revenue_growth'] >= 0 ? 'meta-up' : 'meta-down' }}">
            <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stats['revenue_growth'] >= 0 ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0V9m0 8l-8-8-4 4-6-6' }}"/></svg>
            {{ abs($stats['revenue_growth']) }}% DoD
        </div>
        @endif
    </div>
</div>

{{-- Secondary stats --}}
<div class="dash-mini-row">
    <div class="dash-mini">
        <div><div class="mini-meta-label">Today's Orders</div><div class="mini-meta-value">{{ $stats['today_orders'] ?? 0 }}</div></div>
        <div class="mini-icon icon-blue"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg></div>
    </div>
    <div class="dash-mini">
        <div><div class="mini-meta-label">Total Customers</div><div class="mini-meta-value">{{ number_format($stats['total_customers'] ?? 0) }}</div></div>
        <div class="mini-icon icon-green"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
    </div>
    <div class="dash-mini">
        <div><div class="mini-meta-label">Reservations Today</div><div class="mini-meta-value">{{ $stats['today_reservations'] ?? 0 }}</div></div>
        <div class="mini-icon icon-purple"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
    </div>
    <div class="dash-mini">
        <div><div class="mini-meta-label">Menu Items</div><div class="mini-meta-value">{{ $stats['total_products'] ?? 0 }}</div></div>
        <div class="mini-icon icon-amber"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg></div>
    </div>
</div>

{{-- Main grid --}}
<div class="dash-main-grid">
    {{-- Orders table --}}
    <div class="dash-panel">
        <div class="dash-panel-head">
            <span class="dash-panel-title">Recent Orders</span>
            <a href="{{ route('orders.index') }}" class="dash-link">
                View all
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div style="overflow-x:auto;">
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Table</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Amount</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_orders as $order)
                    <tr>
                        <td><a href="{{ route('orders.show', $order) }}" class="order-id">{{ $order->order_number }}</a></td>
                        <td>{{ $order->table->table_number ?? '—' }}</td>
                        <td>{{ $order->orderItems->count() }}</td>
                        <td>
                            <span class="status-badge
                                @if($order->status == 'pending')   s-pending
                                @elseif($order->status == 'confirmed') s-confirmed
                                @elseif($order->status == 'preparing') s-preparing
                                @elseif($order->status == 'ready')     s-ready
                                @elseif($order->status == 'served')    s-served
                                @elseif($order->status == 'completed') s-completed
                                @else s-cancelled @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="order-amt">₹{{ number_format($order->grand_total, 2) }}</td>
                        <td>{{ $order->ordered_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p>No orders yet</p>
                                <a href="{{ route('orders.create') }}">Create your first order →</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sidebar --}}
    <div style="display:flex;flex-direction:column;gap:12px;">
        <div class="dash-panel">
            <div class="dash-panel-head"><span class="dash-panel-title">Quick Actions</span></div>
            <div class="qa-grid">
                <a href="{{ route('orders.create') }}" class="qa-btn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    <span>New order</span>
                </a>
                <a href="{{ route('reservations.create') }}" class="qa-btn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Reserve</span>
                </a>
                <a href="{{ route('products.create') }}" class="qa-btn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
                    <span>Add menu item</span>
                </a>
                <a href="{{ route('tables.index') }}" class="qa-btn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Manage tables</span>
                </a>
            </div>
        </div>

        <div class="dash-panel">
            <div class="dash-panel-head"><span class="dash-panel-title">Today's Activity</span></div>
            <div class="activity-list">
                <div class="activity-row"><span class="al">Orders</span><span class="av">{{ $stats['today_orders'] ?? 0 }}</span></div>
                <div class="activity-row"><span class="al">Revenue</span><span class="av av-pos">₹{{ number_format($stats['revenue_today'] ?? 0, 2) }}</span></div>
                <div class="activity-row"><span class="al">Reservations</span><span class="av">{{ $stats['today_reservations'] ?? 0 }}</span></div>
                <div class="activity-row"><span class="al">Available Tables</span><span class="av">{{ $stats['available_tables'] ?? 0 }} / {{ $stats['total_tables'] ?? 0 }}</span></div>
                <div class="activity-row" style="border-bottom:none;"><span class="al">Peak Time</span><span class="av">{{ $stats['peak_time'] ?? '8:00 PM' }}</span></div>
            </div>
        </div>

        @if(isset($lowStockItems) && $lowStockItems->count() > 0)
        <div class="stock-panel">
            <div class="stock-head">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>Low Stock Alert</span>
            </div>
            <div class="stock-list">
                @foreach($lowStockItems as $item)
                <div class="stock-row">
                    <span class="sn">{{ $item->name }}</span>
                    <span class="sq">{{ $item->stock_quantity }} left</span>
                </div>
                @endforeach
                <div style="padding:8px 0 2px;">
                    <a href="{{ route('products.index') }}" class="dash-link" style="font-size:11px;">Manage inventory →</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
let dashRefreshTimer = setInterval(() => { if (!document.hidden) location.reload(); }, 60000);
document.addEventListener('visibilitychange', () => {
    clearInterval(dashRefreshTimer);
    if (!document.hidden) dashRefreshTimer = setInterval(() => location.reload(), 60000);
});
</script>
@endpush
@endsection