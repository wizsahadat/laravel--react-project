<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryMan;
use App\Models\Order;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveryMen = DeliveryMan::withCount('orders')->orderBy('name')->get();

        $unassignedOrders = Order::whereNull('delivery_man_id')
            ->whereIn('status', ['pending', 'processing'])
            ->orderByDesc('created_at')
            ->get();

        return view('admin.delivery.index', compact('deliveryMen', 'unassignedOrders'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'vehicle' => 'nullable|string|max:60',
            'area' => 'nullable|string|max:150',
        ]);

        DeliveryMan::create($data + ['status' => 'active', 'created_at' => now()]);

        return back()->with('success', "{$data['name']} কে ডেলিভারি ম্যান হিসেবে যোগ করা হয়েছে।");
    }

    public function update(Request $request, int $id)
    {
        $deliveryMan = DeliveryMan::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150',
            'vehicle' => 'nullable|string|max:60',
            'area' => 'nullable|string|max:150',
            'status' => 'required|in:active,inactive',
        ]);

        $deliveryMan->update($data);

        return back()->with('success', "{$deliveryMan->name} এর তথ্য আপডেট হয়েছে।");
    }

    public function destroy(int $id)
    {
        $deliveryMan = DeliveryMan::findOrFail($id);
        $name = $deliveryMan->name;

        try {
            $deliveryMan->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "❌ {$name} কে মুছে ফেলা যায়নি — তার নামে অর্ডার assign করা আছে।");
        }

        return back()->with('success', "{$name} কে মুছে ফেলা হয়েছে।");
    }

    public function assign(Request $request, int $orderId)
    {
        $data = $request->validate([
            'delivery_man_id' => 'required|exists:delivery_men,delivery_man_id',
        ]);

        $order = Order::findOrFail($orderId);
        $order->update([
            'delivery_man_id' => $data['delivery_man_id'],
            'delivery_status' => 'assigned',
        ]);

        return back()->with('success', "অর্ডার #{$order->order_id} একজন ডেলিভারি ম্যানকে assign করা হয়েছে।");
    }
}
