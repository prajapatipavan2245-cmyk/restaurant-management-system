<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Table;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function home()
    {
        return view('customer.home');
    }

    public function menu()
    {
        $categories = Category::where('is_active', true)->get();
        $products = Product::where('is_available', true)->with('category')->get();
        $table = Table::where('status', 'available')->first();
        
        return view('customer.menu', compact('categories', 'products', 'table'));
    }

    public function reservations()
    {
        $tables = Table::where('status', 'available')->get();
        return view('customer.reservations', compact('tables'));
    }

    public function storeReservation(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'number_of_guests' => 'required|integer|min:1',
            'reservation_time' => 'required|date|after:now',
            'table_id' => 'nullable|exists:tables,id',
            'special_requests' => 'nullable|string',
        ]);

        if (empty($validated['table_id'])) {
            $table = Table::where('status', 'available')
                         ->where('capacity', '>=', $validated['number_of_guests'])
                         ->first();
            
            if ($table) {
                $validated['table_id'] = $table->id;
            } else {
                return back()->with('error', 'No suitable table available for your party size.');
            }
        }

        $validated['status'] = 'pending';
        $validated['reservation_time'] = Carbon::parse($validated['reservation_time']);

        Reservation::create($validated);

        return redirect()->route('customer.home')
                         ->with('success', 'Reservation created successfully! We\'ll see you soon.');
    }
}