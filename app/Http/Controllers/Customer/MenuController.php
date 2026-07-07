<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->with('products')->get();
        $products = Product::where('is_available', true)->with('category')->get();
        
        return view('customer.menu.index', compact('categories', 'products'));
    }

    public function categories()
    {
        $categories = Category::where('is_active', true)->get();
        return response()->json($categories);
    }

    public function show(Product $product)
    {
        $product->load('category');
        return response()->json($product);
    }

    public function quickOrder(Request $request)
    {
        // Quick order from menu
        return response()->json(['message' => 'Quick order placed!']);
    }
}