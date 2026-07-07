<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['table', 'user', 'orderItems.product'])
                      ->latest()
                      ->get();
                      
        if ($orders->isEmpty()) {
            $orders = collect([]);
        }
        
        return view('admin.orders.index', compact('orders'));
    }

    public function create()
    {
        $tables = Table::where('status', 'available')->get();
        $products = Product::where('is_available', true)->with('category')->get();
        $categories = Category::where('is_active', true)->get();
        $staff = User::whereIn('role', ['staff', 'manager'])->get();
        $customers = User::where('role', 'customer')->get();
        
        return view('admin.orders.create', compact('tables', 'products', 'categories', 'staff', 'customers'));
    }

    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'table_id' => 'required|exists:tables,id',
            'staff_id' => 'nullable|exists:users,id',
            'customer_id' => 'nullable|exists:users,id',
            'items' => 'required|json',
            'total_amount' => 'required|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'special_instructions' => 'nullable|string',
        ]);

        // Parse items from JSON
        $items = json_decode($request->items, true);

        // Validate items
        if (empty($items) || !is_array($items)) {
            return back()->with('error', 'Please add at least one item to the order.')
                        ->withInput();
        }

        // Start transaction
        \DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'table_id' => $request->table_id,
                'user_id' => $request->staff_id ?? auth()->id(),
                'customer_id' => $request->customer_id,
                'total_amount' => $request->total_amount,
                'discount_amount' => $request->discount ?? 0,
                'tax_amount' => $request->total_amount * 0.05,
                'grand_total' => $request->grand_total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'special_instructions' => $request->special_instructions,
                'ordered_at' => Carbon::now(),
            ]);

            // Create order items
            foreach ($items as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    // Check stock
                    if ($product->stock_quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for product: {$product->name}");
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->price,
                        'total_price' => $product->price * $item['quantity'],
                    ]);

                    // Update stock
                    $product->decrement('stock_quantity', $item['quantity']);
                }
            }

            // Update table status to occupied
            Table::where('id', $request->table_id)->update(['status' => 'occupied']);

            // Commit transaction
            \DB::commit();

            return redirect()->route('orders.show', $order)
                             ->with('success', 'Order #' . $order->order_number . ' created successfully!');

        } catch (\Exception $e) {
            // Rollback transaction on error
            \DB::rollBack();
            
            return back()->with('error', 'Failed to create order: ' . $e->getMessage())
                         ->withInput();
        }
    }

    public function show(Order $order)
    {
        $order->load(['table', 'user', 'customer', 'orderItems.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,served,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,partially_paid,refunded',
        ]);

        $order->update($request->only(['status', 'payment_status']));

        // If order is completed or cancelled, free up the table
        if (in_array($request->status, ['completed', 'cancelled'])) {
            Table::where('id', $order->table_id)->update(['status' => 'available']);
        }

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    public function destroy(Order $order)
    {
        // Check if order can be deleted
        if (!in_array($order->status, ['pending', 'cancelled', 'completed'])) {
            return back()->with('error', 'Cannot delete order that is in progress.');
        }

        // Free up the table
        Table::where('id', $order->table_id)->update(['status' => 'available']);

        // Delete order items first
        $order->orderItems()->delete();
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }
}