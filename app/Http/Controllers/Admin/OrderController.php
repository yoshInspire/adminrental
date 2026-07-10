<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\Order::with('items')->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->paginate(20);
        $statuses = \App\Models\Order::STATUSES;

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(\App\Models\Order $order)
    {
        $order->load('items');
        $statuses = \App\Models\Order::STATUSES;
        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(Request $request, \App\Models\Order $order)
    {
        $request->validate(['status' => 'required|in:new,processing,confirmed,completed,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Статус обновлён');
    }
}
