<div class="medicine-card bg-white rounded-3xl border overflow-hidden relative" style="border-color:rgba(13,159,110,0.1);box-shadow:0 2px 12px rgba(0,0,0,0.04);">
    <div class="absolute top-3 left-3 z-10 rounded-md px-2 py-0.5 text-white text-[0.68rem] font-extrabold font-syne tracking-wide"
         style="background:<?php echo e($m->type === 'OTC' ? '#0d9f6e' : '#f43f5e'); ?>;"><?php echo e($m->type); ?></div>

    <div class="h-40 flex items-center justify-center overflow-hidden" style="background:linear-gradient(135deg,#f0fdf8,#e6ffee);">
        <img src="<?php echo e($m->image_url); ?>" alt="<?php echo e($m->name); ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?php echo e(asset('images/default.png')); ?>'">
    </div>

    <div class="p-4">
        <div class="text-[0.7rem] font-bold text-emerald font-syne tracking-wide uppercase mb-1"><?php echo e($m->company ?: $m->company_name ?: 'Unknown'); ?></div>
        <h3 class="font-syne font-bold text-base mb-0.5"><?php echo e($m->name); ?></h3>
        <p class="text-sm text-gray-400 mb-4"><?php echo e($m->generic_name); ?></p>

        <div class="flex items-center justify-between">
            <div class="font-syne font-extrabold text-lg gradient-text">৳<?php echo e($m->price); ?></div>
            <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="add-to-cart-form" onsubmit="return addToCartForm(event, this)">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="medicine_id" value="<?php echo e($m->medicine_id); ?>">
                <button type="submit" class="w-9 h-9 rounded-xl gradient-brand text-white text-lg shadow-md shadow-emerald/30">+</button>
            </form>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/partials/medicine-card.blade.php ENDPATH**/ ?>