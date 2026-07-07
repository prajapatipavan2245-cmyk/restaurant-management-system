@extends('layouts.app')

@section('title', 'Inventory Logs')
@section('header', 'Inventory Activity Logs')

@section('header_actions')
    <a href="{{ route('inventory.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
        Back to Inventory
    </a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Previous</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">New</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="border-b border-gray-100 hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $log->created_at->format('d-m-Y H:i') }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $log->product->name ?? 'Deleted' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 text-xs rounded-full {{ $log->type == 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $log->type == 'in' ? 'IN' : 'OUT' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm font-bold {{ $log->type == 'in' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $log->quantity }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $log->previous_quantity }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $log->new_quantity }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $log->reason ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $log->user->name ?? 'System' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p>No inventory logs found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($logs, 'links'))
        <div class="mt-4">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection