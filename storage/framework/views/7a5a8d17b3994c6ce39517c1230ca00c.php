<?php $cart = session('cart', []); $cartCount = array_sum(array_column($cart, 'qty')); ?>
<nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-lg border-b border-emerald/10 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center gap-4">

        
        <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 shrink-0">
            <div class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center text-xl shadow-md shadow-emerald/30">🌿</div>
            <div class="text-left leading-none">
                <div class="font-syne font-extrabold text-lg gradient-text">MediCare</div>
                <div class="text-[0.6rem] text-gray-400 tracking-widest font-semibold -mt-0.5">FOR BETTER HEALTH</div>
            </div>
        </a>

        
        <form action="<?php echo e(route('products.index')); ?>" method="GET" class="flex-1 max-w-lg hidden md:block">
            <div class="flex items-center gap-2 bg-mist border-2 border-emerald/20 focus-within:border-emerald rounded-full px-4">
                <span>🔍</span>
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Generic name বা Brand নাম লিখুন..."
                       class="flex-1 border-none outline-none bg-transparent py-2.5 text-sm text-ink placeholder:text-gray-400">
            </div>
        </form>

        
        <div class="hidden lg:flex items-center gap-1 shrink-0">
            <?php $current = request()->routeIs('home') ? 'home' : (request()->routeIs('products.index') ? 'products' : (request()->routeIs('categories.index') ? 'categories' : (request()->routeIs('ai.page') ? 'ai' : ''))); ?>
            <a href="<?php echo e(route('home')); ?>" class="px-4 py-2 rounded-lg font-syne font-semibold text-sm <?php echo e($current==='home' ? 'bg-emerald/10 text-emerald' : 'text-gray-600 hover:bg-mist'); ?>">Home</a>
            <a href="<?php echo e(route('products.index')); ?>" class="px-4 py-2 rounded-lg font-syne font-semibold text-sm <?php echo e($current==='products' ? 'bg-emerald/10 text-emerald' : 'text-gray-600 hover:bg-mist'); ?>">Products</a>
            <a href="<?php echo e(route('categories.index')); ?>" class="px-4 py-2 rounded-lg font-syne font-semibold text-sm <?php echo e($current==='categories' ? 'bg-emerald/10 text-emerald' : 'text-gray-600 hover:bg-mist'); ?>">Categories</a>
            <a href="<?php echo e(route('ai.page')); ?>" class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg font-syne font-bold text-sm border-[1.5px] <?php echo e($current==='ai' ? 'gradient-brand text-white border-transparent' : 'bg-emerald/[0.08] text-emerald border-emerald/30 hover:bg-emerald/[0.15]'); ?>">
                <span class="text-sm">✨</span> AI Assistant
            </a>
        </div>

        
        <div class="flex items-center gap-2 sm:gap-3 shrink-0 ml-auto">
            <button onclick="openRxModal()" title="প্রেসক্রিপশন পাঠান"
                    class="hidden sm:flex items-center gap-1.5 px-3.5 py-2 rounded-xl font-syne font-bold text-sm text-white shrink-0 hover:-translate-y-0.5 transition-transform"
                    style="background:linear-gradient(135deg,#6366f1,#4f46e5);box-shadow:0 4px 12px rgba(99,102,241,0.35);">
                📷 <span class="whitespace-nowrap">Rx পাঠান</span>
            </button>

            <?php if(auth()->guard()->check()): ?>
                <div class="hidden sm:flex items-center gap-2">
                    <div class="bg-emerald-light border border-emerald/20 rounded-lg px-3 py-1.5 font-syne font-bold text-xs text-emerald-dark">
                        👤 <?php echo e(explode(' ', auth()->user()->name)[0]); ?>

                    </div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button class="border border-red-200 rounded-lg px-3 py-1.5 text-xs font-semibold text-red-500 hover:bg-red-50">Logout</button>
                    </form>
                </div>
            <?php else: ?>
                <button onclick="openLoginModal()" class="border-2 border-emerald/30 rounded-lg px-4 py-2 font-syne font-bold text-sm text-emerald hover:bg-emerald/5">Login</button>
            <?php endif; ?>

            <button onclick="openCart()" class="relative gradient-brand rounded-xl px-4 py-2.5 flex items-center gap-2 font-syne font-bold text-sm text-white shadow-md shadow-emerald/30 hover:-translate-y-0.5 transition-transform">
                🛒
                <span id="cart-count-badge" class="<?php echo e($cartCount > 0 ? '' : 'hidden'); ?> bg-rose-500 rounded-full w-5 h-5 flex items-center justify-center text-[0.7rem] font-extrabold"><?php echo e($cartCount); ?></span>
                <span class="hidden sm:inline">Cart</span>
            </button>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/partials/navbar.blade.php ENDPATH**/ ?>