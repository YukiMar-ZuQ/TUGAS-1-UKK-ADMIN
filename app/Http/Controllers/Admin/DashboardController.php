<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $timezone = 'Asia/Makassar';
        $validStatuses = ['paid', 'PAID', 'done', 'DONE', 'success_delivered', 'SUCCESS_DELIVERED'];

        // Ambil Statistik Utama saja
        $stats = [
            'total_revenue' => Order::whereIn('status', $validStatuses)->sum('total_price'),
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'total_products' => Product::count(),
            'low_stock' => ProductVariant::where('stock', '<=', 5)->count(),
            'new_users_today' => User::whereDate('created_at', Carbon::today($timezone))->count(),
            'processing_orders' => Order::where('status', 'pending')->count()
        ];

        // Ambil aktivitas terbaru dengan limit yang lebih banyak (10 item) karena tanpa grafik
        $recentOrders = Order::with('user')->latest()->take(10)->get();

        return view('admin.dashboard.index', compact('stats', 'recentOrders'));
    }
}
