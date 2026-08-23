<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicine;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    
    public function dashboard()
    {
        $stats = [
            'total_medicines' => Medicine::count(),
            'total_orders' => Order::count(),
            'total_users' => User::count(),
            'total_revenue' => Order::where('status', '!=', 'cancelled')->sum('total'),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'low_stock' => Medicine::where('stock', '<', 10)->count(),
        ];

        $recentOrders = Order::with('user')->orderByDesc('created_at')->limit(5)->get();

        $topMedicines = DB::table('order_items')
            ->join('medicines', 'order_items.medicine_id', '=', 'medicines.medicine_id')
            ->select('medicines.name', DB::raw('SUM(order_items.qty) as sold'))
            ->groupBy('order_items.medicine_id', 'medicines.name')
            ->orderByDesc('sold')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topMedicines'));
    }

    
    public function medicinesIndex(Request $request)
    {
        $search = trim($request->input('q', ''));

        $medicines = Medicine::with('category')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('generic_name', 'like', "%{$search}%"))
            ->orderByDesc('medicine_id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.medicines.index', compact('medicines', 'search'));
    }

    public function medicineCreate()
    {
        $categories = Category::orderBy('name')->get();
        $medicine = new Medicine();

        return view('admin.medicines.form', compact('categories', 'medicine'));
    }

    public function medicineStore(Request $request)
    {
        $data = $this->validateMedicine($request);

        $medicine = Medicine::create($data + ['created_at' => now()]);

        if ($request->hasFile('image')) {
            $this->storeMedicineImage($request, $medicine);
        }

        return redirect()->route('admin.medicines.index')->with('success', "{$medicine->name} যোগ হয়েছে!");
    }

    public function medicineEdit(int $id)
    {
        $medicine = Medicine::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('admin.medicines.form', compact('medicine', 'categories'));
    }

    public function medicineUpdate(Request $request, int $id)
    {
        $medicine = Medicine::findOrFail($id);
        $data = $this->validateMedicine($request);

        $medicine->update($data);

        if ($request->hasFile('image')) {
            $this->storeMedicineImage($request, $medicine);
        }

        return redirect()->route('admin.medicines.index')->with('success', "{$medicine->name} আপডেট হয়েছে!");
    }

    public function medicineDestroy(int $id)
    {
        $medicine = Medicine::findOrFail($id);
        $name = $medicine->name;

        try {
            $medicine->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "❌ {$name} মুছে ফেলা যায়নি — এই ওষুধ দিয়ে আগে অর্ডার হয়ে গেছে, তাই অর্ডার হিস্ট্রি ঠিক রাখতে এটা মুছে ফেলা যাচ্ছে না। বদলে এর Stock 0 করে দিতে পারেন।");
        }

        return back()->with('success', "{$name} মুছে ফেলা হয়েছে।");
    }

    protected function validateMedicine(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:150',
            'generic_name' => 'nullable|string|max:150',
            'company' => 'nullable|string|max:100',
            'drug_class' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'type' => 'required|in:OTC,Prescription',
            'category_id' => 'nullable|exists:categories,category_id',
            'dosage_form' => 'nullable|string|max:60',
            'strength' => 'nullable|string|max:60',
            'description' => 'nullable|string',
            'indications' => 'nullable|string',
            'dosage' => 'nullable|string',
            'side_effects' => 'nullable|string',
            'contraindications' => 'nullable|string',
        ]);
    }

    protected function storeMedicineImage(Request $request, Medicine $medicine): void
    {
        $request->validate([
            'image' => 'image|mimes:jpg,jpeg,png,webp,gif|max:5120',
        ]);

        $file = $request->file('image');
        $filename = 'med_'.$medicine->medicine_id.'_'.time().'.'.$file->getClientOriginalExtension();

        
        foreach (glob(public_path('images/assets/images/med_'.$medicine->medicine_id.'_*')) as $old) {
            @unlink($old);
        }

        $file->move(public_path('images/assets/images'), $filename);

        $medicine->update(['image' => 'assets/images/'.$filename]);
    }

   
    public function ordersIndex(Request $request)
    {
        $status = $request->input('status', '');

        $orders = Order::with('user')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function orderShow(int $id)
    {
        $order = Order::with(['items', 'user'])->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    public function orderUpdateStatus(Request $request, int $id)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $data['status']]);

        return back()->with('success', "অর্ডার #{$order->order_id} এর status আপডেট হয়েছে।");
    }

   
    public function usersIndex(Request $request)
    {
        $search = trim($request->input('q', ''));

        $users = User::when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%"))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function userDestroy(int $id)
    {
        $user = User::where('user_id', $id)->where('role', '!=', 'admin')->first();

        if (!$user) {
            return back()->with('error', 'এই ইউজার মুছে ফেলা যাবে না।');
        }

        $name = $user->name;

        try {
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "❌ {$name} কে মুছে ফেলা যায়নি — তার নামে আগে অর্ডার আছে, তাই অর্ডার হিস্ট্রি ঠিক রাখতে এটা মুছে ফেলা যাচ্ছে না।");
        }

        return back()->with('success', "{$name} মুছে ফেলা হয়েছে।");
    }

    
    public function inventory(Request $request)
    {
        $search = trim($request->input('q', ''));
        $filter = $request->input('filter', 'all');

        $items = Medicine::with('category')
            ->when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('generic_name', 'like', "%{$search}%"))
            ->when($filter === 'low', fn ($q) => $q->where('stock', '>', 0)->where('stock', '<', 15))
            ->when($filter === 'out', fn ($q) => $q->where('stock', 0))
            ->orderBy('stock')
            ->orderBy('name')
            ->get();

        $totalValue = Medicine::selectRaw('COALESCE(SUM(stock * price), 0) as v')->value('v');
        $outCount = Medicine::where('stock', 0)->count();
        $lowCount = Medicine::where('stock', '>', 0)->where('stock', '<', 15)->count();
        $totalCount = Medicine::count();

        return view('admin.inventory.index', compact('items', 'search', 'filter', 'totalValue', 'outCount', 'lowCount', 'totalCount'));
    }
}
