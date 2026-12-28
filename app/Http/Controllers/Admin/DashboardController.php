<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())
            ->where('status', '!=', 'cancelled')
            ->sum('total_price');
        $menuCount = Menu::count();
        $latestOrders = Order::with('items.menu')->latest()->take(8)->get();
        $pendingCount = Order::where('status', 'pending')->count();
        $cookingCount = Order::where('status', 'cooking')->count();
        $readyCount = Order::where('status', 'ready')->count();

        return Inertia::render('Admin/Dashboard', compact('todayOrders', 'todayRevenue', 'menuCount', 'latestOrders', 'pendingCount', 'cookingCount', 'readyCount'));
    }
}
