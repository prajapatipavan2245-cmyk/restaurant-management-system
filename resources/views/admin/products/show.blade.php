@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Product Details</h1>
                    <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Products
                    </a>
                </div>
                <p><strong>Name:</strong> {{ $product->name }}</p>
                <p><strong>Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                <p><strong>Price:</strong> ₹{{ number_format($product->price, 2) }}</p>
                <p><strong>Description:</strong> {{ $product->description ?? 'N/A' }}</p>
                <p><strong>Stock:</strong> {{ $product->stock_quantity }}</p>
                <p><strong>Status:</strong> {{ $product->is_available ? 'Available' : 'Unavailable' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection