<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bill - {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            padding: 20px;
            background: #fff;
            color: #333;
        }
        .bill-container {
            max-width: 350px;
            margin: 0 auto;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .header p {
            font-size: 10px;
            color: #666;
            margin: 3px 0;
        }
        .header .order-details {
            font-size: 10px;
            margin-top: 5px;
            border-top: 1px dashed #ccc;
            padding-top: 5px;
        }
        .divider {
            border-top: 1px dashed #ccc;
            margin: 8px 0;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        .items-table th {
            font-size: 10px;
            text-align: left;
            border-bottom: 1px solid #333;
            padding: 4px 0;
        }
        .items-table td {
            padding: 4px 0;
        }
        .items-table .item-name {
            font-size: 11px;
        }
        .items-table .item-qty {
            text-align: center;
            width: 30px;
        }
        .items-table .item-price {
            text-align: right;
            width: 60px;
        }
        .totals {
            margin-top: 10px;
            border-top: 1px solid #333;
            padding-top: 10px;
        }
        .totals .row {
            display: flex;
            justify-content: space-between;
            padding: 2px 0;
            font-size: 11px;
        }
        .totals .grand-total {
            font-size: 14px;
            font-weight: bold;
            border-top: 2px solid #333;
            padding-top: 5px;
            margin-top: 5px;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            color: #888;
            margin-top: 15px;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }
        .thank-you {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
            color: #4f46e5;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-badge.paid {
            background: #10b981;
            color: #fff;
        }
        .status-badge.pending {
            background: #f59e0b;
            color: #fff;
        }
        .status-badge.cancelled {
            background: #ef4444;
            color: #fff;
        }
        @media print {
            body { padding: 10px; }
            .bill-container { border: none; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="bill-container" id="billContent">
        <!-- Header -->
        <div class="header">
            <h1>Foodexa</h1>
            <p>{{ $restaurant['address'] }}</p>
            <p>📞 {{ $restaurant['phone'] }}</p>
            <p>✉️ {{ $restaurant['email'] }}</p>
            <p>GST: {{ $restaurant['gst'] }}</p>
            <div class="order-details">
                <div>Order #: {{ $order->order_number }}</div>
                <div>Table: {{ $order->table->table_number ?? 'N/A' }}</div>
                <div>Date: {{ $order->ordered_at->format('d-m-Y h:i A') }}</div>
                <div>Staff: {{ $order->user->name ?? 'N/A' }}</div>
                <div>Customer: {{ $order->customer->name ?? 'Walk-in' }}</div>
                <div>
                    Status: <span class="status-badge {{ $order->payment_status }}">
                        {{ strtoupper($order->payment_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Items -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="item-qty">Qty</th>
                    <th class="item-price">Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td class="item-name">{{ $item->product->name ?? 'Unknown' }}
                        @if($item->special_instructions)
                            <br><small style="color: #888; font-size: 9px;">{{ $item->special_instructions }}</small>
                        @endif
                    </td>
                    <td class="item-qty">{{ $item->quantity }}</td>
                    <td class="item-price">₹{{ number_format($item->total_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <div class="row">
                <span>Subtotal</span>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
            @if($order->discount_amount > 0)
            <div class="row">
                <span>Discount</span>
                <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
            </div>
            @endif
            <div class="row">
                <span>Tax (5%)</span>
                <span>₹{{ number_format($order->tax_amount, 2) }}</span>
            </div>
            <div class="row grand-total">
                <span>GRAND TOTAL</span>
                <span>₹{{ number_format($order->grand_total, 2) }}</span>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="divider"></div>
        <div style="font-size: 10px; padding: 5px 0;">
            <div><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</div>
            @if($order->payment_status == 'paid')
                <div>✅ Payment received</div>
            @elseif($order->payment_status == 'pending')
                <div>⏳ Payment pending</div>
            @endif
        </div>

        <!-- Footer -->
        <div class="thank-you">Thank you for dining with us!</div>
        <div class="footer">
            <p>📍 Follow us on social media</p>
            <p>📱 Scan QR to order online</p>
            <p style="margin-top: 3px;">Generated: {{ now()->format('d-m-Y h:i A') }}</p>
        </div>
    </div>

    <!-- Print Button -->
    <div style="text-align: center; margin-top: 20px;" class="no-print">
        <button onclick="window.print()" style="padding: 10px 30px; background: #4f46e5; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; margin: 5px;">
            🖨️ Print Bill
        </button>
        <button onclick="downloadPDF()" style="padding: 10px 30px; background: #10b981; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; margin: 5px;">
            📥 Download PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; background: #6b7280; color: white; border: none; border-radius: 8px; font-size: 14px; cursor: pointer; margin: 5px;">
            ❌ Close
        </button>
    </div>

    <script>
        function downloadPDF() {
            window.location.href = '{{ route("bill.pdf", $order) }}';
        }

        // Auto print if URL has ?print parameter
        if (window.location.search.includes('print')) {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
    </script>
</body>
</html>