@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')

<h1 class="font-syne font-extrabold text-2xl mb-6">📊 Dashboard</h1>

<div class="grid gap-5 mb-8" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
    @foreach([
        ['label'=>'Total Medicines','value'=>$stats['total_medicines'],'icon'=>'💊','color'=>'#0d9f6e'],
        ['label'=>'Total Orders','value'=>$stats['total_orders'],'icon'=>'📦','color'=>'#8b5cf6'],
        ['label'=>'Total Users','value'=>$stats['total_users'],'icon'=>'👥','color'=>'#0ea5e9'],
        ['label'=>'Total Revenue','value'=>'৳'.number_format($stats['total_revenue'],2),'icon'=>'💰','color'=>'#f97316'],
        ['label'=>'Pending Orders','value'=>$stats['pending_orders'],'icon'=>'⏳','color'=>'#f43f5e'],
        ['label'=>'Low Stock','value'=>$stats['low_stock'],'icon'=>'⚠️','color'=>'#eab308'],
    ] as $card)
        <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid {{ $card['color'] }};">
            <div class="text-2xl mb-2">{{ $card['icon'] }}</div>
            <div class="font-syne font-extrabold text-2xl">{{ $card['value'] }}</div>
            <div class="text-sm text-gray-400 mt-1">{{ $card['label'] }}</div>
        </div>
    @endforeach
</div>

<div class="grid gap-6" style="grid-template-columns:1.4fr 1fr;">
    {{-- Recent orders --}}
    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">সাম্প্রতিক অর্ডার</h2>
        @forelse($recentOrders as $o)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <div>
                    <div class="font-semibold text-sm">#{{ $o->order_id }} — {{ $o->user->name ?? $o->name ?? 'Guest' }}</div>
                    <div class="text-xs text-gray-400">{{ optional($o->created_at)->format('d M, Y h:i A') }}</div>
                </div>
                <div class="text-right">
                    <div class="font-syne font-bold text-emerald">৳{{ number_format($o->total, 2) }}</div>
                    <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full"
                          style="background:{{ $o->status === 'pending' ? '#fef3c7' : ($o->status === 'cancelled' ? '#fee2e2' : '#d1fae5') }};">{{ $o->status }}</span>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-sm">কোনো অর্ডার নেই।</p>
        @endforelse
    </div>

    {{-- Top medicines --}}
    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">সর্বাধিক বিক্রিত</h2>
        @forelse($topMedicines as $m)
            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                <span class="text-sm font-semibold">{{ $m->name }}</span>
                <span class="font-syne font-bold text-emerald text-sm">{{ $m->sold }} sold</span>
            </div>
        @empty
            <p class="text-gray-400 text-sm">এখনো কোনো বিক্রি হয়নি।</p>
        @endforelse
    </div>
</div>

@endsection
