<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function generatePDF(Order $order)
    {
        $order->load(['table', 'user', 'orderItems.product', 'customer']);
        
        // Get restaurant settings (you can create a settings table later)
        $restaurant = [
            'name' => 'Restaurant MS',
            'address' => '123 Main Street, City, State 12345',
            'phone' => '+91 9876543210',
            'email' => 'info@restaurantms.com',
            'gst' => 'GSTIN123456789',
        ];
        
        $data = [
            'order' => $order,
            'restaurant' => $restaurant,
        ];
        
        $pdf = Pdf::loadView('admin.bill.print', $data);
        $pdf->setPaper('a4', 'portrait');
        
        return $pdf->stream('bill-' . $order->order_number . '.pdf');
    }
    
    public function preview(Order $order)
    {
        $order->load(['table', 'user', 'orderItems.product', 'customer']);
        
        $restaurant = [
            'name' => 'Restaurant MS',
            'address' => '123 Main Street, City, State 12345',
            'phone' => '+91 9876543210',
            'email' => 'info@restaurantms.com',
            'gst' => 'GSTIN123456789',
        ];
        
        return view('admin.bill.preview', compact('order', 'restaurant'));
    }
    
    public function printBill(Order $order)
    {
        $order->load(['table', 'user', 'orderItems.product', 'customer']);
        
        $restaurant = [
            'name' => 'Restaurant MS',
            'address' => '123 Main Street, City, State 12345',
            'phone' => '+91 9876543210',
            'email' => 'info@restaurantms.com',
            'gst' => 'GSTIN123456789',
        ];
        
        return view('admin.bill.print', compact('order', 'restaurant'));
    }
}