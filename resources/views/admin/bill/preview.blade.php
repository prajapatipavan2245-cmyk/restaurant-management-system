@extends('layouts.app')

@section('title', 'Bill Preview')
@section('header', 'Bill Preview - #{{ $order->order_number }}')

@section('header_actions')
    <div class="flex items-center space-x-3">
        <a href="{{ route('orders.show', $order) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
            Back to Order
        </a>
        <a href="{{ route('bill.print', $order) }}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
            🖨️ Print Bill
        </a>
        <a href="{{ route('bill.pdf', $order) }}" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition-colors duration-150">
            📥 Download PDF
        </a>
    </div>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow-sm p-6">
    <div class="flex justify-center">
        <iframe src="{{ route('bill.print', $order) }}" 
                style="width: 100%; max-width: 400px; height: 800px; border: 1px solid #e5e7eb; border-radius: 8px;">
        </iframe>
    </div>
</div>
@endsection