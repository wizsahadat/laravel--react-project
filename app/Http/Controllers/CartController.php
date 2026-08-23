<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** Get current cart array from session */
    protected function cart(): array
    {
        return session('cart', []);
    }

    protected function respond(Request $request, array $cart, string $msg = '')
    {
        session(['cart' => $cart]);
        $count = array_sum(array_column($cart, 'qty'));

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'cart' => array_values($cart),
                'count' => $count,
                'msg' => $msg,
            ]);
        }

        return back()->with('success', $msg ?: 'Cart updated');
    }

    public function add(Request $request)
    {
        $request->validate(['medicine_id' => 'required|integer']);
        $id = (int) $request->input('medicine_id');
        $qty = max(1, (int) $request->input('qty', 1));

        $medicine = Medicine::find($id);
        if (!$medicine) {
            return response()->json(['success' => false, 'msg' => 'Medicine পাওয়া যায়নি।'], 404);
        }

        $cart = $this->cart();
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $qty;
        } else {
            $cart[$id] = [
                'medicine_id' => $id,
                'name' => $medicine->name,
                'price' => (float) $medicine->price,
                'qty' => $qty,
                'image' => $medicine->image_url,
            ];
        }

        return $this->respond($request, $cart, "{$medicine->name} কার্টে যোগ হয়েছে।");
    }

    public function update(Request $request)
    {
        $id = (int) $request->input('medicine_id');
        $qty = (int) $request->input('qty', 0);

        $cart = $this->cart();
        if ($qty <= 0) {
            unset($cart[$id]);
        } elseif (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
        }

        return $this->respond($request, $cart);
    }

    public function remove(Request $request)
    {
        $id = (int) $request->input('medicine_id');
        $cart = $this->cart();
        unset($cart[$id]);

        return $this->respond($request, $cart, 'আইটেম সরানো হয়েছে।');
    }

    public function clear(Request $request)
    {
        return $this->respond($request, []);
    }
}
