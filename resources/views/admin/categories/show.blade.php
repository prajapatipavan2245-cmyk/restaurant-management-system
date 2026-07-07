@extends('layouts.app')

@section('title', 'Category Details')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Category Details</h1>
                    <a href="{{ route('categories.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Categories
                    </a>
                </div>
                <p><strong>Name:</strong> {{ $category->name }}</p>
                <p><strong>Slug:</strong> {{ $category->slug }}</p>
                <p><strong>Description:</strong> {{ $category->description ?? 'N/A' }}</p>
                <p><strong>Status:</strong> {{ $category->is_active ? 'Active' : 'Inactive' }}</p>
                <p><strong>Products:</strong> {{ $category->products->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection