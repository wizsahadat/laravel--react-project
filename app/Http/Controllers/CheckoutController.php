<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = array_values(session('cart', []));

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'msg' => 'অর্ডার দিতে হলে আগে login করতে হবে।'], 401);
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'address' => 'required|string',
            'notes' => 'nullable|string',
            'payment' => 'required|in:cod,bkash,nagad',
        ], [
            'phone.regex' => '01X-XXXXXXXX ফরম্যাটে দিন',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return response()->json(['success' => false, 'msg' => 'কার্ট খালি।'], 422);
        }

        $total = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $cart));
        $deliveryFee = $total >= 500 ? 0 : 50;
        $grandTotal = $total + $deliveryFee;

        $order = DB::transaction(function () use ($data, $cart, $grandTotal) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'name' => $data['name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'delivery_address' => $data['address'],
                'notes' => $data['notes'] ?? null,
                'payment' => $data['payment'],
                'payment_method' => $data['payment'],
                'total' => $grandTotal,
                'total_amount' => $grandTotal,
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'medicine_id' => $item['medicine_id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'qty' => $item['qty'],
                    'quantity' => $item['qty'],
                    'unit_price' => $item['price'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return response()->json([
            'success' => true,
            'order_id' => $order->order_id,
            'msg' => "অর্ডার #{$order->order_id} সফলভাবে দেওয়া হয়েছে!",
        ]);
    }
}
