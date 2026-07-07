@extends('layouts.app')

@section('title', 'Daily Report')

@section('content')
<div class="max-w-[1600px] mx-auto p-4 md:p-6 space-y-8 text-gray-800 antialiased">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200 pb-5">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-gray-900">Daily Statement</h1>
            <p class="text-sm text-gray-500 mt-1">Performance breakdown and operational logs for <span class="font-semibold text-gray-700">{{ $report['date'] }}</span></p>
        </div>
        <div class="inline-flex items-center gap-2 bg-slate-100 text-slate-700 px-3 py-1.5 rounded-lg text-xs font-semibold tracking-wide border border-slate-200 shadow-3xs">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <span>Archived Record</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Orders Placed</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $report['total_orders'] }}</p>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Successfully Fulfilled</p>
                <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $report['completed_orders'] }}</p>
            </div>
            <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between transition hover:shadow-md">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Net Gross Revenue</p>
                <p class="text-3xl font-extrabold text-indigo-600 mt-2">₹{{ number_format($report['revenue'], 2) }}</p>
            </div>
            <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-linear-to-r from-gray-50/50 to-white">
            <h3 class="font-bold text-gray-900 tracking-tight flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                Top Performing Items
            </h3>
            <p class="text-xs text-gray-400 mt-1">Items that contributed highest volume and revenue margins today</p>
        </div>

        @if($report['top_items']->isEmpty())
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <svg class="w-14 h-14 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-4M4 13h4m1.5-4.5h5M9 16.5h3"/></svg>
                <p class="text-sm font-medium text-gray-400">No active commercial sales transactions logged today.</p>
            </div>
        @else
            <div class="divide-y divide-gray-100">
                <div class="hidden sm:flex justify-between items-center bg-gray-50/70 px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-400">
                    <span>Product Details</span>
                    <div class="flex items-center gap-16">
                        <span class="w-24 text-right">Volume Sold</span>
                        <span class="w-32 text-right">Total Revenue Generated</span>
                    </div>
                </div>

                @foreach($report['top_items'] as $index => $item)
                <div class="flex flex-col sm:flex-row justify-between sm:items-center px-6 py-4 hover:bg-gray-50/50 transition gap-2 sm:gap-0">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-6 h-6 rounded-md text-xs font-bold {{ $index == 0 ? 'bg-amber-100 text-amber-800' : ($index == 1 ? 'bg-slate-100 text-slate-800' : 'bg-gray-50 text-gray-500') }}">
                            #{{ $index + 1 }}
                        </span>
                        <span class="font-semibold text-gray-800 text-sm md:text-base">{{ $item['name'] }}</span>
                    </div>
                    
                    <div class="flex justify-between sm:justify-end items-center gap-4 sm:gap-16 border-t sm:border-t-0 pt-2 sm:pt-0 border-gray-50">
                        <span class="text-xs sm:text-sm text-gray-500 font-medium sm:w-24 sm:text-right">
                            <span class="sm:hidden font-bold text-gray-400 uppercase mr-1">Qty:</span>
                            {{ $item['quantity'] }} units
                        </span>
                        <span class="text-sm font-bold text-indigo-600 sm:w-32 sm:text-right bg-indigo-50/40 sm:bg-transparent px-2.5 py-1 sm:p-0 rounded-md">
                            <span class="sm:hidden text-xs text-gray-400 font-semibold mr-1">Rev:</span>
                            ₹{{ number_format($item['revenue'], 2) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection