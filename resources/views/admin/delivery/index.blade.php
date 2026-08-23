@extends('admin.layout')
@section('title', 'Delivery')
@section('content')

<h1 class="font-syne font-extrabold text-2xl mb-6">🚚 Delivery</h1>

<div class="grid gap-6" style="grid-template-columns:1.3fr 1fr;">

    {{-- Delivery men list + add form --}}
    <div>
        <div class="bg-white rounded-2xl border-2 overflow-hidden mb-6" style="border-color:rgba(13,159,110,0.08);">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                        <th class="p-4">Name</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Area</th>
                        <th class="p-4">Orders</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveryMen as $d)
                        <tr class="border-b border-gray-50 hover:bg-mist/50">
                            <td class="p-4 font-semibold">{{ $d->name }}</td>
                            <td class="p-4 text-gray-500">{{ $d->phone }}</td>
                            <td class="p-4 text-gray-500">{{ $d->area }}</td>
                            <td class="p-4 font-bold text-emerald">{{ $d->orders_count }}</td>
                            <td class="p-4">
                                <form action="{{ route('admin.delivery.update', $d->delivery_man_id) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="name" value="{{ $d->name }}">
                                    <input type="hidden" name="phone" value="{{ $d->phone }}">
                                    <input type="hidden" name="email" value="{{ $d->email }}">
                                    <input type="hidden" name="vehicle" value="{{ $d->vehicle }}">
                                    <input type="hidden" name="area" value="{{ $d->area }}">
                                    <select name="status" onchange="this.form.submit()" class="text-xs font-bold uppercase px-2 py-1 rounded-full border-0 outline-none cursor-pointer"
                                            style="background:{{ $d->status === 'active' ? '#d1fae5' : '#fee2e2' }};">
                                        <option value="active" {{ $d->status === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $d->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </form>
                            </td>
                            <td class="p-4">
                                <form action="{{ route('admin.delivery.destroy', $d->delivery_man_id) }}" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-500 font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">এখনো কোনো ডেলিভারি ম্যান যোগ করা হয়নি।</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
            <h2 class="font-syne font-bold text-lg mb-4">➕ নতুন ডেলিভারি ম্যান যোগ করুন</h2>
            <form action="{{ route('admin.delivery.store') }}" method="POST" class="grid gap-4" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
                @csrf
                <input type="text" name="name" placeholder="নাম *" required class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="text" name="phone" placeholder="ফোন নম্বর *" required class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="email" name="email" placeholder="ইমেইল" class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="text" name="vehicle" placeholder="যানবাহন (Bike/Cycle)" class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="text" name="area" placeholder="এলাকা" class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <button class="gradient-brand rounded-xl px-4 py-2.5 font-syne font-bold text-sm text-white">যোগ করুন</button>
            </form>
        </div>
    </div>

    {{-- Unassigned orders --}}
    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">📦 Assign করা বাকি অর্ডার</h2>
        @forelse($unassignedOrders as $o)
            <div class="border-b border-gray-100 last:border-0 py-3">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-semibold text-sm">#{{ $o->order_id }} — {{ $o->name ?: 'Guest' }}</span>
                    <span class="font-syne font-bold text-emerald text-sm">৳{{ number_format($o->total, 2) }}</span>
                </div>
                <div class="text-xs text-gray-400 mb-2">{{ $o->address ?: $o->delivery_address }}</div>
                <form action="{{ route('admin.delivery.assign', $o->order_id) }}" method="POST" class="flex gap-2">
                    @csrf
                    <select name="delivery_man_id" required class="flex-1 border-2 border-gray-200 rounded-lg px-2.5 py-1.5 text-xs outline-none focus:border-emerald">
                        <option value="">— ডেলিভারি ম্যান বেছে নিন —</option>
                        @foreach($deliveryMen->where('status', 'active') as $d)
                            <option value="{{ $d->delivery_man_id }}">{{ $d->name }} ({{ $d->area }})</option>
                        @endforeach
                    </select>
                    <button class="gradient-brand rounded-lg px-3 py-1.5 font-syne font-bold text-xs text-white shrink-0">Assign</button>
                </form>
            </div>
        @empty
            <p class="text-gray-400 text-sm">সব অর্ডার assign করা আছে।</p>
        @endforelse
    </div>
</div>

@endsection
