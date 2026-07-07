<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\SmartOrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Customer\QRController;
use App\Http\Controllers\Customer\MenuController;
use App\Http\Controllers\Admin\InventoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BillController;

// Public routes
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ============================================
// CUSTOMER ROUTES
// ============================================
Route::prefix('customer')->name('customer.')->group(function () {
    // Menu & Order
    Route::get('/menu/{tableId}', [QRController::class, 'scanOrder'])->name('menu');
    Route::post('/order/submit', [QRController::class, 'submitOrder'])->name('submit.order');
    Route::get('/order/status/{orderId}', [QRController::class, 'orderStatus'])->name('order.status');
    
    // Additional Menu Routes
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/categories', [MenuController::class, 'categories'])->name('menu.categories');
    Route::get('/products/{product}', [MenuController::class, 'show'])->name('menu.product');
    Route::post('/order/quick', [MenuController::class, 'quickOrder'])->name('order.quick');
});

// ============================================
// QR CODE ROUTES
// ============================================
Route::get('/qr/{table}', [QRController::class, 'generateQR'])->name('qr.generate');
Route::get('/qr/download/{table}', [QRController::class, 'downloadQR'])->name('qr.download');

// ============================================
// ADMIN ROUTES (Authenticated)
// ============================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Analytics
    Route::prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/', [AnalyticsController::class, 'index'])->name('index');
        Route::get('/realtime', [AnalyticsController::class, 'getRealtimeData'])->name('realtime');
        Route::post('/export', [AnalyticsController::class, 'exportReport'])->name('export');
        Route::get('/predictions', [AnalyticsController::class, 'predictions'])->name('predictions');
        Route::get('/report/daily', [AnalyticsController::class, 'dailyReport'])->name('report.daily');
        Route::get('/report/weekly', [AnalyticsController::class, 'weeklyReport'])->name('report.weekly');
    });

    // Smart Order Management
    Route::prefix('order')->name('order.')->group(function () {
        Route::post('/process/{order}', [SmartOrderController::class, 'processOrder'])->name('process');
    });
    
    // Kitchen Display
    Route::prefix('kitchen')->name('kitchen.')->group(function () {
        Route::get('/display', [SmartOrderController::class, 'kitchenDisplay'])->name('display');
        Route::post('/update', [SmartOrderController::class, 'updateKitchenStatus'])->name('update');
        Route::get('/count', function () {
            $count = \App\Models\Order::whereIn('status', ['confirmed', 'preparing', 'ready'])->count();
            return response()->json(['count' => $count]);
        })->name('count');
    });

    // CRUD Resources
    Route::resources([
        'categories' => CategoryController::class,
        'products' => ProductController::class,
        'tables' => TableController::class,
        'orders' => OrderController::class,
        'reservations' => ReservationController::class,
        'users' => UserController::class,
    ]);

    // Product Image Management
    Route::delete('/products/{product}/remove-image', [ProductController::class, 'removeImage'])->name('products.remove-image');
    Route::patch('/products/{product}/toggle', [ProductController::class, 'toggleAvailability'])->name('products.toggle');
    Route::patch('/products/{product}/stock', [ProductController::class, 'updateStock'])->name('products.stock');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Bill Routes
    Route::prefix('bill')->name('bill.')->group(function () {
        Route::get('/pdf/{order}', [BillController::class, 'generatePDF'])->name('pdf');
        Route::get('/preview/{order}', [BillController::class, 'preview'])->name('preview');
        Route::get('/print/{order}', [BillController::class, 'printBill'])->name('print');
    });

    // Inventory Routes
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('/reorder', [InventoryController::class, 'autoReorder'])->name('reorder');
        Route::get('/logs', [InventoryController::class, 'logs'])->name('logs');
        Route::patch('/update-stock/{product}', [InventoryController::class, 'updateStock'])->name('update.stock');
    });

    

    // Smart Alerts
    Route::get('/smart/alerts', function () {
        $alerts = [];

        // Check low stock
        $lowStock = \App\Models\Product::where('stock_quantity', '<', 5)->get();
        foreach ($lowStock as $product) {
            $alerts[] = "⚠️ {$product->name} is critically low ({$product->stock_quantity} left)";
        }

        // Check pending orders (older than 30 minutes)
        $pendingOrders = \App\Models\Order::where('status', 'pending')
            ->where('ordered_at', '<', now()->subMinutes(30))
            ->count();
        if ($pendingOrders > 0) {
            $alerts[] = "⏰ {$pendingOrders} orders pending for more than 30 minutes";
        }

        // Check reservations for today
        $todayReservations = \App\Models\Reservation::whereDate('reservation_time', today())
            ->where('status', 'pending')
            ->count();
        if ($todayReservations > 0) {
            $alerts[] = "📅 {$todayReservations} pending reservations for today";
        }

        return response()->json(['alerts' => $alerts]);
    })->name('smart.alerts');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::post('/mark-all-read', function () {
            \App\Models\Notification::where('is_read', false)->update(['is_read' => true]);
            return response()->json(['success' => true]);
        })->name('mark-all-read');
        
        Route::get('/count', function () {
            $count = \App\Models\Notification::where('is_read', false)->count();
            return response()->json(['count' => $count]);
        })->name('count');
    });

    // Customer Features Routes
    Route::prefix('tables')->name('tables.')->group(function () {
        Route::get('/first', function () {
            $table = \App\Models\Table::first();
            return response()->json($table ? ['id' => $table->id] : []);
        })->name('first');
        
        Route::post('/generate-qr-all', function () {
            $tables = \App\Models\Table::all();
            $firstId = null;
            foreach ($tables as $table) {
                if (!$firstId) $firstId = $table->id;
                // Generate QR logic here
            }
            return response()->json(['success' => true, 'first_table_id' => $firstId]);
        })->name('generate.qr.all');
    });
});

// ============================================
// AUTHENTICATION ROUTES
// ============================================
require __DIR__ . '/auth.php';