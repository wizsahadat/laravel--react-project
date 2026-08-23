@php
    $cart = array_values(session('cart', []));
    $cartTotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
    $deliveryFee = $cartTotal >= 500 ? 0 : 50;
    $grandTotal = $cartTotal + $deliveryFee;
@endphp
<div id="cart-overlay" onclick="closeCart()" class="fixed inset-0 z-[70] bg-black/40 backdrop-blur-sm"></div>

<div id="cart-sidebar" class="fixed top-0 right-0 bottom-0 z-[71] w-full max-w-[400px] bg-white shadow-2xl flex flex-col">

    <div class="p-6 gradient-brand flex items-center justify-between">
        <div>
            <h2 class="font-syne font-extrabold text-white text-lg">🛒 Your Cart</h2>
            <p class="text-xs text-white/70 mt-1" id="cart-subtitle">
                {{ count($cart) }} item{{ count($cart) !== 1 ? 's' : '' }}
                @if($cartTotal >= 500) · 🎉 Free delivery! @else · ৳{{ 500 - $cartTotal }} more for free delivery @endif
            </p>
        </div>
        <button onclick="closeCart()" class="w-9 h-9 rounded-full bg-white/20 text-white flex items-center justify-center text-xl">×</button>
    </div>

    <div id="cart-items" class="flex-1 overflow-y-auto p-4">
        @forelse($cart as $item)
            <div class="flex items-center gap-3 py-3 border-b border-gray-100" data-cart-row="{{ $item['medicine_id'] }}">
                <div class="w-13 h-13 rounded-xl bg-mist flex items-center justify-center text-xl shrink-0 overflow-hidden" style="width:52px;height:52px;">
                    @if(!empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/default.png') }}'">
                    @else 💊 @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-syne font-bold text-sm truncate">{{ $item['name'] }}</div>
                    <div class="text-sm text-emerald font-semibold mt-0.5">৳{{ $item['price'] }} × {{ $item['qty'] }} = <strong>৳{{ $item['price'] * $item['qty'] }}</strong></div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button onclick="updateCartQty({{ $item['medicine_id'] }}, {{ $item['qty'] - 1 }})" class="w-7 h-7 rounded-lg bg-gray-100 font-bold">−</button>
                    <span class="font-syne font-bold text-sm w-5 text-center">{{ $item['qty'] }}</span>
                    <button onclick="updateCartQty({{ $item['medicine_id'] }}, {{ $item['qty'] + 1 }})" class="w-7 h-7 rounded-lg bg-emerald text-white font-bold">+</button>
                </div>
            </div>
        @empty
            <div class="h-full flex flex-col items-center justify-center gap-3 text-center">
                <div class="text-5xl opacity-30">🛒</div>
                <p class="font-syne font-semibold text-gray-500">Cart খালি</p>
                <p class="text-sm text-gray-400">ওষুধ যোগ করুন</p>
            </div>
        @endforelse
    </div>

    @if(count($cart) > 0)
        <div class="p-5 border-t border-gray-100 bg-gray-50">
            <div class="flex justify-between text-sm text-gray-500 mb-1"><span>Subtotal</span><span class="font-semibold">৳{{ $cartTotal }}</span></div>
            <div class="flex justify-between text-sm text-gray-500 mb-3"><span>Delivery</span><span class="font-semibold {{ $deliveryFee===0 ? 'text-emerald-dark' : '' }}">{{ $deliveryFee===0 ? '🎉 Free' : '৳'.$deliveryFee }}</span></div>
            <div class="flex justify-between items-center mb-4">
                <span class="font-syne font-bold text-gray-700">Total</span>
                <span class="font-syne font-black text-2xl gradient-text">৳{{ $grandTotal }}</span>
            </div>
            <a href="{{ url('/checkout') }}" class="block text-center w-full py-3.5 gradient-brand rounded-2xl font-syne font-extrabold text-white shadow-lg shadow-emerald/30 hover:-translate-y-0.5 transition-transform">
                🚀 Checkout করুন →
            </a>
        </div>
    @endif
</div>
