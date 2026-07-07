<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QR Code — Table {{ $table->table_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --ink:        #0F172A;
            --ink-2:      #334155;
            --ink-3:      #64748B;
            --ink-4:      #94A3B8;
            --line:       #E2E8F0;
            --line-2:     #F1F5F9;
            --surface:    #FFFFFF;
            --canvas:     #F8FAFC;
            --blue:       #2563EB;
            --blue-bg:    #EFF6FF;
            --blue-dim:   #DBEAFE;
            --green:      #059669;
            --green-bg:   #ECFDF5;
            --mono: 'SF Mono', 'Fira Code', ui-monospace, monospace;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--canvas);
            color: var(--ink);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .qr-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .qr-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 14px;
            max-width: 400px;
            width: 100%;
            overflow: hidden;
        }

        /* Header strip */
        .qr-header {
            padding: 22px 28px 18px;
            border-bottom: 1px solid var(--line);
            text-align: center;
        }
        .qr-logo {
            width: 38px; height: 38px;
            background: var(--blue-bg);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px;
        }
        .qr-logo svg { width: 19px; height: 19px; color: var(--blue); }
        .qr-h1 { font-size: 17px; font-weight: 700; color: var(--ink); letter-spacing: -0.01em; }
        .qr-h1-sub { font-size: 12.5px; color: var(--ink-3); margin-top: 3px; font-family: var(--mono); }

        /* QR block */
        .qr-block {
            padding: 26px 28px 10px;
            display: flex;
            justify-content: center;
        }
        .qr-frame {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 16px;
            position: relative;
        }
        .qr-frame::before, .qr-frame::after {
            content: '';
            position: absolute;
            width: 16px; height: 16px;
            border: 2px solid var(--blue);
        }
        .qr-frame::before { top: -1px; left: -1px; border-right: none; border-bottom: none; border-radius: 8px 0 0 0; }
        .qr-frame::after  { bottom: -1px; right: -1px; border-left: none; border-top: none; border-radius: 0 0 8px 0; }

        /* Table info */
        .qr-info {
            margin: 14px 28px 18px;
            background: var(--canvas);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 14px 16px;
        }
        .qr-info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 14px;
        }
        .qr-info-item.full { grid-column: 1 / -1; border-top: 1px solid var(--line); padding-top: 10px; margin-top: 2px; }
        .qr-info-label { font-size: 10.5px; color: var(--ink-4); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; }
        .qr-info-value { font-size: 13px; font-weight: 600; color: var(--ink); margin-top: 2px; font-family: var(--mono); }

        /* Actions */
        .qr-actions { padding: 0 28px 22px; display: flex; flex-direction: column; gap: 8px; }

        .qr-btn-primary {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%;
            background: var(--blue);
            color: #fff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background .12s;
        }
        .qr-btn-primary:hover { background: #1D4ED8; }
        .qr-btn-primary svg { width: 16px; height: 16px; }

        .qr-btn-row { display: flex; gap: 8px; }
        .qr-btn-secondary {
            flex: 1;
            display: flex; align-items: center; justify-content: center; gap: 6px;
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--ink-2);
            font-weight: 500;
            font-size: 12.5px;
            padding: 9px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background .12s, border-color .12s;
        }
        .qr-btn-secondary:hover { background: var(--canvas); border-color: var(--ink-4); }
        .qr-btn-secondary svg { width: 14px; height: 14px; }
        .qr-btn-secondary.success { color: var(--green); }
        .qr-btn-secondary.success:hover { background: var(--green-bg); border-color: #A7F3D0; }

        /* Footer */
        .qr-footer {
            padding: 14px 28px 22px;
            text-align: center;
            border-top: 1px solid var(--line-2);
            margin-top: 4px;
        }
        .qr-footer p { font-size: 11px; color: var(--ink-4); }
        .qr-footer p + p { margin-top: 3px; }
        .qr-footer .brand { font-weight: 600; color: var(--ink-3); }

        @media print {
            body { background: #fff; }
            .qr-page { padding: 0; min-height: auto; }
            .no-print { display: none !important; }
            .qr-card { border: 1px solid #ddd; box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <div class="qr-page">
        <div class="qr-card">

            {{-- Header --}}
            <div class="qr-header">
                <div class="qr-logo">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="qr-h1">Scan to order</div>
                <div class="qr-h1-sub">Table {{ $table->table_number }}</div>
            </div>

            {{-- QR code --}}
            <div class="qr-block">
                <div class="qr-frame">
                    {!! $qrCode !!}
                </div>
            </div>

            {{-- Table info --}}
            <div class="qr-info">
                <div class="qr-info-grid">
                    <div class="qr-info-item">
                        <div class="qr-info-label">Table number</div>
                        <div class="qr-info-value">{{ $table->table_number }}</div>
                    </div>
                    <div class="qr-info-item">
                        <div class="qr-info-label">Capacity</div>
                        <div class="qr-info-value">{{ $table->capacity }} seats</div>
                    </div>
                    <div class="qr-info-item full">
                        <div class="qr-info-label">Location</div>
                        <div class="qr-info-value">{{ $table->location ?? 'Main Hall' }}</div>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="qr-actions no-print">
                <a href="{{ route('customer.menu', $table->id) }}" class="qr-btn-primary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Open menu &amp; order
                </a>

                <div class="qr-btn-row">
                    <button onclick="window.print()" class="qr-btn-secondary">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
                    <button onclick="downloadQR()" class="qr-btn-secondary success">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download
                    </button>
                </div>
            </div>

            {{-- Footer --}}
            <div class="qr-footer no-print">
                <p>Scan this code with your phone camera to view the menu and place an order</p>
                <p class="brand">RestaurantMS</p>
            </div>
        </div>
    </div>

    <script>
        function downloadQR() {
            const qrImage = document.querySelector('.qr-frame img');
            if (qrImage) {
                const link = document.createElement('a');
                link.download = 'qr-table-{{ $table->table_number }}.png';
                link.href = qrImage.src;
                link.click();
            } else {
                alert('Please use the print option to save the QR code.');
            }
        }

        if (window.location.search.includes('print')) {
            setTimeout(() => window.print(), 1000);
        }
    </script>
</body>
</html>