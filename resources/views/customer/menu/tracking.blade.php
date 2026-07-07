<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->order_number }} — Tracking</title>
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
        --purple:    #7C3AED;
        --purple-bg: #F5F3FF;
        --font:      'Inter', system-ui, -apple-system, sans-serif;
        --mono:      'SF Mono', 'Fira Code', ui-monospace, monospace;
    }
    html, body { min-height: 100%; font-family: var(--font); color: var(--ink); background: var(--canvas); -webkit-font-smoothing: antialiased; font-size: 14px; }

    /* TOPBAR */
    .ot-topbar {
        background: var(--surface);
        border-bottom: 1px solid var(--line);
        padding: 0 20px;
        height: 52px;
        display: flex; align-items: center; justify-content: space-between;
        position: sticky; top: 0; z-index: 40;
    }
    .ot-logo { display:flex; align-items:center; gap:8px; text-decoration:none; }
    .ot-logo-icon { width:28px; height:28px; background:var(--blue); border-radius:7px; display:flex; align-items:center; justify-content:center; }
    .ot-logo-icon svg { width:14px; height:14px; color:#fff; }
    .ot-logo-text { font-size:13px; font-weight:600; color:var(--ink); letter-spacing:-0.01em; }
    .ot-logo-text span { color:var(--blue); }
    .ot-order-no { font-size:12px; font-weight:600; color:var(--ink-3); font-family:var(--mono); background:var(--canvas); border:1px solid var(--line); padding:4px 10px; border-radius:6px; }

    /* PAGE */
    .ot-page { max-width: 560px; margin: 0 auto; padding: 24px 16px; }

    /* STATUS HERO */
    .ot-hero { background:var(--surface); border:1px solid var(--line); border-radius:12px; padding:24px; text-align:center; margin-bottom:16px; }
    .ot-hero-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.08em; color:var(--ink-4); margin-bottom:8px; }
    .ot-hero-status { display:inline-flex; align-items:center; gap:8px; padding:6px 18px; border-radius:8px; font-size:14px; font-weight:700; letter-spacing:0.01em; border:1px solid; margin-bottom:6px; }
    .ot-table-info { font-size:12px; color:var(--ink-4); font-family:var(--mono); }

    .hs-pending   { background:var(--amber-bg);  color:var(--amber);  border-color:#FDE68A; }
    .hs-confirmed { background:var(--blue-bg);   color:var(--blue);   border-color:var(--blue-dim); }
    .hs-preparing { background:var(--purple-bg); color:var(--purple); border-color:#DDD6FE; }
    .hs-ready     { background:var(--green-bg);  color:var(--green);  border-color:#A7F3D0; }
    .hs-served    { background:var(--green-bg);  color:var(--green);  border-color:#A7F3D0; }
    .hs-completed { background:var(--line-2);    color:var(--ink-3);  border-color:var(--line); }
    .hs-cancelled { background:var(--red-bg);    color:var(--red);    border-color:#FECACA; }

    /* TIMELINE */
    .ot-timeline { background:var(--surface); border:1px solid var(--line); border-radius:12px; padding:20px; margin-bottom:16px; }
    .ot-timeline-title { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.07em; color:var(--ink-4); margin-bottom:18px; }

    .tl-wrap { position:relative; }
    .tl-line { position:absolute; left:15px; top:18px; bottom:18px; width:1px; background:var(--line); }

    .tl-item { position:relative; padding-left:44px; padding-bottom:20px; display:flex; flex-direction:column; }
    .tl-item:last-child { padding-bottom:0; }

    .tl-dot {
        position:absolute; left:8px; top:3px;
        width:16px; height:16px; border-radius:50%;
        border:2px solid var(--line);
        background:var(--surface);
        z-index:1;
        transition: all .2s;
    }
    .tl-dot.is-done    { border-color:var(--green); background:var(--green); }
    .tl-dot.is-active  { border-color:var(--blue); background:var(--blue); }
    .tl-dot.is-active::after { content:''; position:absolute; inset:-4px; border-radius:50%; border:2px solid var(--blue-dim); animation: tlPulse 1.6s ease-in-out infinite; }
    @keyframes tlPulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0;transform:scale(1.5)} }

    .tl-content { background:var(--canvas); border:1px solid var(--line); border-radius:8px; padding:11px 13px; }
    .tl-content.is-active { border-color:var(--blue-dim); background:var(--blue-bg); }
    .tl-content.is-done   { border-color:#A7F3D0; background:var(--green-bg); }

    .tl-row { display:flex; justify-content:space-between; align-items:center; }
    .tl-label { font-size:12.5px; font-weight:600; }
    .tl-label.is-pending-col { color:var(--ink-4); }
    .tl-label.is-active-col  { color:var(--blue); }
    .tl-label.is-done-col    { color:var(--green); }

    .tl-badge { font-size:10px; font-weight:600; padding:2px 8px; border-radius:99px; border:1px solid; }
    .badge-active { background:var(--blue-bg); color:var(--blue); border-color:var(--blue-dim); }
    .badge-done   { background:var(--green-bg); color:var(--green); border-color:#A7F3D0; }

    .tl-time { font-size:11px; color:var(--ink-4); margin-top:3px; font-family:var(--mono); }
    .tl-time.is-active-col { color:var(--blue); }
    .tl-time.is-done-col   { color:var(--green); }

    /* ORDER SUMMARY */
    .ot-summary { background:var(--surface); border:1px solid var(--line); border-radius:12px; overflow:hidden; margin-bottom:16px; }
    .ot-summary-head { padding:13px 18px; border-bottom:1px solid var(--line); font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.07em; color:var(--ink-4); }
    .ot-summary-list { padding:8px 18px; }
    .ot-item-row { display:flex; justify-content:space-between; align-items:center; padding:9px 0; border-bottom:1px solid var(--line-2); font-size:12.5px; }
    .ot-item-row:last-child { border-bottom:none; }
    .ot-item-name { color:var(--ink-2); }
    .ot-item-qty { font-weight:600; color:var(--ink-3); font-family:var(--mono); margin-right:6px; }
    .ot-item-total { font-weight:600; color:var(--ink); font-family:var(--mono); }
    .ot-total-row { display:flex; justify-content:space-between; align-items:center; padding:14px 18px; border-top:1px solid var(--line); font-weight:700; font-size:14px; }
    .ot-total-val { color:var(--blue); font-family:var(--mono); font-size:16px; }

    /* ACTIONS */
    .ot-actions { display:flex; gap:8px; }
    .ot-btn-fill { flex:1; display:flex; align-items:center; justify-content:center; gap:6px; padding:10px; background:var(--blue); color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; transition:background .1s; text-align:center; }
    .ot-btn-fill:hover { background:#1D4ED8; }
    .ot-btn-fill svg { width:14px; height:14px; }
    .ot-btn-outline { flex:1; display:flex; align-items:center; justify-content:center; gap:6px; padding:10px; background:var(--surface); border:1px solid var(--line); color:var(--ink-2); border-radius:8px; font-size:13px; font-weight:500; text-decoration:none; transition:background .1s; text-align:center; }
    .ot-btn-outline:hover { background:var(--canvas); }
    .ot-btn-outline svg { width:14px; height:14px; }
    </style>
</head>
<body>

<header class="ot-topbar">
    <a href="{{ route('customer.menu', $order->table_id) }}" class="ot-logo">
        <div class="ot-logo-icon">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
        </div>
        <span class="ot-logo-text">Restaurant<span>MS</span></span>
    </a>
    <span class="ot-order-no">#{{ $order->order_number }}</span>
</header>

<div class="ot-page">

    {{-- Status hero --}}
    <div class="ot-hero">
        <div class="ot-hero-label">Order status</div>
        <div class="ot-hero-status
            @if($order->status == 'pending')   hs-pending
            @elseif($order->status == 'confirmed') hs-confirmed
            @elseif($order->status == 'preparing') hs-preparing
            @elseif($order->status == 'ready')     hs-ready
            @elseif($order->status == 'served')    hs-served
            @elseif($order->status == 'completed') hs-completed
            @else hs-cancelled @endif">
            {{ ucfirst($order->status) }}
        </div>
        <div class="ot-table-info">Table {{ $order->table->table_number }}</div>
    </div>

    {{-- Timeline --}}
    @php
        $statuses = [
            'pending'   => ['label' => 'Order placed',  'time' => $order->ordered_at],
            'confirmed' => ['label' => 'Confirmed',     'time' => $order->accepted_at],
            'preparing' => ['label' => 'Preparing',     'time' => $order->preparing_at],
            'ready'     => ['label' => 'Ready',         'time' => $order->ready_at],
            'served'    => ['label' => 'Served',        'time' => $order->completed_at],
            'completed' => ['label' => 'Completed',     'time' => $order->completed_at],
        ];
        $statusKeys = array_keys($statuses);
        $currentIdx = array_search($order->status, $statusKeys);
        if ($currentIdx === false) $currentIdx = 0;
    @endphp

    <div class="ot-timeline">
        <div class="ot-timeline-title">Progress</div>
        <div class="tl-wrap">
            <div class="tl-line"></div>
            @foreach($statuses as $key => $s)
            @php
                $idx = array_search($key, $statusKeys);
                $isDone   = $idx < $currentIdx;
                $isActive = $idx === $currentIdx;
                $isPending = $idx > $currentIdx;
            @endphp
            <div class="tl-item">
                <div class="tl-dot {{ $isDone ? 'is-done' : ($isActive ? 'is-active' : '') }}"></div>
                <div class="tl-content {{ $isDone ? 'is-done' : ($isActive ? 'is-active' : '') }}">
                    <div class="tl-row">
                        <span class="tl-label {{ $isDone ? 'is-done-col' : ($isActive ? 'is-active-col' : 'is-pending-col') }}">
                            {{ $s['label'] }}
                        </span>
                        @if($isActive)
                            <span class="tl-badge badge-active">In progress</span>
                        @elseif($isDone)
                            <span class="tl-badge badge-done">Done</span>
                        @endif
                    </div>
                    <div class="tl-time {{ $isDone ? 'is-done-col' : ($isActive ? 'is-active-col' : '') }}">
                        @if($s['time'])
                            {{ $s['time']->format('d M Y · H:i') }}
                        @else
                            Waiting...
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Order items --}}
    <div class="ot-summary">
        <div class="ot-summary-head">Order items</div>
        <div class="ot-summary-list">
            @foreach($order->orderItems as $item)
            <div class="ot-item-row">
                <span class="ot-item-name"><span class="ot-item-qty">{{ $item->quantity }}×</span>{{ $item->product->name }}</span>
                <span class="ot-item-total">₹{{ number_format($item->total_price, 2) }}</span>
            </div>
            @endforeach
        </div>
        <div class="ot-total-row">
            <span>Total</span>
            <span class="ot-total-val">₹{{ number_format($order->grand_total, 2) }}</span>
        </div>
    </div>

    {{-- Actions --}}
    <div class="ot-actions">
        <a href="{{ route('customer.menu', $order->table_id) }}" class="ot-btn-fill">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Order more
        </a>
        <a href="{{ route('dashboard') }}" class="ot-btn-outline">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
    </div>
</div>

<script>
@if(!in_array($order->status, ['completed', 'cancelled']))
setTimeout(() => location.reload(), 30000);
@endif

@if(session('status_update'))
(function(){
    const t = document.createElement('div');
    t.style.cssText = 'position:fixed;top:16px;right:16px;background:#ECFDF5;border:1px solid #A7F3D0;color:#065F46;padding:10px 16px;border-radius:8px;font-size:12.5px;font-weight:500;z-index:999;box-shadow:0 4px 14px rgba(0,0,0,.08);';
    t.textContent = '{{ session("status_update") }}';
    document.body.appendChild(t);
    setTimeout(() => { t.style.opacity='0'; t.style.transition='opacity .3s'; setTimeout(()=>t.remove(),300); }, 4000);
})();
@endif
</script>
</body>
</html>