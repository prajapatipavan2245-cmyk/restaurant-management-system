@extends('layouts.app')

@section('title', 'Reservation Details')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-bold">Reservation Details</h1>
                    <a href="{{ route('reservations.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to Reservations
                    </a>
                </div>
                
                <p><strong>Customer:</strong> {{ $reservation->customer_name }}</p>
                <p><strong>Phone:</strong> {{ $reservation->customer_phone }}</p>
                <p><strong>Email:</strong> {{ $reservation->customer_email ?? 'N/A' }}</p>
                <p><strong>Table:</strong> {{ $reservation->table->table_number ?? 'N/A' }}</p>
                <p><strong>Guests:</strong> {{ $reservation->number_of_guests }}</p>
                <p><strong>Time:</strong> {{ $reservation->reservation_time->format('d-m-Y H:i') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($reservation->status) }}</p>
                <p><strong>Special Requests:</strong> {{ $reservation->special_requests ?? 'None' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection