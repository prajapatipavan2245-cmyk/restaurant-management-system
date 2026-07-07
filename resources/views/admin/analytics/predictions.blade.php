@extends('layouts.app')

@section('title', 'Predictions')

@section('content')
<div class="max-w-[1600px] mx-auto p-4 md:p-6 space-y-8 text-gray-800 antialiased">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200 pb-5">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-gray-900">Smart Inventory Predictions</h1>
            <p class="text-sm text-gray-500 mt-1">Predictive analysis based on current consumption velocity and historical stock burn rates.</p>
        </div>
        <div class="flex items-center space-x-2 bg-purple-50 text-purple-700 px-3 py-1.5 rounded-full text-xs font-semibold tracking-wide border border-purple-200 shadow-3xs">
            <svg class="w-3.5 h-3.5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            <span>Predictive Engine Active</span>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-linear-to-r from-gray-50/50 to-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="font-bold text-gray-900 tracking-tight">Stock Depletion Estimates</h3>
                <p class="text-xs text-gray-400">Estimated days remaining before items face out-of-stock thresholds</p>
            </div>
        </div>
        
        @if(empty($predictions))
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <svg class="w-14 h-14 text-gray-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-sm font-medium text-gray-400">No prediction algorithms compiled for the current stock cycle.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 table-fixed sm:table-auto">
                    <thead class="bg-gray-50/70 text-xs font-bold uppercase tracking-wider text-gray-400">
                        <tr>
                            <th class="px-6 py-3.5 text-left">Product Details</th>
                            <th class="px-6 py-3.5 text-right">Current Stock</th>
                            <th class="px-6 py-3.5 text-right">Velocity (Daily Sales)</th>
                            <th class="px-6 py-3.5 text-right">Est. Days Remaining</th>
                            <th class="px-6 py-3.5 text-center w-36">Risk Level</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach($predictions as $prediction)
                        <tr class="hover:bg-gray-50/60 transition duration-150">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900 whitespace-nowrap">
                                {{ $prediction['product'] }}
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-right font-medium text-gray-700 tabular-nums">
                                {{ number_format($prediction['current_stock']) }} <span class="text-xs text-gray-400 font-normal">units</span>
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-right text-slate-500 tabular-nums font-medium">
                                {{ number_format($prediction['daily_sales'], 1) }} <span class="text-xs text-gray-400 font-normal">/day</span>
                            </td>
                            
                            <td class="px-6 py-4 text-sm text-right font-semibold tabular-nums">
                                @if($prediction['days_remaining'] <= 3)
                                    <span class="text-rose-600 font-bold bg-rose-50 px-2 py-1 rounded-md">{{ $prediction['days_remaining'] }} days</span>
                                @elseif($prediction['days_remaining'] <= 7)
                                    <span class="text-amber-600 font-bold bg-amber-50 px-2 py-1 rounded-md">{{ $prediction['days_remaining'] }} days</span>
                                @else
                                    <span class="text-emerald-600">{{ $prediction['days_remaining'] }} days</span>
                                @endif
                            </td>
                            
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if(strtolower($prediction['status']) == 'critical')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold tracking-wide bg-rose-50 text-rose-700 border border-rose-100 uppercase">
                                        Critical
                                    </span>
                                @elseif(strtolower($prediction['status']) == 'warning')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold tracking-wide bg-amber-50 text-amber-700 border border-amber-100 uppercase">
                                        Warning
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-100 uppercase">
                                        Stable
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection