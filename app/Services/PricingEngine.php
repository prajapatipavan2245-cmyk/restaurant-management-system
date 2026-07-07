<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use Carbon\Carbon;

class PricingEngine
{
    public function calculateOptimalPrice(Product $product)
    {
        $costPrice = $product->cost_price ?? $product->price * 0.6;
        $margin = $this->getRecommendedMargin($product);
        $demandFactor = $this->getDemandFactor($product);
        $seasonalFactor = $this->getSeasonalFactor($product);
        
        $optimalPrice = $costPrice * (1 + $margin) * $demandFactor * $seasonalFactor;
        
        return [
            'cost_price' => $costPrice,
            'current_price' => $product->price,
            'optimal_price' => round($optimalPrice, 2),
            'margin' => $margin * 100,
            'demand_factor' => $demandFactor,
            'seasonal_factor' => $seasonalFactor,
            'recommendation' => $this->getRecommendation($product->price, $optimalPrice),
        ];
    }

    private function getRecommendedMargin(Product $product)
    {
        $categoryMargins = [
            'Appetizers' => 0.65,
            'Main Course' => 0.60,
            'Beverages' => 0.75,
            'Desserts' => 0.70,
            'Soups' => 0.55,
            'Salads' => 0.60,
        ];
        
        $categoryName = $product->category->name ?? 'Main Course';
        return $categoryMargins[$categoryName] ?? 0.60;
    }

    private function getDemandFactor(Product $product)
    {
        $last30Days = $product->orderItems()
                             ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
                             ->sum('quantity');
        
        $last60Days = $product->orderItems()
                             ->whereDate('created_at', '>=', Carbon::now()->subDays(60))
                             ->whereDate('created_at', '<', Carbon::now()->subDays(30))
                             ->sum('quantity');
        
        if ($last60Days == 0) return 1.0;
        
        $trend = $last30Days / $last60Days;
        
        if ($trend > 1.2) return 1.1; // Increasing demand
        if ($trend < 0.8) return 0.9; // Decreasing demand
        return 1.0;
    }

    private function getSeasonalFactor(Product $product)
    {
        $month = Carbon::now()->month;
        
        // Summer months - cold beverages sell more
        if (in_array($month, [4, 5, 6]) && $product->category->name == 'Beverages') {
            return 1.15;
        }
        
        // Winter months - soups and hot items sell more
        if (in_array($month, [11, 12, 1]) && in_array($product->category->name, ['Soups', 'Main Course'])) {
            return 1.15;
        }
        
        // Weekend factor
        if (Carbon::now()->isWeekend()) {
            return 1.05;
        }
        
        return 1.0;
    }

    private function getRecommendation($current, $optimal)
    {
        $diff = (($optimal - $current) / $current) * 100;
        
        if ($diff > 5) return 'increase';
        if ($diff < -5) return 'decrease';
        return 'maintain';
    }

    public function bulkPriceOptimization()
    {
        $products = Product::with('category')->get();
        $optimizations = [];
        
        foreach ($products as $product) {
            $optimizations[$product->id] = $this->calculateOptimalPrice($product);
        }
        
        return $optimizations;
    }
}