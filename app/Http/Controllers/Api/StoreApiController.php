<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoreApiController extends Controller
{
    public function home()
    {
        $categories = Category::orderBy('category_id')->get();
        $featured = Medicine::where('is_featured', 1)->orderBy('name')->limit(8)->get();

        return response()->json([
            'categories' => $categories,
            'featured' => $featured,
        ]);
    }

    public function categories()
    {
        return response()->json([
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function products(Request $request)
    {
        $query = Medicine::query();

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            });
        }

        if ($category = $request->input('category')) {
            $query->where('category_id', $category);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type === 'Prescription' ? 'Prescription' : 'OTC');
        }

        switch ($request->input('sort', 'name')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $medicines = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return response()->json([
            'medicines' => $medicines,
            'categories' => $categories,
        ]);
    }

    public function cart(Request $request)
    {
        $cart = array_values(session('cart', []));
        $total = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $cart));
        $deliveryFee = $total >= 500 ? 0 : 50;

        return response()->json([
            'cart' => $cart,
            'total' => $total,
            'delivery_fee' => $deliveryFee,
            'grand_total' => $total + $deliveryFee,
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'authenticated' => Auth::check(),
            'user' => Auth::check() ? Auth::user()->only(['name', 'email', 'role']) : null,
        ]);
    }
}
