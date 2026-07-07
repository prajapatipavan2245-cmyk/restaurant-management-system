<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Table;
use App\Models\User;
use App\Models\Reservation;
use App\Services\OrderProcessor;
use App\Services\ReportGenerator;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(OrderProcessor $orderProcessor, ReportGenerator $reportGenerator)
    {
        // Basic Stats
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_products' => Product::count(),
            'available_tables' => Table::where('status', 'available')->count(),
            'total_tables' => Table::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'today_reservations' => Reservation::whereDate('reservation_time', Carbon::today())->count(),
            'revenue_today' => Order::whereDate('ordered_at', Carbon::today())
                                ->where('status', 'completed')
                                ->sum('grand_total') ?? 0,
            'today_orders' => Order::whereDate('ordered_at', Carbon::today())->count(),
            'revenue_this_month' => Order::whereMonth('ordered_at', Carbon::now()->month)
                                    ->where('status', 'completed')
                                    ->sum('grand_total') ?? 0,
        ];

        // Smart Predictions
        $peakHours = $orderProcessor->predictPeakHours();
        $staffingRecommendations = $orderProcessor->recommendStaffing();
        
        // Low Stock Items
        $lowStockItems = Product::where('stock_quantity', '<', 10)
                                ->where('is_available', true)
                                ->limit(5)
                                ->get();
        
        $lowStockCount = Product::where('stock_quantity', '<', 10)->count();
        $reorderNeeded = Product::where('stock_quantity', '<', 5)->count();

        // Recent Orders
        $recent_orders = Order::with(['table', 'user', 'orderItems'])
                            ->latest()
                            ->limit(10)
                            ->get();

        // Today's Report
        $todayReport = $reportGenerator->generateDailyReport();

        return view('admin.dashboard.index', compact(
            'stats', 
            'recent_orders', 
            'lowStockItems',
            'peakHours',
            'staffingRecommendations',
            'lowStockCount',
            'reorderNeeded',
            'todayReport'
        ));
    }
}