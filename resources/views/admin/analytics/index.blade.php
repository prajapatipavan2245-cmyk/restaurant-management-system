@extends('layouts.app')

@section('title', 'Analytics')

@section('content')
<div class="max-w-[1600px] mx-auto p-4 md:p-6 space-y-8 text-gray-800 antialiased">
    
    <!-- Top Header & Real-time Indicator -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200 pb-5">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-gray-900">Analytics Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Monitor real-time sales, order distributions, and store metrics.</p>
        </div>
        <div class="flex items-center space-x-2 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full text-xs font-semibold tracking-wide border border-emerald-200 shadow-sm">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span>Live Data Syncing</span>
        </div>
    </div>

    <!-- Stats Section Grid -->
    <div class="space-y-4">
        <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400">Core Metrics Overview</h2>
        
        <!-- Row 1: Sales & Orders -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Today's Orders -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm transition hover:shadow-md flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Today's Orders</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['today_orders'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>

            <!-- Today's Revenue -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm transition hover:shadow-md flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Today's Revenue</p>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">₹{{ number_format($stats['today_revenue'] ?? 0, 2) }}</p>
                </div>
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <!-- Month Orders -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm transition hover:shadow-md flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Month Orders</p>
                    <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ $stats['month_orders'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-purple-50 text-purple-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
            </div>

            <!-- Active Orders -->
            <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm transition hover:shadow-md flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Active Orders</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['active_orders'] ?? 0 }}</p>
                </div>
                <div class="p-3 bg-amber-50 text-amber-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Row 2: Operational Data -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Available Tables -->
            <div class="bg-white px-5 py-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Available Tables</span>
                <span class="px-2.5 py-1 rounded-md text-sm font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">{{ $stats['available_tables'] ?? 0 }}</span>
            </div>
            <!-- Total Products -->
            <div class="bg-white px-5 py-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Total Products</span>
                <span class="px-2.5 py-1 rounded-md text-sm font-bold bg-pink-50 text-pink-700 border border-pink-100">{{ $stats['total_products'] ?? 0 }}</span>
            </div>
            <!-- Total Customers -->
            <div class="bg-white px-5 py-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Total Customers</span>
                <span class="px-2.5 py-1 rounded-md text-sm font-bold bg-teal-50 text-teal-700 border border-teal-100">{{ $stats['total_customers'] ?? 0 }}</span>
            </div>
            <!-- Low Stock Items -->
            <div class="bg-white px-5 py-4 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
                <span class="text-sm font-medium text-gray-500">Low Stock Items</span>
                <span class="px-2.5 py-1 rounded-md text-sm font-bold bg-rose-50 text-rose-700 border border-rose-100">{{ $stats['low_stock_items'] ?? 0 }}</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Revenue Chart Container -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="font-bold text-gray-900 tracking-tight">Revenue Trends</h3>
                    <p class="text-xs text-gray-400">Aggregated dynamic timeline for past 30 business days</p>
                </div>
            </div>
            <div class="relative h-[280px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Table Utilization Chart Container -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="mb-6">
                <h3 class="font-bold text-gray-900 tracking-tight">Table Utilization</h3>
                <p class="text-xs text-gray-400">Current dine-in occupancy distribution</p>
            </div>
            <div class="relative h-[280px]">
                <canvas id="tableUtilizationChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Status Distribution Table/Grid -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="mb-6">
            <h3 class="font-bold text-gray-900 tracking-tight">Order Status Pipeline</h3>
            <p class="text-xs text-gray-400">Current status tracking lifecycle metrics</p>
        </div>
        
        @if(empty($orderAnalytics['status_distribution']) || count($orderAnalytics['status_distribution']) == 0)
            <div class="flex flex-col items-center justify-center py-8 text-center">
                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-sm font-medium text-gray-400">No real-time order logs available currently.</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($orderAnalytics['status_distribution'] as $status => $count)
                @php
                    $badgeStyle = match(strtolower($status)) {
                        'completed', 'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'pending', 'processing' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-100',
                        default => 'bg-slate-50 text-slate-700 border-slate-100'
                    };
                @endphp
                <div class="p-4 rounded-xl border shadow-2xs flex flex-col justify-between {{ $badgeStyle }}">
                    <span class="text-xs font-bold uppercase tracking-wider opacity-75">{{ $status }}</span>
                    <span class="text-2xl font-extrabold mt-3">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Quick Actions (Subtle & Clean Navigation Buttons) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-4">
        <a href="{{ route('analytics.report.daily') }}" class="flex items-center justify-center gap-2 bg-white px-4 py-3.5 rounded-xl border border-gray-200 shadow-2xs text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Daily Reports
        </a>
        <a href="{{ route('analytics.report.weekly') }}" class="flex items-center justify-center gap-2 bg-white px-4 py-3.5 rounded-xl border border-gray-200 shadow-2xs text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Weekly Statements
        </a>
        <a href="{{ route('analytics.predictions') }}" class="flex items-center justify-center gap-2 bg-white px-4 py-3.5 rounded-xl border border-gray-200 shadow-2xs text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            AI Predictions
        </a>
        <a href="{{ route('inventory.index') }}" class="flex items-center justify-center gap-2 bg-white px-4 py-3.5 rounded-xl border border-gray-200 shadow-2xs text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Inventory Management
        </a>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Shared configuration adjustments for high-fidelity professional fonts
        Chart.defaults.font.family = 'Inter, ui-sans-serif, system-ui, sans-serif';
        Chart.defaults.font.color = '#64748B';

        // 📈 Revenue Chart
        const revenueCtx = document.getElementById('revenueChart');
        if (revenueCtx) {
            const revenueData = @json($revenueTrends ?? []);
            
            new Chart(revenueCtx, {
                type: 'line',
                data: {
                    labels: revenueData.length > 0 ? revenueData.map(item => {
                        return item.date ? new Date(item.date).toLocaleDateString('en-IN', {
                            day: '2-digit',
                            month: 'short'
                        }) : 'N/A';
                    }) : ['No Data'],
                    datasets: [{
                        label: 'Revenue',
                        data: revenueData.length > 0 ? revenueData.map(item => item.revenue || 0) : [0],
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.04)',
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#4f46e5',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            padding: 12,
                            backgroundColor: '#1e293b',
                            titleFont: { size: 13, weight: 'bold' },
                            bodyFont: { size: 13 },
                            callbacks: {
                                label: function(context) {
                                    return ' Revenue: ₹' + context.parsed.y.toLocaleString('en-IN', { minimumFractionDigits: 2 });
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            grid: { borderDash: [5, 5], color: '#e2e8f0' },
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) { return '₹' + value.toLocaleString('en-IN'); }
                            }
                        },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        // 📊 Table Utilization Chart
        const tableCtx = document.getElementById('tableUtilizationChart');
        if (tableCtx) {
            const tableData = @json($tableUtilization ?? []);
            
            new Chart(tableCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Available', 'Occupied', 'Reserved', 'Maintenance'],
                    datasets: [{
                        data: [
                            tableData.available || 0,
                            tableData.occupied || 0,
                            tableData.reserved || 0,
                            tableData.maintenance || 0
                        ],
                        backgroundColor: ['#10b981', '#f43f5e', '#3b82f6', '#94a3b8'],
                        borderWidth: 3,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                font: { size: 12, weight: '500' }
                            }
                        }
                    },
                    cutout: '75%'
                }
            });
        }
    });

    function updateRealtimeData() {
        fetch('{{ route("analytics.realtime") }}')
            .then(response => response.json())
            .then(data => { console.log('Live backend sync complete.'); })
            .catch(error => console.error('Realtime pooling failed:', error));
    }
    setInterval(updateRealtimeData, 30000);
</script>
@endpush
@endsection