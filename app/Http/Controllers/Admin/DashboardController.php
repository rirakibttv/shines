<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\StoreSetting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::query()->count(),
            'activeProductCount' => Product::query()->where('is_active', true)->count(),
            'lowStockCount' => Product::query()->where('is_active', true)->where('stock', '<=', (int) StoreSetting::valueFor('low_stock_threshold'))->count(),
            'pendingOrderCount' => Order::query()->where('status', 'pending')->count(),
            'orderCount' => Order::query()->count(),
            'revenue' => Order::query()->where('status', '!=', 'cancelled')->sum('total'),
            'publishedPostCount' => Post::query()->published()->count(),
            'draftPostCount' => Post::query()->where('status', 'draft')->count(),
            'recentOrders' => Order::query()->with('payment')->latest()->limit(8)->get(),
        ]);
    }
}
