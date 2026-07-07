<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Table;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Carbon\Carbon;

class QRController extends Controller
{
    public function generateQR(Table $table)
    {
        $qrData = [
            'table_id' => $table->id,
            'restaurant' => config('app.name'),
            'timestamp' => now()->timestamp,
        ];
        
        $qrCode = QrCode::size(300)
                        ->color(79, 70, 229)
                        ->generate(json_encode($qrData));
        
        return view('customer.qr.show', compact('qrCode', 'table'));
    }

    public function scanOrder($tableId)
    {
        $table = Table::findOrFail($tableId);
        $products = Product::where('is_available', true)->with('category')->get();
        $categories = $products->groupBy('category.name');
        
        return view('customer.menu.order', compact('table', 'products', 'categories'));
    }

    public function submitOrder(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'special_instructions' => 'nullable|string',
        ]);

        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'table_id' => $request->table_id,
            'user_id' => auth()->id() ?? null,
            'customer_id' => auth()->id() ?? null,
            'status' => 'pending',
            'payment_status' => 'pending',
            'source' => 'qr',
            'ordered_at' => Carbon::now(),
            'special_instructions' => $request->special_instructions,
            'total_amount' => 0,
            'grand_total' => 0,
        ]);

        $total = 0;
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $total += $product->price * $item['quantity'];
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => $product->price * $item['quantity'],
                ]);

                $product->decrement('stock_quantity', $item['quantity']);
            }
        }

        $tax = $total * 0.05;
        $grandTotal = $total + $tax;

        $order->update([
            'total_amount' => $total,
            'tax_amount' => $tax,
            'grand_total' => $grandTotal,
        ]);

        Table::where('id', $request->table_id)->update(['status' => 'occupied']);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
        ]);
    }

    public function orderStatus($orderId)
    {
        $order = Order::with(['orderItems.product', 'table'])->findOrFail($orderId);
        return view('customer.menu.tracking', compact('order'));
    }
}