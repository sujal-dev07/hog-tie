<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders   = Order::count();
        $totalRevenue  = Order::where('status', 'paid')->sum('total');
        $pendingOrders = Order::where('status', 'pending')->count();

        $recentOrders = Order::with(['user' => function ($q) {
                            $q->withDefault(['name' => 'Deleted User']);
                        }])
                        ->latest()
                        ->take(5)
                        ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalRevenue',
            'pendingOrders',
            'recentOrders'
        ));
    }
}