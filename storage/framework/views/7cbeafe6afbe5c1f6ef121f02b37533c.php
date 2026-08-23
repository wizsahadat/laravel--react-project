<?php
    $cart = array_values(session('cart', []));
    $cartTotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
    $deliveryFee = $cartTotal >= 500 ? 0 : 50;
    $grandTotal = $cartTotal + $deliveryFee;
?>
<div id="cart-overlay" onclick="closeCart()" class="fixed inset-0 z-[70] bg-black/40 backdrop-blur-sm"></div>

<div id="cart-sidebar" class="fixed top-0 right-0 bottom-0 z-[71] w-full max-w-[400px] bg-white shadow-2xl flex flex-col">

    <div class="p-6 gradient-brand flex items-center justify-between">
        <div>
            <h2 class="font-syne font-extrabold text-white text-lg">🛒 Your Cart</h2>
            <p class="text-xs text-white/70 mt-1" id="cart-subtitle">
                <?php echo e(count($cart)); ?> item<?php echo e(count($cart) !== 1 ? 's' : ''); ?>

                <?php if($cartTotal >= 500): ?> · 🎉 Free delivery! <?php else: ?> · ৳<?php echo e(500 - $cartTotal); ?> more for free delivery <?php endif; ?>
            </p>
        </div>
        <button onclick="closeCart()" class="w-9 h-9 rounded-full bg-white/20 text-white flex items-center justify-center text-xl">×</button>
    </div>

    <div id="cart-items" class="flex-1 overflow-y-auto p-4">
        <?php $__empty_1 = true; $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 py-3 border-b border-gray-100" data-cart-row="<?php echo e($item['medicine_id']); ?>">
                <div class="w-13 h-13 rounded-xl bg-mist flex items-center justify-center text-xl shrink-0 overflow-hidden" style="width:52px;height:52px;">
                    <?php if(!empty($item['image'])): ?>
                        <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['name']); ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?php echo e(asset('images/default.png')); ?>'">
                    <?php else: ?> 💊 <?php endif; ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-syne font-bold text-sm truncate"><?php echo e($item['name']); ?></div>
                    <div class="text-sm text-emerald font-semibold mt-0.5">৳<?php echo e($item['price']); ?> × <?php echo e($item['qty']); ?> = <strong>৳<?php echo e($item['price'] * $item['qty']); ?></strong></div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button onclick="updateCartQty(<?php echo e($item['medicine_id']); ?>, <?php echo e($item['qty'] - 1); ?>)" class="w-7 h-7 rounded-lg bg-gray-100 font-bold">−</button>
                    <span class="font-syne font-bold text-sm w-5 text-center"><?php echo e($item['qty']); ?></span>
                    <button onclick="updateCartQty(<?php echo e($item['medicine_id']); ?>, <?php echo e($item['qty'] + 1); ?>)" class="w-7 h-7 rounded-lg bg-emerald text-white font-bold">+</button>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="h-full flex flex-col items-center justify-center gap-3 text-center">
                <div class="text-5xl opacity-30">🛒</div>
                <p class="font-syne font-semibold text-gray-500">Cart খালি</p>
                <p class="text-sm text-gray-400">ওষুধ যোগ করুন</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if(count($cart) > 0): ?>
        <div class="p-5 border-t border-gray-100 bg-gray-50">
            <div class="flex justify-between text-sm text-gray-500 mb-1"><span>Subtotal</span><span class="font-semibold">৳<?php echo e($cartTotal); ?></span></div>
            <div class="flex justify-between text-sm text-gray-500 mb-3"><span>Delivery</span><span class="font-semibold <?php echo e($deliveryFee===0 ? 'text-emerald-dark' : ''); ?>"><?php echo e($deliveryFee===0 ? '🎉 Free' : '৳'.$deliveryFee); ?></span></div>
            <div class="flex justify-between items-center mb-4">
                <span class="font-syne font-bold text-gray-700">Total</span>
                <span class="font-syne font-black text-2xl gradient-text">৳<?php echo e($grandTotal); ?></span>
            </div>
            <a href="<?php echo e(url('/checkout')); ?>" class="block text-center w-full py-3.5 gradient-brand rounded-2xl font-syne font-extrabold text-white shadow-lg shadow-emerald/30 hover:-translate-y-0.5 transition-transform">
                🚀 Checkout করুন →
            </a>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH C:\Users\user\Downloads\medicare-merged\medicare-merged\resources\views/partials/cart-sidebar.blade.php ENDPATH**/ ?>