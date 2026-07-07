@extends('layouts.customer')

@section('title', 'Menu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 text-gray-800 antialiased">
    
    <div class="text-center max-w-2xl mx-auto mb-16">
        <span class="text-xs font-bold uppercase tracking-widest text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-full border border-indigo-100">Fresh & Artisanal</span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight mt-4">Our Culinary Menu</h1>
        <p class="text-base md:text-lg text-gray-500 mt-3 font-medium">Handcrafted dishes curated carefully by our head chefs using locally sourced fresh premium ingredients.</p>
    </div>

    @foreach($categories as $category)
    <div class="mb-14 last:mb-0">
        <div class="flex items-center gap-4 mb-6 border-b border-gray-100 pb-3">
            <h2 class="text-xl md:text-2xl font-black text-gray-900 tracking-tight uppercase">{{ $category->name }}</h2>
            <span class="text-xs font-bold text-gray-400 bg-gray-100 px-2.5 py-1 rounded-md">{{ $category->products->count() }} Items</span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($category->products as $product)
            <div class="group bg-white rounded-2xl border border-gray-100 shadow-xs hover:shadow-xl hover:border-gray-200/80 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                
                <div class="p-5 flex gap-4">
                    <div class="relative shrink-0">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-20 h-20 md:w-24 md:h-24 object-cover rounded-xl shadow-xs transform group-hover:scale-[1.03] transition duration-300">
                        @else
                            <div class="w-20 h-20 md:w-24 md:h-24 bg-linear-to-br from-gray-50 to-gray-100/70 border border-gray-200/50 rounded-xl flex items-center justify-center text-gray-300">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 space-y-1">
                        <div class="flex items-start justify-between gap-1">
                            <h3 class="font-bold text-gray-900 group-hover:text-indigo-600 transition duration-150 text-base md:text-lg tracking-tight leading-snug">
                                {{ $product->name }}
                            </h3>
                        </div>
                        <p class="text-xs md:text-sm text-gray-400 line-clamp-2 leading-relaxed font-medium">
                            {{ $product->description ?? 'No product composition overview listed currently.' }}
                        </p>
                    </div>
                </div>

                <div class="px-5 py-3.5 bg-gray-50/70 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-lg md:text-xl font-extrabold text-slate-900 tracking-tight">
                        ₹{{ number_format($product->price, 2) }}
                    </span>
                    
                    <button class="inline-flex items-center gap-1 bg-white hover:bg-indigo-600 border border-gray-200 hover:border-indigo-600 text-gray-700 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-3xs hover:shadow-md transition-all duration-200 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        Add to Cart
                    </button>
                </div>

            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>
@endsection