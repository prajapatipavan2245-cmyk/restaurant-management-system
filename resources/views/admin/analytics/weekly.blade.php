@extends('layouts.app')

@section('title', 'Weekly Report')

@section('content')
<div class="max-w-[1600px] mx-auto p-4 md:p-6 space-y-8 text-gray-800 antialiased">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200 pb-5">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-gray-900">Weekly Performance Report</h1>
            <p class="text-sm text-gray-500 mt-1">Consolidated operational audits and structural revenue metrics for the past 7 business days.</p>
        </div>
        <div class="inline-flex items-center gap-2 bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg text-xs font-semibold tracking-wide border border-indigo-100 shadow-3xs">
            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            <span>7-Day Aggregation</span>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Macro Volume</p>
                <p class="text-2xl font-extrabold text-gray-900 mt-1">
                    {{ number_format(collect($dailyStats)->sum('orders')) }} <span class="text-xs text-gray-400 font-normal">Orders total</span>
                </p>
            </div>
            <div class="p-2.5 bg-slate-50 text-slate-500 rounded-lg border border-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Gross Weekly Capitalization</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">
                    ₹{{ number_format(collect($dailyStats)->sum('revenue'), 2) }}
                </p>
            </div>
            <div class="p-2.5 bg-emerald-50 text-emerald-600 rounded-lg border border-emerald-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-linear-to-r from-gray-50/50 to-white">
            <h3 class="font-bold text-gray-900 tracking-tight">Timeline Ledger</h3>
            <p class="text-xs text-gray-400 mt-1">Daily individual breakdowns sorted chronologically</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50/70 text-xs font-bold uppercase tracking-wider text-gray-400">
                    <tr>
                        <th class="px-6 py-4 text-left">Calendar Timeline / Date</th>
                        <th class="px-6 py-4 text-right">Volume (Orders)</th>
                        <th class="px-6 py-4 text-right">Gross Yield</th>
                        <th class="px-6 py-4 text-center w-28">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($dailyStats as $stat)
                    <tr class="hover:bg-gray-50/50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="font-semibold text-gray-900">
                                {{ $stat['date'] }}
                            </div>
                            <div class="text-xs text-gray-400 mt-0.5">
                                {{ date('l', strtotime($stat['date'] ?? 'now')) }}
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-medium text-slate-600 tabular-nums">
                            {{ number_format($stat['orders']) }} <span class="text-xs text-gray-400 font-normal">units</span>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold text-indigo-600 tabular-nums">
                            ₹{{ number_format($stat['revenue'], 2) }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if(($stat['orders'] ?? 0) > 0)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100 uppercase tracking-wide">
                                    Logged
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-sm text-[10px] font-bold bg-slate-50 text-slate-400 border border-slate-200 uppercase tracking-wide">
                                    Null
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection