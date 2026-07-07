<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportGenerator
{
    public function generateDailyReport($date = null)
    {
        $date = $date ? Carbon::parse($date) : Carbon::today();
        
        $orders = Order::whereDate('ordered_at', $date)->get();
        $completedOrders = $orders->where('status', 'completed');
        
        return [
            'date' => $date->format('d-m-Y'),
            'total_orders' => $orders->count(),
            'completed_orders' => $completedOrders->count(),
            'cancelled_orders' => $orders->where('status', 'cancelled')->count(),
            'total_revenue' => $completedOrders->sum('grand_total'),
            'average_order_value' => $completedOrders->avg('grand_total') ?? 0,
            'peak_hour' => $this->getPeakHour($orders),
            'top_items' => $this->getTopItems($date),
            'table_utilization' => $this->getTableUtilization($date),
        ];
    }

    public function generateWeeklyReport()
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
                'revenue' => $dayOrders->sum('grand_total'),
                'items' => $dayOrders->sum(function ($order) {
                    return $order->orderItems->sum('quantity');
                }),
            ];
        }
        
        return [
            'week_start' => $startDate->format('d-m-Y'),
            'week_end' => $endDate->format('d-m-Y'),
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('grand_total'),
            'average_daily_revenue' => $orders->sum('grand_total') / 7,
            'daily_stats' => $dailyStats,
            'growth_percentage' => $this->calculateGrowth(),
            'top_customers' => $this->getTopCustomers(),
        ];
    }

    public function generateMonthlyReport()
    {
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        
        $orders = Order::whereBetween('ordered_at', [$startDate, $endDate])
                      ->where('status', 'completed')
                      ->get();
        
        return [
            'month' => $startDate->format('F Y'),
            'total_orders' => $orders->count(),
            'total_revenue' => $orders->sum('grand_total'),
            'total_items_sold' => $orders->sum(function ($order) {
                return $order->orderItems->sum('quantity');
            }),
            'average_orders_per_day' => $orders->count() / $startDate->daysInMonth,
            'busiest_day' => $this->getBusiestDay($orders),
            'category_sales' => $this->getCategorySales($orders),
            'revenue_by_source' => $this->getRevenueBySource($orders),
        ];
    }

    private function getPeakHour($orders)
    {
        $hourly = $orders->groupBy(function ($order) {
            return $order->ordered_at->format('H');
        })->map->count();
        
        if ($hourly->isEmpty()) return 'N/A';
        
        $peakHour = $hourly->sort()->keys()->last();
        return date('g:i A', strtotime("$peakHour:00"));
    }

    private function getTopItems($date)
    {
        return Order::whereDate('ordered_at', $date)
                   ->with('orderItems.product')
                   ->get()
                   ->flatMap(function ($order) {
                       return $order->orderItems;
                   })
                   ->groupBy('product_id')
                   ->map(function ($items) {
                       return [
                           'name' => $items->first()->product->name ?? 'Unknown',
                           'quantity' => $items->sum('quantity'),
                           'revenue' => $items->sum('total_price'),
                       ];
                   })
                   ->sortByDesc('quantity')
                   ->take(5)
                   ->values();
    }

    private function getTableUtilization($date)
    {
        $orders = Order::whereDate('ordered_at', $date)->get();
        $tables = \App\Models\Table::all();
        
        return [
            'total_tables' => $tables->count(),
            'used_tables' => $orders->pluck('table_id')->unique()->count(),
            'utilization_rate' => $tables->count() > 0 
                ? round(($orders->pluck('table_id')->unique()->count() / $tables->count()) * 100, 1)
                : 0,
        ];
    }

    private function calculateGrowth()
    {
        $lastWeek = Order::whereBetween('ordered_at', [Carbon::now()->subWeeks(2), Carbon::now()->subWeek()])
                        ->where('status', 'completed')
                        ->count();
        
        $thisWeek = Order::whereBetween('ordered_at', [Carbon::now()->subWeek(), Carbon::now()])
                        ->where('status', 'completed')
                        ->count();
        
        if ($lastWeek == 0) return 0;
        return round((($thisWeek - $lastWeek) / $lastWeek) * 100, 1);
    }

    private function getTopCustomers()
    {
        return User::whereHas('orders', function ($query) {
            $query->where('status', 'completed');
        })->withCount(['orders' => function ($query) {
            $query->where('status', 'completed');
        }])->withSum(['orders' => function ($query) {
            $query->where('status', 'completed');
        }], 'grand_total')
        ->orderBy('orders_count', 'desc')
        ->take(5)
        ->get()
        ->map(function ($user) {
            return [
                'name' => $user->name,
                'orders' => $user->orders_count,
                'total_spent' => $user->orders_sum_grand_total,
            ];
        });
    }

    private function getBusiestDay($orders)
    {
        $daily = $orders->groupBy(function ($order) {
            return $order->ordered_at->format('Y-m-d');
        })->map(function ($dayOrders) {
            return [
                'orders' => $dayOrders->count(),
                'revenue' => $dayOrders->sum('grand_total'),
            ];
        })->sortByDesc('orders');
        
        if ($daily->isEmpty()) return null;
        
        $busiest = $daily->first();
        $date = Carbon::parse($daily->keys()->first());
        
        return [
            'date' => $date->format('d-m-Y'),
            'orders' => $busiest['orders'],
            'revenue' => $busiest['revenue'],
        ];
    }

    private function getCategorySales($orders)
    {
        $items = $orders->flatMap(function ($order) {
            return $order->orderItems;
        });
        
        return $items->groupBy('product.category_id')
                    ->map(function ($items) {
                        $category = $items->first()->product->category ?? null;
                        return [
                            'category' => $category->name ?? 'Unknown',
                            'quantity' => $items->sum('quantity'),
                            'revenue' => $items->sum('total_price'),
                            'percentage' => 0, // Will be calculated later
                        ];
                    })->sortByDesc('revenue')
                    ->values();
    }

    private function getRevenueBySource($orders)
    {
        return $orders->groupBy('source')
                     ->map(function ($orders) {
                         return [
                             'source' => $orders->first()->source ?? 'POS',
                             'orders' => $orders->count(),
                             'revenue' => $orders->sum('grand_total'),
                         ];
                     })
                     ->values();
    }
}