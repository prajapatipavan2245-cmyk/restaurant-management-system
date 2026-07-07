<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        $stats = [
            'today_orders' => Order::whereDate('ordered_at', $today)->count(),
            'today_revenue' => Order::whereDate('ordered_at', $today)->where('status', 'completed')->sum('grand_total') ?? 0,
            'month_orders' => Order::whereDate('ordered_at', '>=', $thisMonth)->count(),
            'month_revenue' => Order::whereDate('ordered_at', '>=', $thisMonth)->where('status', 'completed')->sum('grand_total') ?? 0,
            'active_orders' => Order::whereIn('status', ['pending', 'confirmed', 'preparing'])->count(),
            'available_tables' => Table::where('status', 'available')->count(),
            'total_products' => Product::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'low_stock_items' => Product::where('stock_quantity', '<', 10)->count(),
        ];

        // Revenue trends for chart
        $revenueTrends = Order::where('status', 'completed')
                            ->whereDate('ordered_at', '>=', Carbon::now()->subDays(30))
                            ->selectRaw('DATE(ordered_at) as date, SUM(grand_total) as revenue')
                            ->groupBy('date')
                            ->orderBy('date', 'asc')
                            ->get()
                            ->map(function ($item) {
                                $item->date = Carbon::parse($item->date);
                                return $item;
                            });

        // If no data, create sample data for last 30 days
        if ($revenueTrends->isEmpty()) {
            $revenueTrends = collect();
            for ($i = 29; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $revenueTrends->push((object) [
                    'date' => $date,
                    'revenue' => rand(500, 5000) // Sample data for testing
                ]);
            }
        }

        // Table utilization
        $tableUtilization = Table::selectRaw('status, count(*) as count')
                                ->groupBy('status')
                                ->pluck('count', 'status')
                                ->toArray();

        // Ensure all statuses exist
        $defaultStatuses = ['available' => 0, 'occupied' => 0, 'reserved' => 0, 'maintenance' => 0];
        $tableUtilization = array_merge($defaultStatuses, $tableUtilization);

        // Order analytics
        $orderAnalytics = [
            'status_distribution' => Order::selectRaw('status, count(*) as count')
                                        ->groupBy('status')
                                        ->pluck('count', 'status')
                                        ->toArray(),
        ];

        // Ensure we have data for all statuses
        $defaultOrderStatuses = ['pending' => 0, 'confirmed' => 0, 'preparing' => 0, 'ready' => 0, 'served' => 0, 'completed' => 0, 'cancelled' => 0];
        $orderAnalytics['status_distribution'] = array_merge($defaultOrderStatuses, $orderAnalytics['status_distribution']);

        return view('admin.analytics.index', compact('stats', 'revenueTrends', 'tableUtilization', 'orderAnalytics'));
    }

    public function predictions()
    {
        // Get stock predictions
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
                ];
            }
        }

        // Get revenue predictions
        $revenueTrend = Order::where('status', 'completed')
                            ->whereDate('ordered_at', '>=', Carbon::now()->subDays(30))
                            ->selectRaw('DATE(ordered_at) as date, SUM(grand_total) as revenue')
                            ->groupBy('date')
                            ->orderBy('date', 'asc')
                            ->get()
                            ->map(function ($item) {
                                $item->date = Carbon::parse($item->date);
                                return $item;
                            });

        return view('admin.analytics.predictions', compact('predictions', 'revenueTrend'));
    }

    public function dailyReport()
    {
        $today = Carbon::today();
        
        $report = [
            'date' => $today->format('d-m-Y'),
            'total_orders' => Order::whereDate('ordered_at', $today)->count(),
            'completed_orders' => Order::whereDate('ordered_at', $today)->where('status', 'completed')->count(),
            'revenue' => Order::whereDate('ordered_at', $today)->where('status', 'completed')->sum('grand_total') ?? 0,
            'top_items' => $this->getTopItems($today),
        ];

        return view('admin.analytics.daily', compact('report'));
    }

    public function weeklyReport()
    {
        $startDate = Carbon::now()->startOfWeek();
        $endDate = Carbon::now()->endOfWeek();

        $orders = Order::whereBetween('ordered_at', [$startDate, $endDate])
                      ->where('status', 'completed')
                      ->get();

        $dailyStats = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dayOrders = $orders->filter(function ($order) use ($date) {
                return $order->ordered_at->format('Y-m-d') == $date->format('Y-m-d');
            });
            
            $dailyStats[] = [
                'date' => $date->format('D, d M'),
                'orders' => $dayOrders->count(),
                'revenue' => $dayOrders->sum('grand_total') ?? 0,
            ];
        }

        return view('admin.analytics.weekly', compact('dailyStats'));
    }

    public function getRealtimeData()
    {
        $data = [
            'active_orders' => Order::whereIn('status', ['pending', 'confirmed', 'preparing'])->count(),
            'available_tables' => Table::where('status', 'available')->count(),
            'today_revenue' => Order::whereDate('ordered_at', Carbon::today())
                                    ->where('status', 'completed')
                                    ->sum('grand_total') ?? 0,
            'recent_orders' => Order::with(['table', 'user'])
                                    ->latest()
                                    ->limit(5)
                                    ->get()
                                    ->map(function ($order) {
                                        return [
                                            'id' => $order->id,
                                            'order_number' => $order->order_number,
                                            'table' => $order->table->table_number ?? 'N/A',
                                            'status' => $order->status,
                                            'grand_total' => $order->grand_total,
                                            'time' => $order->ordered_at->diffForHumans(),
                                        ];
                                    }),
        ];

        return response()->json($data);
    }

    public function exportReport(Request $request)
    {
        $type = $request->type ?? 'excel';
        return response()->json(['message' => 'Export feature coming soon!']);
    }

    private function getTopItems($date)
    {
        $items = Order::whereDate('ordered_at', $date)
                   ->with('orderItems.product')
                   ->get()
                   ->flatMap(function ($order) {
                       return $order->orderItems;
                   });

        if ($items->isEmpty()) {
            return collect([]);
        }

        return $items->groupBy('product_id')
                   ->map(function ($items) {
                       $firstItem = $items->first();
                       return [
                           'name' => $firstItem->product->name ?? 'Unknown',
                           'quantity' => $items->sum('quantity'),
                           'revenue' => $items->sum('total_price'),
                       ];
                   })
                   ->sortByDesc('quantity')
                   ->take(5)
                   ->values();
    }
}