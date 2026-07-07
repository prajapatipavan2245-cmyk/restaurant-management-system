<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QR Code - Table {{ $table->table_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .qr-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .qr-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }
        @media print {
            .no-print { display: none !important; }
            .qr-card { box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <div class="qr-container flex items-center justify-center p-4">
        <div class="qr-card rounded-2xl shadow-2xl p-8 max-w-md w-full">
            <!-- Header -->
            <div class="text-center mb-6">
                <div class="flex justify-center mb-4">
                    <svg class="w-12 h-12 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Scan to Order</h1>
                <p class="text-gray-600 text-sm mt-1">Table {{ $table->table_number }}</p>
            </div>

            <!-- QR Code -->
            <div class="flex justify-center mb-6">
                <div class="bg-white p-4 rounded-xl shadow-lg">
                    {!! $qrCode !!}
                </div>
            </div>

            <!-- Table Info -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div>
                        <p class="text-gray-500">Table Number</p>
                        <p class="font-semibold text-gray-800">{{ $table->table_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Capacity</p>
                        <p class="font-semibold text-gray-800">{{ $table->capacity }} people</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-500">Location</p>
                        <p class="font-semibold text-gray-800">{{ $table->location ?? 'Main Hall' }}</p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-3 no-print">
                <a href="{{ route('customer.menu', $table->id) }}" 
                   class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-lg text-center transition duration-200">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Open Menu & Order
                </a>
                
                <div class="flex space-x-3">
                    <button onclick="window.print()" 
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg text-center transition duration-200">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print
                    </button>
                    <button onclick="downloadQR()" 
                            class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg text-center transition duration-200">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download
                    </button>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-6 text-center text-xs text-gray-500 no-print">
                <p>Scan this QR code with your phone to order food</p>
                <p class="mt-1">Powered by Restaurant Management System</p>
            </div>
        </div>
    </div>

    <script>
        function downloadQR() {
            // Get the QR code image element
            const qrImage = document.querySelector('.bg-white img');
            if (qrImage) {
                const link = document.createElement('a');
                link.download = `qr-table-{{ $table->table_number }}.png`;
                link.href = qrImage.src;
                link.click();
            } else {
                alert('Please use the print option to save the QR code.');
            }
        }

        // Auto-print option if URL has ?print parameter
        if (window.location.search.includes('print')) {
            setTimeout(() => window.print(), 1000);
        }
    </script>
</body>
</html>