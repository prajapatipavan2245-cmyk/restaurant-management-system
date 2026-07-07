@extends('layouts.app')

@section('title', 'User Details')
@section('header', 'User Details')

@section('content')
<div class="bg-white overflow-hidden shadow-sm rounded-lg">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">User Details</h2>
            <div>
                <a href="{{ route('users.edit', $user) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded mr-2">
                    Edit User
                </a>
                <a href="{{ route('users.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back to Users
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Personal Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm text-gray-500">Full Name</label>
                        <p class="text-gray-900 font-medium">{{ $user->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Email Address</label>
                        <p class="text-gray-900 font-medium">{{ $user->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Phone Number</label>
                        <p class="text-gray-900 font-medium">{{ $user->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Address</label>
                        <p class="text-gray-900 font-medium">{{ $user->address ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Account Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm text-gray-500">Role</label>
                        <p>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if($user->role == 'admin') bg-red-100 text-red-800
                                @elseif($user->role == 'manager') bg-blue-100 text-blue-800
                                @elseif($user->role == 'staff') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($user->role) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Account Created</label>
                        <p class="text-gray-900 font-medium">{{ $user->created_at->format('d-m-Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Last Updated</label>
                        <p class="text-gray-900 font-medium">{{ $user->updated_at->format('d-m-Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-500">Email Verified</label>
                        <p class="text-gray-900 font-medium">
                            @if($user->email_verified_at)
                                <span class="text-green-600">✓ Verified</span>
                            @else
                                <span class="text-red-600">✗ Not Verified</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-4">Activity Summary</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">Total Orders</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $user->orders->count() }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">Total Spent</p>
                    <p class="text-2xl font-bold text-green-600">₹{{ number_format($user->orders->sum('grand_total'), 2) }}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">Last Order</p>
                    <p class="text-lg font-bold text-purple-600">
                        @if($user->orders->isNotEmpty())
                            {{ $user->orders->last()->created_at->format('d-m-Y') }}
                        @else
                            No orders
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection