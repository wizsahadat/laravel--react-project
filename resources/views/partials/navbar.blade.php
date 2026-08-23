@php
    $cart = session('cart', []);
    $cartCount = array_sum(array_column($cart, 'qty'));
    $current = request()->routeIs('home') ? 'home' : (request()->is('products*') ? 'products' : (request()->is('categories*') ? 'categories' : (request()->routeIs('ai.page') ? 'ai' : '')));
@endphp
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-lg border-b border-emerald/10 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center gap-4">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
            <div class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center text-xl shadow-md shadow-emerald/30">🌿</div>
            <div class="text-left leading-none">
                <div class="font-syne font-extrabold text-lg gradient-text">MediCare</div>
                <div class="text-[0.6rem] text-gray-400 tracking-widest font-semibold -mt-0.5">FOR BETTER HEALTH</div>
            </div>
        </a>

        {{-- Search --}}
        <form action="{{ url('/products') }}" method="GET" class="flex-1 max-w-lg hidden md:block">
            <div class="flex items-center gap-2 bg-mist border-2 border-emerald/20 focus-within:border-emerald rounded-full px-4">
                <span>🔍</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Generic name বা Brand নাম লিখুন..."
                       class="flex-1 border-none outline-none bg-transparent py-2.5 text-sm text-ink placeholder:text-gray-400">
            </div>
        </form>

        {{-- Actions & Hamburger Toggle --}}
        <div class="flex items-center gap-2 sm:gap-3 shrink-0 ml-auto">
            <a href="{{ route('ai.page') }}"
               class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-syne font-bold text-sm border-2 shrink-0 hover:-translate-y-0.5 transition-transform {{ $current==='ai' ? 'gradient-brand text-white border-transparent' : 'bg-emerald/[0.08] text-emerald border-emerald/30 hover:bg-emerald/[0.15]' }}">
                ✨ <span class="hidden sm:inline">AI Assistant</span>
            </a>

            <button onclick="openRxModal()" title="প্রেসক্রিপশন পাঠান"
                    class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-syne font-bold text-sm text-white shrink-0 hover:-translate-y-0.5 transition-transform"
                    style="background:linear-gradient(135deg,#6366f1,#4f46e5);box-shadow:0 4px 12px rgba(99,102,241,0.35);">
                📷 <span class="hidden sm:inline whitespace-nowrap">Rx পাঠান</span>
            </button>

            <button onclick="openCart()" class="relative gradient-brand rounded-xl px-4 py-2.5 flex items-center gap-2 font-syne font-bold text-sm text-white shadow-md shadow-emerald/30 hover:-translate-y-0.5 transition-transform">
                🛒
                <span id="cart-count-badge" class="{{ $cartCount > 0 ? '' : 'hidden' }} bg-rose-500 rounded-full w-5 h-5 flex items-center justify-center text-[0.7rem] font-extrabold">{{ $cartCount }}</span>
                <span class="hidden sm:inline">Cart</span>
            </button>

            <button onclick="openNavMenu()" aria-label="Toggle menu"
                    class="w-10 h-10 rounded-xl border-2 border-emerald/20 flex flex-col items-center justify-center gap-[5px] hover:bg-mist shrink-0">
                <span class="block w-5 h-[2px] bg-slate-800 rounded"></span>
                <span class="block w-5 h-[2px] bg-slate-800 rounded"></span>
                <span class="block w-5 h-[2px] bg-slate-800 rounded"></span>
            </button>
        </div>
    </div>
</nav>

{{-- Off-canvas nav sidebar --}}
<div id="nav-sidebar-overlay" class="nav-sidebar-overlay" onclick="closeNavMenu()"></div>
<aside id="nav-sidebar" class="nav-sidebar">
    <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-lg bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-lg">🌿</div>
            <span class="font-syne font-extrabold text-white text-lg">MediCare Menu</span>
        </div>
        <button onclick="closeNavMenu()" class="w-8 h-8 rounded-full bg-white/10 text-white flex items-center justify-center">×</button>
    </div>

    @auth
        <div class="mx-4 mt-4 bg-white/5 border border-white/10 rounded-xl p-4">
            <div class="text-white font-bold text-sm">👤 {{ auth()->user()->name }}</div>
            <div class="text-white/50 text-xs mt-0.5">{{ auth()->user()->email }}</div>
        </div>
    @endauth

    <div class="flex-1 overflow-y-auto py-4">
        <a href="{{ route('home') }}" class="nav-link {{ $current==='home' ? 'active' : '' }}">🏠 Home</a>
        <a href="{{ url('/products') }}" class="nav-link {{ $current==='products' ? 'active' : '' }}">💊 Products</a>
        <a href="{{ url('/categories') }}" class="nav-link {{ $current==='categories' ? 'active' : '' }}">📋 Categories</a>
        <a href="{{ route('ai.page') }}" class="nav-link {{ $current==='ai' ? 'active' : '' }}">✨ AI Assistant</a>
        <a href="#" onclick="closeNavMenu(); openRxModal(); return false;" class="nav-link">📷 Upload Rx</a>
    </div>

    <div class="p-4 border-t border-white/10">
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full py-3 rounded-xl border border-white/20 text-white font-syne font-bold text-sm hover:bg-white/10 transition-colors">Logout</button>
            </form>
        @else
            <button onclick="closeNavMenu(); openLoginModal();" class="w-full py-3 rounded-xl gradient-brand text-white font-syne font-bold text-sm shadow-lg">Login / Register</button>
        @endauth
    </div>
</aside>
