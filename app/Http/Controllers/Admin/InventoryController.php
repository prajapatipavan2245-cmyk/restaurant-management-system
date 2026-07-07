<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\InventoryLog;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::where('stock_quantity', '<=', 20)
                          ->orderBy('stock_quantity', 'asc')
                          ->get();
        
        $lowStock = $products->where('stock_quantity', '<=', 10);
        $criticalStock = $products->where('stock_quantity', '<=', 5);
        
        // Smart predictions
        $predictions = $this->getStockPredictions();
        
        return view('admin.inventory.index', compact('products', 'lowStock', 'criticalStock', 'predictions'));
    }

    public function getStockPredictions()
    {
        $predictions = [];
        $products = Product::withCount('orderItems')->get();
        
        foreach ($products as $product) {
            $dailySales = $product->orderItems()
                                ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
                                ->sum('quantity') / 30;
            
            if ($dailySales > 0) {
                $daysRemaining = $product->stock_quantity / $dailySales;
                $predictions[$product->id] = [
                    'product' => $product->name,
                    'current_stock' => $product->stock_quantity,
                    'daily_sales' => round($dailySales, 2),
                    'days_remaining' => round($daysRemaining),
                    'status' => $daysRemaining < 7 ? 'critical' : ($daysRemaining < 14 ? 'warning' : 'good'),
                    'reorder_needed' => $daysRemaining < 7,
                ];
            }
        }
        
        return collect($predictions);
    }

    public function autoReorder()
    {
        $products = Product::where('stock_quantity', '<=', 10)->get();
        $reorderList = [];
        
        foreach ($products as $product) {
            $reorderQuantity = $this->calculateReorderQuantity($product);
            $reorderList[] = [
                'product' => $product,
                'current_stock' => $product->stock_quantity,
                'suggested_order' => $reorderQuantity,
                'estimated_cost' => $reorderQuantity * ($product->cost_price ?? $product->price * 0.6),
            ];
        }
        
        return view('admin.inventory.reorder', compact('reorderList'));
    }

    private function calculateReorderQuantity($product)
    {
        $avgDailySales = $product->orderItems()
                               ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
                               ->sum('quantity') / 30;
        
        if ($avgDailySales == 0) {
            return 20;
        }
        
        $leadTime = 7;
        $safetyStock = 20;
        $reorderQuantity = ($avgDailySales * $leadTime) + $safetyStock - $product->stock_quantity;
        
        return max(ceil($reorderQuantity), 10);
    }

    public function logs()
    {
        $logs = InventoryLog::with(['product', 'user'])
                           ->latest()
                           ->paginate(50);
        
        return view('admin.inventory.logs', compact('logs'));
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'reason' => 'nullable|string|max:255',
        ]);

        $oldQuantity = $product->stock_quantity;
        $newQuantity = $request->quantity;

        InventoryLog::create([
            'product_id' => $product->id,
            'type' => $newQuantity > $oldQuantity ? 'in' : 'out',
            'quantity' => abs($newQuantity - $oldQuantity),
            'previous_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'reason' => $request->reason ?? 'Manual update',
            'user_id' => auth()->id(),
        ]);

        $product->update(['stock_quantity' => $newQuantity]);

        return response()->json(['success' => true]);
    }
}