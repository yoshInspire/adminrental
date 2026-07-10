<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum('total_price');
        return view('cart', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'period'     => 'required|in:day,days_2_3,week,month',
            'quantity'   => 'required|integer|min:1|max:999',
        ]);

        $product = Product::with('prices')->findOrFail($request->product_id);
        $priceObj = $product->getPriceForPeriod($request->period);

        if (!$priceObj) {
            return response()->json(['error' => 'Тариф не найден'], 422);
        }

        $cart = session('cart', []);
        $key = $product->id . '_' . $request->period;

        $cart[$key] = [
            'product_id'    => $product->id,
            'product_name'  => $product->name,
            'product_image' => $product->main_image,
            'period'        => $request->period,
            'period_label'  => $priceObj->period_label,
            'quantity'      => $request->quantity,
            'price_per_unit'=> $priceObj->price,
            'total_price'   => round($priceObj->price * $request->quantity, 2),
        ];

        session(['cart' => $cart]);

        $cartCount = collect($cart)->sum('quantity');

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'cart_count' => $cartCount]);
        }

        return back()->with('success', 'Товар добавлен в корзину');
    }

    public function update(Request $request, string $key)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:999',
            'period'   => 'sometimes|in:day,days_2_3,week,month',
        ]);

        $cart = session('cart', []);

        if (!isset($cart[$key])) {
            return back()->with('error', 'Позиция не найдена');
        }

        $item = $cart[$key];

        if ($request->filled('period') && $request->period !== $item['period']) {
            $product = Product::with('prices')->find($item['product_id']);
            $priceObj = $product?->getPriceForPeriod($request->period);
            if ($priceObj) {
                unset($cart[$key]);
                $newKey = $item['product_id'] . '_' . $request->period;
                $cart[$newKey] = array_merge($item, [
                    'period'        => $request->period,
                    'period_label'  => $priceObj->period_label,
                    'quantity'      => $request->quantity,
                    'price_per_unit'=> $priceObj->price,
                    'total_price'   => round($priceObj->price * $request->quantity, 2),
                ]);
                session(['cart' => $cart]);
                return back();
            }
        }

        $cart[$key]['quantity']    = $request->quantity;
        $cart[$key]['total_price'] = round($cart[$key]['price_per_unit'] * $request->quantity, 2);
        session(['cart' => $cart]);

        return back();
    }

    public function remove(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);
        return back()->with('success', 'Позиция удалена');
    }

    public function clear()
    {
        session()->forget('cart');
        return back();
    }

    public function getPrice(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'period'     => 'required|in:day,days_2_3,week,month',
        ]);

        $product  = Product::with('prices')->findOrFail($request->product_id);
        $priceObj = $product->getPriceForPeriod($request->period);

        if (!$priceObj) {
            return response()->json(['error' => 'Тариф не найден'], 404);
        }

        return response()->json([
            'price'        => $priceObj->price,
            'period_label' => $priceObj->period_label,
            'formatted'    => number_format($priceObj->price, 0, '.', ' ') . ' ₽',
        ]);
    }
}
