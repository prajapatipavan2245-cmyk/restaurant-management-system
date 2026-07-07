@extends('layouts.app')

@section('title', 'Orders')
@section('header', 'Order Management')

@section('header_actions')
    <div class="flex items-center space-x-3">
        <!-- Filter Button -->
        <button onclick="toggleFilters()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
            </svg>
            Filters
            <span id="filterCount" class="hidden ml-1 px-1.5 py-0.5 text-xs bg-indigo-500 text-white rounded-full">0</span>
        </button>
        
        <!-- Export Button -->
        <div class="relative" x-data="{ exportOpen: false }">
            <button @click="exportOpen = !exportOpen" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export
            </button>
            <div x-show="exportOpen" @click.away="exportOpen = false" 
                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                <a href="#" onclick="exportOrders('pdf')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    PDF Export
                </a>
                <a href="#" onclick="exportOrders('excel')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                    </svg>
                    Excel Export
                </a>
                <a href="#" onclick="exportOrders('csv')" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/>
                    </svg>
                    CSV Export
                </a>
            </div>
        </div>

        <!-- Refresh Button -->
        <button onclick="location.reload()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150" title="Refresh">
            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        </button>

        <!-- New Order Button -->
        <a href="{{ route('orders.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Order
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div id="filterContainer" class="bg-white overflow-hidden shadow-sm rounded-lg hidden">
        <div class="p-6">
            <form action="{{ route('orders.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4" id="filterForm">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Order Status</label>
                    <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 filter-select">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="preparing">Preparing</option>
                        <option value="ready">Ready</option>
                        <option value="served">Served</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                    <select name="payment_status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 filter-select">
                        <option value="">All</option>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="partially_paid">Partially Paid</option>
                        <option value="refunded">Refunded</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                    <input type="date" name="date_from" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 filter-input">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                    <input type="date" name="date_to" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 filter-input">
                </div>
                <div class="md:col-span-4 flex justify-end space-x-2">
                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
                        Apply Filters
                    </button>
                    <a href="{{ route('orders.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300 border-l-4 border-blue-500">
            <div class="p-4">
                <p class="text-xs text-gray-500">Total Orders</p>
                <p class="text-xl font-bold text-blue-600">{{ $orders->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">All time</p>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300 border-l-4 border-yellow-500">
            <div class="p-4">
                <p class="text-xs text-gray-500">Pending</p>
                <p class="text-xl font-bold text-yellow-600">{{ $orders->where('status', 'pending')->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">Awaiting confirmation</p>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300 border-l-4 border-purple-500">
            <div class="p-4">
                <p class="text-xs text-gray-500">Preparing</p>
                <p class="text-xl font-bold text-purple-600">{{ $orders->where('status', 'preparing')->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">In kitchen</p>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300 border-l-4 border-indigo-500">
            <div class="p-4">
                <p class="text-xs text-gray-500">Ready</p>
                <p class="text-xl font-bold text-indigo-600">{{ $orders->where('status', 'ready')->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">Ready to serve</p>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300 border-l-4 border-green-500">
            <div class="p-4">
                <p class="text-xs text-gray-500">Completed</p>
                <p class="text-xl font-bold text-green-600">{{ $orders->where('status', 'completed')->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">Delivered</p>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300 border-l-4 border-red-500">
            <div class="p-4">
                <p class="text-xs text-gray-500">Cancelled</p>
                <p class="text-xl font-bold text-red-600">{{ $orders->where('status', 'cancelled')->count() }}</p>
                <p class="text-xs text-gray-400 mt-1">Cancelled orders</p>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            @if(session('success'))
                <div class="mb-4 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <!-- Search and Quick Filter -->
            <div class="flex flex-wrap items-center justify-between mb-4 gap-2">
                <div class="flex items-center space-x-2">
                    <input type="text" id="tableSearch" placeholder="Search orders..." 
                           class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm w-48">
                    <button onclick="clearSearch()" class="text-gray-500 hover:text-gray-700 text-sm">Clear</button>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-500">Quick Filter:</span>
                    <button onclick="filterByStatus('all')" class="px-2 py-1 text-xs rounded-md bg-gray-200 hover:bg-gray-300 transition-colors duration-150">All</button>
                    <button onclick="filterByStatus('pending')" class="px-2 py-1 text-xs rounded-md bg-yellow-100 hover:bg-yellow-200 text-yellow-800 transition-colors duration-150">Pending</button>
                    <button onclick="filterByStatus('preparing')" class="px-2 py-1 text-xs rounded-md bg-purple-100 hover:bg-purple-200 text-purple-800 transition-colors duration-150">Preparing</button>
                    <button onclick="filterByStatus('ready')" class="px-2 py-1 text-xs rounded-md bg-indigo-100 hover:bg-indigo-200 text-indigo-800 transition-colors duration-150">Ready</button>
                    <button onclick="filterByStatus('completed')" class="px-2 py-1 text-xs rounded-md bg-green-100 hover:bg-green-200 text-green-800 transition-colors duration-150">Completed</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="ordersTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:text-gray-700" onclick="sortTable(0)">
                                Order #
                                <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>
                                </svg>
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Table</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Source</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="ordersTableBody">
                        @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors duration-150" data-status="{{ $order->status }}">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-900">
                                    {{ $order->order_number }}
                                </a>
                                @if($order->source == 'qr')
                                    <span class="ml-1 text-xs bg-green-100 text-green-800 px-1.5 py-0.5 rounded">QR</span>
                                @elseif($order->source == 'online')
                                    <span class="ml-1 text-xs bg-blue-100 text-blue-800 px-1.5 py-0.5 rounded">Online</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->table->table_number ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                {{ $order->orderItems->count() }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-gray-900">
                                ₹{{ number_format($order->grand_total, 2) }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800 animate-pulse
                                    @elseif($order->status == 'confirmed') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'preparing') bg-purple-100 text-purple-800
                                    @elseif($order->status == 'ready') bg-indigo-100 text-indigo-800
                                    @elseif($order->status == 'served') bg-green-100 text-green-800
                                    @elseif($order->status == 'completed') bg-gray-100 text-gray-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                                @if($order->estimated_time)
                                    <span class="ml-1 text-xs text-gray-500">({{ $order->estimated_time }} min)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($order->payment_status == 'paid') bg-green-100 text-green-800
                                    @elseif($order->payment_status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->payment_status == 'partially_paid') bg-orange-100 text-orange-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <span class="capitalize">{{ $order->source ?? 'POS' }}</span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <div>{{ $order->ordered_at->format('d-m-Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $order->ordered_at->format('H:i') }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('orders.show', $order) }}" class="text-blue-600 hover:text-blue-900 transition-colors duration-150" title="View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('bill.preview', $order) }}" class="text-green-600 hover:text-green-900 transition-colors duration-150" title="Generate Bill">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('orders.edit', $order) }}" class="text-indigo-600 hover:text-indigo-900 transition-colors duration-150" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    @if($order->status != 'completed' && $order->status != 'cancelled')
                                    <button onclick="updateStatus({{ $order->id }}, 'completed')" class="text-green-600 hover:text-green-900 transition-colors duration-150" title="Complete">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>
                                    @endif
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 transition-colors duration-150" title="Delete" onclick="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                                <div class="py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <p class="mt-2 text-gray-600">No orders found.</p>
                                    <p class="text-sm text-gray-500">Start by creating your first order.</p>
                                    <a href="{{ route('orders.create') }}" class="mt-4 inline-block bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-150">
                                        Create First Order
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="flex flex-wrap items-center justify-between mt-4 pt-4 border-t border-gray-200">
                <div class="text-sm text-gray-500">
                    Showing <span id="visibleCount">{{ $orders->count() }}</span> orders
                </div>
                <div class="flex items-center space-x-2">
                    <button onclick="refreshTable()" class="text-sm text-indigo-600 hover:text-indigo-900 transition-colors duration-150">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
@push('scripts')
<script>
    let currentFilter = 'all';

    // Toggle filters
    function toggleFilters() {
        const container = document.getElementById('filterContainer');
        container.classList.toggle('hidden');
    }

    // Filter by status
    function filterByStatus(status) {
        currentFilter = status;
        const rows = document.querySelectorAll('#ordersTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            if (status === 'all' || row.dataset.status === status) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        document.getElementById('visibleCount').textContent = visibleCount;
        
        // Update quick filter buttons
        document.querySelectorAll('[onclick^="filterByStatus"]').forEach(btn => {
            btn.classList.remove('ring-2', 'ring-offset-2', 'ring-indigo-500');
        });
        event.target.classList.add('ring-2', 'ring-offset-2', 'ring-indigo-500');
    }

    // Search orders
    document.getElementById('tableSearch').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#ordersTableBody tr');
        let visibleCount = 0;
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        document.getElementById('visibleCount').textContent = visibleCount;
    });

    function clearSearch() {
        document.getElementById('tableSearch').value = '';
        document.getElementById('tableSearch').dispatchEvent(new Event('keyup'));
    }

    // Sort table
    function sortTable(columnIndex) {
        const table = document.getElementById('ordersTable');
        const tbody = document.getElementById('ordersTableBody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        let ascending = true;
        
        // Check if already sorted
        const headers = table.querySelectorAll('th');
        if (headers[columnIndex].dataset.sort === 'asc') {
            ascending = false;
            headers[columnIndex].dataset.sort = 'desc';
        } else {
            headers[columnIndex].dataset.sort = 'asc';
        }
        
        rows.sort((a, b) => {
            const aVal = a.cells[columnIndex].textContent.trim();
            const bVal = b.cells[columnIndex].textContent.trim();
            
            if (!isNaN(aVal) && !isNaN(bVal)) {
                return ascending ? aVal - bVal : bVal - aVal;
            }
            return ascending ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
        });
        
        rows.forEach(row => tbody.appendChild(row));
    }

    // Update order status
    function updateStatus(orderId, status) {
        if (!confirm(`Are you sure you want to mark this order as ${status}?`)) {
            return;
        }

        const button = event.target.closest('button');
        const originalHTML = button.innerHTML;
        button.innerHTML = `
            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
        `;
        button.disabled = true;

        fetch(`/order/process/${orderId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ status: status })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Failed to update order status.');
                button.innerHTML = originalHTML;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            button.innerHTML = originalHTML;
            button.disabled = false;
        });
    }

    // Export orders
    function exportOrders(format) {
        alert(`Exporting orders as ${format.toUpperCase()}...`);
        // Implement export logic here
    }

    // Refresh table
    function refreshTable() {
        const button = event.target;
        const originalHTML = button.innerHTML;
        button.innerHTML = `
            <svg class="w-4 h-4 inline mr-1 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Refreshing...
        `;
        button.disabled = true;
        
        setTimeout(() => {
            location.reload();
        }, 1000);
    }

    // Auto-refresh every 60 seconds (only if there are pending orders)
    @if($orders->where('status', 'pending')->count() > 0)
        let autoRefresh = setTimeout(function() {
            location.reload();
        }, 60000);
        
        // Reset timer on user interaction
        document.addEventListener('click', function() {
            clearTimeout(autoRefresh);
            autoRefresh = setTimeout(function() {
                location.reload();
            }, 60000);
        });
    @endif

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+F - Focus search
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            document.getElementById('tableSearch').focus();
        }
        // Ctrl+R - Refresh
        if (e.ctrlKey && e.key === 'r') {
            e.preventDefault();
            refreshTable();
        }
    });

    // Show notification for pending orders
    @if($orders->where('status', 'pending')->count() > 0)
        console.log('📋 ' + {{ $orders->where('status', 'pending')->count() }} + ' pending orders need attention');
    @endif
</script>
@endpush
@endsection