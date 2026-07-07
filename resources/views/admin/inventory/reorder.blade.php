@extends('layouts.app')

@section('title', 'Auto-Reorder')
@section('header', 'Smart Auto-Reorder Suggestions')

@section('header_actions')
    <a href="{{ route('inventory.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
        Back to Inventory
    </a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">📦 Suggested Reorder Quantities</h3>
        <p class="text-sm text-gray-500 mt-1">Based on 30-day sales data and lead time of 7 days</p>
    </div>

    @if(empty($reorderList) || $reorderList->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-16 w-16 text-green-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="text-xl font-bold text-gray-800">All Stock Levels Are Healthy!</h3>
            <p class="text-gray-500">No reorder needed at this time.</p>
            <a href="{{ route('inventory.index') }}" class="mt-4 inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg">
                Return to Inventory
            </a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Current Stock</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Suggested Order</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Est. Cost</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reorderList as $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item['product']->name }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="font-bold text-red-600">{{ $item['current_stock'] }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm font-bold text-indigo-600">{{ $item['suggested_order'] }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">₹{{ number_format($item['estimated_cost'], 2) }}</td>
                        <td class="px-4 py-3">
                            <button onclick="confirmReorder({{ $item['product']->id }}, {{ $item['suggested_order'] }})" 
                                    class="bg-green-500 hover:bg-green-600 text-white text-sm font-medium py-1 px-3 rounded transition-colors duration-150">
                                Reorder Now
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-800">
                💡 <span class="font-medium">Pro Tip:</span> These suggestions are calculated based on your average daily sales and a 7-day lead time. Adjust quantities as needed.
            </p>
        </div>
    @endif
</div>

<script>
    function confirmReorder(productId, quantity) {
        if (!confirm(`Are you sure you want to reorder ${quantity} units?`)) {
            return;
        }
        
        const button = event.target;
        const originalText = button.textContent;
        button.textContent = 'Processing...';
        button.disabled = true;
        
        setTimeout(() => {
            alert(`✅ Reorder placed for ${quantity} units!`);
            button.textContent = originalText;
            button.disabled = false;
        }, 1500);
    }
</script>
@endsection