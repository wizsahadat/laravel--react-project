<?php $__env->startSection('title', 'All Medicines — MediCare Pharmacy'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen" style="background:#f7fdf9;">

    <div class="px-4 sm:px-6 py-12" style="background:linear-gradient(135deg,#0a2e1e,#0d9f6e);">
        <div class="max-w-7xl mx-auto">
            <h1 class="font-syne font-extrabold text-white mb-2" style="font-size:clamp(1.8rem,4vw,2.8rem);">All Medicines</h1>
            <p class="text-white/70"><?php echo e($medicines->total()); ?> medicine available</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

        
        <form method="GET" action="<?php echo e(route('products.index')); ?>" class="bg-white rounded-3xl p-6 mb-8 flex flex-wrap gap-4 items-center" style="box-shadow:0 4px 20px rgba(0,0,0,0.06);">
            <div class="flex-1 min-w-[220px] flex items-center gap-2 bg-mist border-2 border-emerald/20 rounded-xl px-3.5 py-2">
                <span>🔍</span>
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="Medicine বা generic name..." class="border-none outline-none bg-transparent text-sm flex-1">
            </div>

            <select name="category" class="border-2 border-emerald/20 bg-mist rounded-xl px-3.5 py-2 text-sm outline-none" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->category_id); ?>" <?php if(request('category') == $c->category_id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <div class="flex gap-1.5">
                <?php $__currentLoopData = ['' => 'ALL', 'OTC' => 'OTC', 'Prescription' => 'RX']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="submit" name="type" value="<?php echo e($val); ?>"
                        class="px-4 py-2 rounded-lg font-syne font-bold text-sm <?php echo e(request('type', '') === $val ? 'bg-emerald text-white' : 'bg-gray-100 text-gray-500'); ?>"><?php echo e($label); ?></button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <select name="sort" class="border-2 border-emerald/20 bg-mist rounded-xl px-3.5 py-2 text-sm outline-none" onchange="this.form.submit()">
                <option value="name" <?php if(request('sort','name')==='name'): echo 'selected'; endif; ?>>Name A-Z</option>
                <option value="price_asc" <?php if(request('sort')==='price_asc'): echo 'selected'; endif; ?>>Price: Low → High</option>
                <option value="price_desc" <?php if(request('sort')==='price_desc'): echo 'selected'; endif; ?>>Price: High → Low</option>
            </select>
        </form>

        
        <?php if($medicines->isEmpty()): ?>
            <div class="text-center py-16 bg-white rounded-3xl">
                <div class="text-5xl mb-4">🔍</div>
                <h3 class="font-syne font-bold text-lg mb-2">কোনো medicine পাওয়া যায়নি</h3>
                <p class="text-gray-400">অন্য keyword বা filter চেষ্টা করুন</p>
            </div>
        <?php else: ?>
            <div class="grid gap-5" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));">
                <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.medicine-card', ['m' => $m], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-10">
                <?php echo e($medicines->links()); ?>

            </div>
        <?php endif; ?>
    </div>

    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/products/index.blade.php ENDPATH**/ ?>