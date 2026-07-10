<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'orders_new'   => \App\Models\Order::where('status', 'new')->count(),
            'orders_total' => \App\Models\Order::count(),
            'products'     => \App\Models\Product::count(),
            'revenue'      => \App\Models\Order::whereNotIn('status', ['cancelled'])->sum('total_amount'),
        ];

        $recentOrders = \App\Models\Order::orderByDesc('created_at')->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
