@extends('layouts.kitchen')

@section('title', 'Kitchen Display')

@section('content')
<style>
    /* ─── STATUS SUMMARY ─── */
    .kd-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .kd-summary-card {
        display: flex;
        align-items: center;
        gap: 14px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.2s;
    }
    .kd-summary-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .kd-summary-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .kd-summary-icon svg {
        width: 22px;
        height: 22px;
    }
    .kd-summary-label {
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 600;
    }
    .kd-summary-value {
        font-size: 26px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.2;
        font-family: 'Courier New', monospace;
    }
    .ic-amber { background: #fef3c7; }
    .ic-amber svg { color: #d97706; }
    .ic-blue { background: #dbeafe; }
    .ic-blue svg { color: #2563eb; }
    .ic-green { background: #d1fae5; }
    .ic-green svg { color: #059669; }

    /* ─── ORDER GRID ─── */
    .kd-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 18px;
    }

    /* ─── ORDER CARD ─── */
    .kd-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        transition: box-shadow 0.2s, transform 0.2s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .kd-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }

    .kd-card-accent {
        height: 4px;
        width: 100%;
    }
    .accent-pending { background: #f59e0b; }
    .accent-preparing { background: #3b82f6; }
    .accent-ready { background: #10b981; }

    .kd-card-body { padding: 16px 18px; }
    .kd-card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 14px;
    }
    .kd-order-no {
        font-size: 16px;
        font-weight: 700;
        color: #1f2937;
        font-family: 'Courier New', monospace;
    }
    .kd-meta-row {
        display: flex;
        gap: 12px;
        margin-top: 4px;
        flex-wrap: wrap;
    }
    .kd-meta-item {
        font-size: 12px;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .kd-meta-item svg {
        width: 14px;
        height: 14px;
        color: #9ca3af;
    }

    .kd-status-pill {
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border: 1px solid;
        white-space: nowrap;
    }
    .pill-pending {
        background: #fef3c7;
        color: #d97706;
        border-color: #fcd34d;
    }
    .pill-preparing {
        background: #dbeafe;
        color: #2563eb;
        border-color: #93c5fd;
    }
    .pill-ready {
        background: #d1fae5;
        color: #059669;
        border-color: #6ee7b7;
    }

    /* Timer badge */
    .kd-timer {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        font-family: 'Courier New', monospace;
        color: #6b7280;
        margin-top: 6px;
    }
    .kd-timer svg {
        width: 14px;
        height: 14px;
    }
    .timer-warn { color: #d97706; }
    .timer-alert { color: #dc2626; }

    /* Items list */
    .kd-items {
        border-top: 1px solid #f3f4f6;
        padding-top: 10px;
        margin-top: 4px;
    }
    .kd-item-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
        font-size: 13px;
    }
    .kd-item-row + .kd-item-row {
        border-top: 1px solid #f9fafb;
    }
    .kd-item-qty {
        font-weight: 700;
        color: #3b82f6;
        font-family: 'Courier New', monospace;
        margin-right: 6px;
    }
    .kd-item-name {
        color: #374151;
    }
    .kd-item-note {
        font-size: 11px;
        color: #d97706;
        font-style: italic;
        background: #fef3c7;
        padding: 1px 8px;
        border-radius: 4px;
        white-space: nowrap;
    }

    /* Action button */
    .kd-action-row {
        margin-top: 14px;
    }
    .kd-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 8px;
        border: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s;
        color: white;
    }
    .kd-btn svg {
        width: 16px;
        height: 16px;
    }
    .btn-start {
        background: #3b82f6;
    }
    .btn-start:hover {
        background: #2563eb;
        transform: scale(1.01);
    }
    .btn-ready {
        background: #10b981;
    }
    .btn-ready:hover {
        background: #059669;
        transform: scale(1.01);
    }

    /* Empty state */
    .kd-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 60px 20px;
        background: white;
        border: 2px dashed #e5e7eb;
        border-radius: 12px;
    }
    .kd-empty svg {
        width: 48px;
        height: 48px;
        color: #d1d5db;
        margin: 0 auto 12px;
    }
    .kd-empty p {
        font-size: 14px;
        color: #6b7280;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .kd-grid {
            grid-template-columns: 1fr;
        }
        .kd-summary {
            grid-template-columns: 1fr 1fr;
        }
        .kd-summary-card {
            padding: 12px 16px;
        }
        .kd-summary-value {
            font-size: 20px;
        }
        .kd-card-head {
            flex-direction: column;
            gap: 8px;
        }
    }
</style>

{{-- Status summary --}}
<div class="kd-summary">
    <div class="kd-summary-card">
        <div class="kd-summary-icon ic-amber">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <div class="kd-summary-label">Pending</div>
            <div class="kd-summary-value">{{ $orders->where('status', 'confirmed')->count() }}</div>
        </div>
    </div>
    <div class="kd-summary-card">
        <div class="kd-summary-icon ic-blue">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <div>
            <div class="kd-summary-label">Preparing</div>
            <div class="kd-summary-value">{{ $orders->where('status', 'preparing')->count() }}</div>
        </div>
    </div>
    <div class="kd-summary-card">
        <div class="kd-summary-icon ic-green">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <div>
            <div class="kd-summary-label">Ready</div>
            <div class="kd-summary-value">{{ $orders->where('status', 'ready')->count() }}</div>
        </div>
    </div>
</div>

{{-- Order cards --}}
<div class="kd-grid">
    @forelse($orders as $order)
    <div class="kd-card" data-order-id="{{ $order->id }}">
        <div class="kd-card-accent
            @if($order->status == 'confirmed') accent-pending
            @elseif($order->status == 'preparing') accent-preparing
            @else accent-ready @endif">
        </div>
        <div class="kd-card-body">
            <div class="kd-card-head">
                <div>
                    <div class="kd-order-no">#{{ $order->order_number }}</div>
                    <div class="kd-meta-row">
                        <span class="kd-meta-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            Table {{ $order->table->table_number ?? 'N/A' }}
                        </span>
                        <span class="kd-meta-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            {{ $order->ordered_at->format('H:i') }}
                        </span>
                        <span class="kd-meta-item">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            {{ $order->orderItems->count() }} items
                        </span>
                    </div>
                    <div class="kd-timer
                        @if($order->ordered_at->diffInMinutes(now()) > 20) timer-alert
                        @elseif($order->ordered_at->diffInMinutes(now()) > 10) timer-warn
                        @endif">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        {{ $order->ordered_at->diffForHumans(null, true) }}
                    </div>
                </div>
                <span class="kd-status-pill
                    @if($order->status == 'confirmed') pill-pending
                    @elseif($order->status == 'preparing') pill-preparing
                    @else pill-ready @endif">
                    {{ strtoupper($order->status) }}
                </span>
            </div>

            <div class="kd-items">
                @foreach($order->orderItems as $item)
                <div class="kd-item-row">
                    <span>
                        <span class="kd-item-qty">{{ $item->quantity }}×</span>
                        <span class="kd-item-name">{{ $item->product->name ?? 'Unknown' }}</span>
                    </span>
                    @if($item->special_instructions)
                        <span class="kd-item-note">{{ Str::limit($item->special_instructions, 20) }}</span>
                    @endif
                </div>
                @endforeach
            </div>

            <div class="kd-action-row">
                @if($order->status == 'confirmed')
                <button onclick="updateStatus({{ $order->id }}, 'preparing')" class="kd-btn btn-start">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Start Preparing
                </button>
                @endif
                @if($order->status == 'preparing')
                <button onclick="updateStatus({{ $order->id }}, 'ready')" class="kd-btn btn-ready">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Mark Ready
                </button>
                @endif
                @if($order->status == 'ready')
                <button onclick="updateStatus({{ $order->id }}, 'served')" class="kd-btn btn-ready" style="background: #8b5cf6;">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    Mark Served
                </button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="kd-empty">
        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        <p>No active orders in the kitchen</p>
        <p style="font-size: 12px; color: #9ca3af; margin-top: 4px;">Orders will appear here when confirmed</p>
    </div>
    @endforelse
</div>

@push('scripts')
<script>
    function updateStatus(orderId, status) {
        const button = event?.target?.closest('button');
        const originalText = button?.innerHTML || 'Processing...';
        
        if (button) {
            button.innerHTML = `
                <svg class="animate-spin h-4 w-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Updating...
            `;
            button.disabled = true;
        }

        fetch('{{ route("kitchen.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order_id: orderId, status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update order status. Please try again.');
                if (button) {
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            if (button) {
                button.innerHTML = originalText;
                button.disabled = false;
            }
        });
    }

    // Auto refresh every 10 seconds
    let refreshInterval = setInterval(function() {
        // Only refresh if page is visible
        if (!document.hidden) {
            location.reload();
        }
    }, 10000);

    // Stop refreshing when page is hidden
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            clearInterval(refreshInterval);
        } else {
            refreshInterval = setInterval(function() {
                location.reload();
            }, 10000);
        }
    });

    // Sound notification for new orders (if needed)
    function playNotificationSound() {
        // You can add a sound notification here
        // const audio = new Audio('/sounds/notification.mp3');
        // audio.play();
    }

    // Check for new orders
    let lastOrderCount = {{ $orders->count() }};
    setInterval(function() {
        fetch('{{ route("kitchen.count") }}')
            .then(response => response.json())
            .then(data => {
                if (data.count > lastOrderCount) {
                    playNotificationSound();
                }
                lastOrderCount = data.count;
            })
            .catch(() => {});
    }, 5000);

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+R - Refresh
        if (e.ctrlKey && e.key === 'r') {
            e.preventDefault();
            location.reload();
        }
    });
</script>
@endpush
@endsection