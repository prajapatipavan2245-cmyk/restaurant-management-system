<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use Carbon\Carbon;

class OrderProcessor
{
    public function predictPeakHours()
    {
        $orders = Order::whereDate('ordered_at', '>=', Carbon::now()->subDays(30))
                      ->get();
        
        $hourlyStats = [];
        foreach ($orders as $order) {
            $hour = $order->ordered_at->format('H');
            if (!isset($hourlyStats[$hour])) {
                $hourlyStats[$hour] = 0;
            }
            $hourlyStats[$hour]++;
        }
        
        arsort($hourlyStats);
        
        $peakHours = array_slice($hourlyStats, 0, 3, true);
        $peakHourRanges = [];
        
        foreach ($peakHours as $hour => $count) {
            $peakHourRanges[] = [
                'hour' => $hour,
                'time' => date('g:i A', strtotime("$hour:00")),
                'orders' => $count,
                'percentage' => round(($count / $orders->count()) * 100, 1),
            ];
        }
        
        return $peakHourRanges;
    }

    public function recommendStaffing()
    {
        $peakHours = $this->predictPeakHours();
        $recommendations = [];
        
        foreach ($peakHours as $peak) {
            $requiredStaff = ceil($peak['orders'] / 15);
            $recommendations[] = [
                'time' => $peak['time'],
                'orders' => $peak['orders'],
                'required_staff' => $requiredStaff,
                'current_staff' => ceil($requiredStaff * 0.7),
                'additional_needed' => ceil($requiredStaff * 0.3),
            ];
        }
        
        return $recommendations;
    }

    public function autoAssignTable(Order $order)
    {
        $availableTables = Table::where('status', 'available')
                               ->orderBy('capacity')
                               ->get();
        
        $orderItems = $order->orderItems;
        $guestCount = $orderItems->sum('quantity') * 2; // Approximate guests
        
        foreach ($availableTables as $table) {
            if ($table->capacity >= $guestCount) {
                return $table;
            }
        }
        
        return $availableTables->first();
    }

    public function getKitchenPriority()
    {
        $orders = Order::whereIn('status', ['pending', 'confirmed'])
                      ->with(['table', 'orderItems'])
                      ->get();
        
        $priorityOrders = $orders->map(function ($order) {
            $items = $order->orderItems;
            $prepTime = $items->sum(function ($item) {
                return $this->getItemPrepTime($item->product_id);
            });
            
            $waitingTime = Carbon::now()->diffInMinutes($order->ordered_at);
            
            return [
                'order' => $order,
                'priority_score' => ($waitingTime / 5) + ($prepTime / 10),
                'estimated_time' => $prepTime,
                'waiting_time' => $waitingTime,
            ];
        })->sortByDesc('priority_score');
        
        return $priorityOrders;
    }

    private function getItemPrepTime($productId)
    {
        $prepTimes = [
            1 => 5,  // Appetizers
            2 => 15, // Main Course
            3 => 2,  // Beverages
            4 => 5,  // Desserts
            5 => 10, // Soups
            6 => 7,  // Salads
        ];
        
        $product = Product::find($productId);
        return $prepTimes[$product->category_id] ?? 10;
    }

    public function dynamicPricing($order)
    {
        $baseTotal = $order->total_amount;
        $discount = 0;
        $reason = '';
        
        // Volume discount
        if ($order->orderItems->count() >= 5) {
            $discount = $baseTotal * 0.10;
            $reason = 'Volume discount (10%)';
        }
        
        // Happy hour discount (2-5 PM)
        $hour = Carbon::now()->hour;
        if ($hour >= 14 && $hour <= 17) {
            $discount += $baseTotal * 0.05;
            $reason = $reason ? $reason . ' + Happy hour (5%)' : 'Happy hour discount (5%)';
        }
        
        // Loyalty discount
        if ($order->customer_id) {
            $points = $order->customer->loyaltyPoints ?? 0;
            if ($points > 500) {
                $discount += $baseTotal * 0.08;
                $reason = $reason ? $reason . ' + Loyalty (8%)' : 'Loyalty discount (8%)';
            }
        }
        
        $order->discount_amount = min($discount, $baseTotal * 0.25); // Max 25% discount
        $order->reason = $reason;
        $order->save();
        
        return [
            'original_total' => $baseTotal,
            'discount' => $order->discount_amount,
            'final_total' => $baseTotal - $order->discount_amount,
            'reason' => $reason,
        ];
    }
}