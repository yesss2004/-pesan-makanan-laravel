<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderManageController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $orders = Order::with('items.menu')
            ->when($q, fn($query) => $query->where(function ($sub) use ($q) {
                $sub->where('order_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%");
            }))
            ->latest()
            ->get();
        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => ['q' => $q],
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,cooking,ready,completed,cancelled',
        ]);
        $order->update(['status' => $request->status]);
        return back()->with('success', "Status {$order->order_code} diperbarui.");
    }
}
