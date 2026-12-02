<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'categories' => Category::count(),
            'products' => Product::count(),
            'customers' => Customer::count(),
            'orders' => Order::count(),
            'revenue' => Order::whereIn('status', ['paid', 'shipped', 'completed'])->sum('total_price'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ];

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock', 'asc')
            ->get();

        $recentOrders = Order::with(['customer', 'items'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'lowStockProducts', 'recentOrders'));
    }
}