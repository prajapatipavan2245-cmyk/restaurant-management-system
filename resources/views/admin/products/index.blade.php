@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="max-w-[1600px] mx-auto p-4 md:p-6 space-y-8 text-gray-800 antialiased">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200 pb-5">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold tracking-tight text-gray-900">Menu Management</h1>
            <p class="text-sm text-gray-500 mt-1">Configure item pricing structure, keep track of regional category tags, and audit real-time stock availability.</p>
        </div>
        <div class="inline-flex items-center">
            <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl text-sm shadow-sm hover:shadow-md transition duration-150 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add Product</span>
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200/60 text-emerald-800 p-4 rounded-xl shadow-xs flex items-center justify-between transition-all duration-200 animate-fade-in">
            <div class="flex items-center gap-3">
                <div class="p-1 bg-emerald-100 text-emerald-700 rounded-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold tracking-wide">{{ session('success') }}</p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 p-1 rounded-md transition duration-100 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 table-auto">
                <thead class="bg-gray-50/70 text-xs font-bold uppercase tracking-wider text-gray-400">
                    <tr>
                        <th class="px-6 py-4 text-left w-24">Asset</th>
                        <th class="px-6 py-4 text-left">Product Information</th>
                        <th class="px-6 py-4 text-left">Category</th>
                        <th class="px-6 py-4 text-right">Unit Price</th>
                        <th class="px-6 py-4 text-right">Available Stock</th>
                        <th class="px-6 py-4 text-center w-36">Status</th>
                        <th class="px-6 py-4 text-center w-28">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50/50 transition duration-150">
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                                     class="h-12 w-12 object-cover rounded-xl border border-gray-100 shadow-3xs transform hover:scale-[1.05] transition duration-200">
                            @else
                                <div class="h-12 w-12 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center text-gray-300">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="font-bold text-gray-900 text-sm md:text-base tracking-tight">{{ $product->name }}</div>
                            @if($product->is_featured)
                                <div class="mt-1">
                                    <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-sm text-[10px] font-black tracking-wider bg-amber-50 text-amber-700 border border-amber-200/60 uppercase shadow-3xs">
                                        ★ Featured Item
                                    </span>
                                </div>
                            @endif
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-500">
                            {{ $product->category->name ?? 'Unassigned Ledger' }}
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-extrabold text-slate-900 tabular-nums">
                            ₹{{ number_format($product->price, 2) }}
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-bold tabular-nums">
                            <span class="px-2 py-0.5 rounded-md 
                                @if($product->stock_quantity > 20) text-emerald-700 bg-emerald-50
                                @elseif($product->stock_quantity > 10) text-amber-700 bg-amber-50
                                @elseif($product->stock_quantity > 0) text-orange-700 bg-orange-50
                                @else text-rose-700 bg-rose-50
                                @endif">
                                {{ number_format($product->stock_quantity) }} <span class="text-[11px] font-normal opacity-80">qty</span>
                            </span>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold tracking-wide uppercase border {{ $product->is_available ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-gray-50 text-gray-400 border-gray-200' }}">
                                {{ $product->is_available ? 'Active' : 'Disabled' }}
                            </span>
                        </td>
                        
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex items-center justify-center space-x-2.5">
                                <a href="{{ route('products.edit', $product) }}" class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 border border-transparent hover:border-indigo-100 rounded-lg transition duration-150" title="Modify Record">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 rounded-lg transition duration-150 cursor-pointer" title="Purge Record" onclick="return confirm('Are you sure you want to permanently delete this product record from active database arrays?')">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-500">
                            <div class="max-w-sm mx-auto flex flex-col items-center justify-center">
                                <div class="p-4 bg-slate-50 text-slate-300 border border-slate-100 rounded-2xl mb-4 shadow-3xs">
                                    <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-gray-900 tracking-tight">No Menu Registry Found</h3>
                                <p class="mt-1 text-xs text-gray-400 leading-relaxed">The warehouse product directories appear to be empty. Register an entry to begin calculations.</p>
                                <a href="{{ route('products.create') }}" class="mt-4 inline-flex items-center gap-1.5 bg-slate-100 hover:bg-indigo-600 text-slate-700 hover:text-white border border-slate-200 hover:border-indigo-600 font-bold py-2 px-4 rounded-xl text-xs transition duration-150 shadow-3xs cursor-pointer">
                                    Add First Product
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection