@extends('admin.layout')
@section('title', 'Orders')
@section('content')

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">📦 Orders</h1>
        <p class="text-gray-400 text-sm mt-1">মোট {{ $orders->total() }}টি অর্ডার</p>
    </div>
    <form method="GET" class="flex gap-2">
        <select name="status" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald">
            <option value="">সব Status</option>
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">Order #</th>
                <th class="p-4">Customer</th>
                <th class="p-4">Phone</th>
                <th class="p-4">Total</th>
                <th class="p-4">Payment</th>
                <th class="p-4">Status</th>
                <th class="p-4">Date</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 font-semibold">#{{ $o->order_id }}</td>
                    <td class="p-4">{{ $o->name ?: ($o->user->name ?? 'Guest') }}</td>
                    <td class="p-4 text-gray-500">{{ $o->phone }}</td>
                    <td class="p-4 font-bold">৳{{ number_format($o->total, 2) }}</td>
                    <td class="p-4 uppercase text-xs text-gray-500">{{ $o->payment }}</td>
                    <td class="p-4">
                        <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full"
                              style="background:{{ $o->status === 'pending' ? '#fef3c7' : ($o->status === 'cancelled' ? '#fee2e2' : '#d1fae5') }};">{{ $o->status }}</span>
                    </td>
                    <td class="p-4 text-gray-400 text-xs">{{ optional($o->created_at)->format('d M, Y') }}</td>
                    <td class="p-4">
                        <a href="{{ route('admin.orders.show', $o->order_id) }}" class="text-emerald font-semibold hover:underline">Details</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-8 text-center text-gray-400">কোনো অর্ডার নেই।</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $orders->links() }}</div>

@endsection
