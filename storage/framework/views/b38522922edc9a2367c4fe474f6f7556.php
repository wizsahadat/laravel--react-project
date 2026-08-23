<?php $__env->startSection('title', 'Checkout — MediCare Pharmacy'); ?>

<?php
$total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
$deliveryFee = $total >= 500 ? 0 : 50;
$grandTotal = $total + $deliveryFee;
?>

<?php $__env->startSection('content'); ?>


<div id="checkout-success" class="hidden min-h-[80vh] flex items-center justify-center px-4 py-8">
    <div class="text-center max-w-md">
        <div class="w-24 h-24 rounded-full gradient-brand flex items-center justify-center text-5xl mx-auto mb-6" style="box-shadow:0 12px 32px rgba(13,159,110,0.4);">✅</div>
        <h2 class="font-syne font-extrabold text-2xl mb-2">অর্ডার সফল!</h2>
        <div class="bg-emerald-light border border-emerald/30 rounded-2xl px-5 py-4 mb-6">
            <div id="success-order-id" class="font-syne font-extrabold text-lg text-emerald-dark"></div>
            <div id="success-msg" class="text-gray-600 text-sm mt-1"></div>
        </div>
        <a href="<?php echo e(route('home')); ?>" class="inline-block px-8 py-3.5 gradient-brand text-white rounded-2xl font-syne font-bold shadow-lg shadow-emerald/30">🏠 হোমে ফিরুন</a>
    </div>
</div>


<div id="checkout-form-wrap" style="background:#f7fdf9;" class="min-h-screen px-4 py-8">
    <div class="max-w-5xl mx-auto">

        <div class="flex items-center gap-3 mb-7">
            <a href="<?php echo e(route('home')); ?>" class="bg-white border rounded-lg px-3.5 py-2 text-sm font-syne font-semibold text-gray-600 flex items-center gap-1.5">← ফিরুন</a>
            <div>
                <h1 class="font-syne font-extrabold text-xl">🧾 Checkout</h1>
                <p class="text-gray-400 text-sm">অর্ডার সম্পন্ন করুন</p>
            </div>
        </div>

        <?php if(auth()->guard()->guest()): ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-2xl px-5 py-4 mb-6 flex items-center gap-3">
                <span class="text-2xl">⚠️</span>
                <div class="flex-1">
                    <div class="font-syne font-bold text-yellow-800 text-sm">Login করা নেই</div>
                    <div class="text-yellow-700 text-sm mt-0.5">অর্ডার দিতে হলে আগে login করতে হবে।</div>
                </div>
                <button type="button" onclick="openLoginModal()" class="px-4 py-2 bg-emerald text-white rounded-lg font-syne font-bold text-sm shrink-0">Login করুন</button>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-6 items-start">

            
            <form id="checkout-form" onsubmit="return submitCheckout(event)" class="flex flex-col gap-5">
                <?php echo csrf_field(); ?>
                <div class="bg-white rounded-3xl p-7" style="box-shadow:0 2px 12px rgba(0,0,0,0.06);">
                    <h2 class="font-syne font-extrabold mb-5 flex items-center gap-2">🏠 Delivery Information</h2>

                    <div id="checkout-error" class="hidden bg-red-50 border border-red-200 text-red-600 rounded-xl px-3.5 py-2.5 mb-4 text-sm font-semibold"></div>

                    <div class="flex flex-col gap-4">
                        <div>
                            <label class="block font-syne font-bold text-sm text-gray-700 mb-1.5">Full Name *</label>
                            <input name="name" value="<?php echo e(auth()->user()->name ?? ''); ?>" placeholder="আপনার পুরো নাম" required
                                   class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald">
                        </div>
                        <div>
                            <label class="block font-syne font-bold text-sm text-gray-700 mb-1.5">Phone Number *</label>
                            <input name="phone" placeholder="01XXXXXXXXX" maxlength="11" required
                                   class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald">
                        </div>
                        <div>
                            <label class="block font-syne font-bold text-sm text-gray-700 mb-1.5">Delivery Address *</label>
                            <textarea name="address" rows="3" required placeholder="সম্পূর্ণ ঠিকানা লিখুন — রাস্তা, এলাকা, জেলা..."
                                      class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald resize-y"></textarea>
                        </div>
                        <div>
                            <label class="block font-syne font-bold text-sm text-gray-700 mb-1.5">Order Notes <span class="text-gray-400 font-normal">(optional)</span></label>
                            <textarea name="notes" rows="2" placeholder="বিশেষ নির্দেশনা থাকলে লিখুন..."
                                      class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-3 text-sm outline-none focus:border-emerald resize-y"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-7" style="box-shadow:0 2px 12px rgba(0,0,0,0.06);">
                    <h2 class="font-syne font-extrabold mb-5">💳 Payment Method *</h2>
                    <div class="flex flex-col gap-3">
                        <?php $__currentLoopData = [['id'=>'cod','label'=>'Cash on Delivery','bn'=>'ডেলিভারিতে পরিশোধ','icon'=>'💵','color'=>'#059669'],['id'=>'bkash','label'=>'bKash','bn'=>'মোবাইল পেমেন্ট','icon'=>'📱','color'=>'#e91e8c'],['id'=>'nagad','label'=>'Nagad','bn'=>'মোবাইল পেমেন্ট','icon'=>'🔴','color'=>'#f97316']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex items-center gap-3.5 px-5 py-4 rounded-2xl border-2 cursor-pointer payment-option" style="border-color:<?php echo e($i===0 ? $pm['color'] : '#e5e7eb'); ?>; background:<?php echo e($i===0 ? $pm['color'].'10' : '#fafafa'); ?>;">
                                <input type="radio" name="payment" value="<?php echo e($pm['id']); ?>" <?php echo e($i===0 ? 'checked' : ''); ?> class="accent-emerald w-4 h-4" onchange="selectPayment(this)" data-color="<?php echo e($pm['color']); ?>">
                                <span class="text-2xl"><?php echo e($pm['icon']); ?></span>
                                <div>
                                    <div class="font-syne font-bold text-sm"><?php echo e($pm['label']); ?></div>
                                    <div class="text-xs text-gray-400"><?php echo e($pm['bn']); ?></div>
                                </div>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </form>

            
            <div class="sticky top-6">
                <div class="bg-white rounded-3xl overflow-hidden" style="box-shadow:0 2px 12px rgba(0,0,0,0.06);">
                    <div class="px-6 py-5" style="background:linear-gradient(135deg,#0a2e1e,#0d9f6e);">
                        <h3 class="font-syne font-extrabold text-white">📋 Order Summary</h3>
                        <p class="text-white/65 text-sm mt-0.5"><?php echo e(count($cart)); ?>টি আইটেম</p>
                    </div>

                    <div class="px-6 py-4 border-b border-gray-100 max-h-[280px] overflow-y-auto">
                        <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center gap-2.5 py-2 border-b border-gray-50">
                                <div class="w-9 h-9 rounded-lg bg-mist flex items-center justify-center text-lg shrink-0">💊</div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-bold text-sm truncate"><?php echo e($item['name']); ?></div>
                                    <div class="text-xs text-gray-400">৳<?php echo e($item['price']); ?> × <?php echo e($item['qty']); ?></div>
                                </div>
                                <div class="font-syne font-extrabold text-emerald text-sm shrink-0">৳<?php echo e($item['price'] * $item['qty']); ?></div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="px-6 py-4 border-b border-gray-100">
                        <div class="flex justify-between mb-2 text-sm text-gray-500"><span>Subtotal</span><span class="font-semibold">৳<?php echo e($total); ?></span></div>
                        <div class="flex justify-between text-sm text-gray-500"><span>Delivery</span><span class="font-semibold <?php echo e($deliveryFee===0 ? 'text-emerald-dark' : ''); ?>"><?php echo e($deliveryFee===0 ? '🎉 বিনামূল্যে' : '৳'.$deliveryFee); ?></span></div>
                    </div>
                    <div class="px-6 py-4 flex justify-between items-center">
                        <span class="font-syne font-bold text-gray-700 text-sm">Total</span>
                        <span class="font-syne font-black text-2xl gradient-text">৳<?php echo e($grandTotal); ?></span>
                    </div>

                    <div class="px-6 pb-6">
                        <button type="submit" form="checkout-form" id="place-order-btn" <?php echo e(count($cart) === 0 ? 'disabled' : ''); ?>

                                class="w-full py-3.5 gradient-brand rounded-2xl text-white font-syne font-extrabold shadow-lg shadow-emerald/30 flex items-center justify-center gap-2 disabled:opacity-50">
                            ✅ Place Order
                        </button>
                        <?php if(auth()->guard()->guest()): ?>
                            <p class="text-center text-xs text-amber-500 mt-2 font-semibold">⚠️ Login required to complete order</p>
                        <?php endif; ?>
                        <div class="flex justify-center gap-4 mt-4 pt-4 border-t border-gray-100">
                            <?php $__currentLoopData = ['🔒 Secure','🚚 Fast Delivery','✅ Genuine']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="text-xs text-gray-400 font-semibold"><?php echo e($b); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function selectPayment(el) {
    document.querySelectorAll('.payment-option').forEach(l => { l.style.borderColor = '#e5e7eb'; l.style.background = '#fafafa'; });
    const color = el.dataset.color;
    el.closest('.payment-option').style.borderColor = color;
    el.closest('.payment-option').style.background = color + '10';
}

async function submitCheckout(e) {
    e.preventDefault();
    const btn = document.getElementById('place-order-btn');
    const errBox = document.getElementById('checkout-error');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> অর্ডার হচ্ছে...';

    try {
        const form = document.getElementById('checkout-form');
        const res = await fetch("<?php echo e(route('checkout.store')); ?>", {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: new FormData(form)
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('checkout-form-wrap').classList.add('hidden');
            document.getElementById('checkout-success').classList.remove('hidden');
            document.getElementById('success-order-id').textContent = 'অর্ডার #' + data.order_id;
            document.getElementById('success-msg').textContent = data.msg;
        } else {
            errBox.textContent = data.msg || (data.errors ? Object.values(data.errors)[0][0] : 'অর্ডার দেওয়া যায়নি। আবার চেষ্টা করুন।');
            errBox.classList.remove('hidden');
        }
    } catch (err) {
        errBox.textContent = '⚠️ Server connection error। আবার চেষ্টা করুন।';
        errBox.classList.remove('hidden');
    }
    btn.disabled = false;
    btn.innerHTML = '✅ Place Order';
    return false;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/checkout/index.blade.php ENDPATH**/ ?>