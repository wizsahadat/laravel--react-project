@extends('admin.layout')
@section('title', 'Order #'.$order->order_id)
@section('content')

<a href="{{ route('admin.orders.index') }}" class="text-sm text-gray-400 hover:text-emerald mb-4 inline-block">← সব অর্ডার</a>

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <h1 class="font-syne font-extrabold text-2xl">📦 Order #{{ $order->order_id }}</h1>
    <form action="{{ route('admin.orders.status', $order->order_id) }}" method="POST" class="flex gap-2">
        @csrf
        <select name="status" class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald">
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
        <button class="gradient-brand rounded-xl px-5 py-2.5 font-syne font-bold text-sm text-white">Update Status</button>
    </form>
</div>

<div class="grid gap-6" style="grid-template-columns:1.4fr 1fr;">
    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">Items</h2>
        @foreach($order->items as $item)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div>
                    <div class="font-semibold text-sm">{{ $item->name }}</div>
                    <div class="text-xs text-gray-400">৳{{ number_format($item->price, 2) }} × {{ $item->qty }}</div>
                </div>
                <div class="font-syne font-bold text-emerald">৳{{ number_format($item->price * $item->qty, 2) }}</div>
            </div>
        @endforeach
        <div class="flex justify-between items-center pt-4 mt-2 border-t border-gray-100">
            <span class="font-syne font-bold">Total</span>
            <span class="font-syne font-extrabold text-xl gradient-text">৳{{ number_format($order->total, 2) }}</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">Customer & Delivery</h2>
        <div class="space-y-3 text-sm">
            <div><span class="text-gray-400">Name:</span> <span class="font-semibold">{{ $order->name ?: ($order->user->name ?? '—') }}</span></div>
            <div><span class="text-gray-400">Phone:</span> <span class="font-semibold">{{ $order->phone }}</span></div>
            <div><span class="text-gray-400">Email:</span> <span class="font-semibold">{{ $order->user->email ?? '—' }}</span></div>
            <div><span class="text-gray-400">Address:</span> <span class="font-semibold">{{ $order->address ?: $order->delivery_address }}</span></div>
            <div><span class="text-gray-400">Payment:</span> <span class="font-semibold uppercase">{{ $order->payment }}</span></div>
            @if($order->notes)
                <div><span class="text-gray-400">Notes:</span> <span class="font-semibold">{{ $order->notes }}</span></div>
            @endif
            <div><span class="text-gray-400">Ordered:</span> <span class="font-semibold">{{ optional($order->created_at)->format('d M, Y h:i A') }}</span></div>
        </div>
    </div>
</div>

@endsection
