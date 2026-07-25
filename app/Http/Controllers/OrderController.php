<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }
        $total = collect($cart)->sum('total_price');
        return view('checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Корзина пуста');
        }

        $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|max:20',
            'email'      => 'nullable|email|max:255',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after_or_equal:start_date',
            'comment'    => 'nullable|string|max:1000',
            'consent'    => 'accepted',
        ], [
            'name.required'       => 'Укажите ваше имя',
            'phone.required'      => 'Укажите телефон',
            'start_date.required' => 'Укажите дату начала аренды',
            'start_date.after_or_equal' => 'Дата начала не может быть в прошлом',
            'end_date.required'   => 'Укажите дату окончания аренды',
            'end_date.after_or_equal' => 'Дата окончания должна быть не раньше даты начала',
            'consent.accepted'    => 'Нужно согласие с условиями и обработкой персональных данных',
        ]);

        $total = collect($cart)->sum('total_price');

        $order = DB::transaction(function () use ($request, $cart, $total) {
            $order = Order::create([
                'name'         => $request->name,
                'phone'        => $request->phone,
                'email'        => $request->email,
                'start_date'   => $request->start_date,
                'end_date'     => $request->end_date,
                'comment'      => $request->comment,
                'total_amount' => $total,
                'status'       => 'new',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'      => $order->id,
                    'product_id'    => $item['product_id'],
                    'product_name'  => $item['product_name'],
                    'product_image' => $item['product_image'],
                    'quantity'      => $item['quantity'],
                    'period'        => $item['period'],
                    'period_label'  => $item['period_label'],
                    'price_per_unit'=> $item['price_per_unit'],
                    'total_price'   => $item['total_price'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('order.success', $order->order_number);
    }

    public function success(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        return view('order-success', compact('order'));
    }
}
