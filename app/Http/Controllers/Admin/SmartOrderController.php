<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Table;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SmartOrderController extends Controller
{
    public function processOrder(Request $request, Order $order)
    {
        // Update order status with timestamps
        $status = $request->status;
        
        switch ($status) {
            case 'confirmed':
                $order->update([
                    'status' => 'confirmed',
                    'accepted_at' => Carbon::now(),
                    'estimated_time' => $this->calculateEstimatedTime($order),
                ]);
                break;
                
            case 'preparing':
                $order->update([
                    'status' => 'preparing',
                    'preparing_at' => Carbon::now(),
                ]);
                break;
                
            case 'ready':
                $order->update([
                    'status' => 'ready',
                    'ready_at' => Carbon::now(),
                ]);
                $this->sendNotification($order, 'Order Ready');
                break;
                
            case 'completed':
                $order->update([
                    'status' => 'completed',
                    'completed_at' => Carbon::now(),
                ]);
                $this->updateInventory($order);
                $this->addLoyaltyPoints($order);
                break;
        }

        return response()->json(['success' => true, 'order' => $order]);
    }

    private function calculateEstimatedTime($order)
    {
        // Calculate based on number of items and current workload
        $items = $order->orderItems->count();
        $baseTime = 15; // minutes
        $itemTime = $items * 5;
        
        // Add workload factor
        $activeOrders = Order::whereIn('status', ['confirmed', 'preparing'])->count();
        $workloadFactor = ceil($activeOrders / 5) * 2;
        
        return $baseTime + $itemTime + $workloadFactor;
    }

    private function updateInventory($order)
    {
        foreach ($order->orderItems as $item) {
            $product = $item->product;
            $product->decrement('stock_quantity', $item->quantity);
            
            // Check if inventory is low
            if ($product->stock_quantity <= 10) {
                Notification::create([
                    'user_id' => null,
                    'title' => 'Low Stock Alert',
                    'message' => "Product {$product->name} is running low! Only {$product->stock_quantity} left.",
                    'type' => 'inventory',
                    'is_read' => false,
                    'sent_at' => Carbon::now(),
                ]);
            }
        }
    }

    private function addLoyaltyPoints($order)
    {
        if ($order->customer_id) {
            $points = floor($order->grand_total / 100) * 5; // 5 points per ₹100 spent
            // Update loyalty points logic
        }
    }

    private function sendNotification($order, $message)
    {
        // SMS/WhatsApp notification logic
        // Using Twilio or WhatsApp Business API
        if ($order->customer_id) {
            $customer = $order->customer;
            // Send SMS or WhatsApp message
        }
    }

    public function kitchenDisplay()
    {
        $orders = Order::with(['table', 'orderItems.product'])
                       ->whereIn('status', ['confirmed', 'preparing', 'ready'])
                       ->orderBy('ordered_at')
                       ->get();
        
        return view('admin.kitchen.display', compact('orders'));
    }

    public function updateKitchenStatus(Request $request)
    {
        $order = Order::find($request->order_id);
        $order->update(['status' => $request->status]);
        
        // Broadcast to kitchen display
        event(new \App\Events\KitchenOrderUpdated($order));
        
        return response()->json(['success' => true]);
    }
}