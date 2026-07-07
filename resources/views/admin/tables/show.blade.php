@extends('layouts.app')

@section('title', 'Table Details')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Table Details</h1>
                    <a href="{{ route('tables.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Tables
                    </a>
                </div>
                <p><strong>Table Number:</strong> {{ $table->table_number }}</p>
                <p><strong>Capacity:</strong> {{ $table->capacity }}</p>
                <p><strong>Status:</strong> {{ ucfirst($table->status) }}</p>
                <p><strong>Location:</strong> {{ $table->location ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection