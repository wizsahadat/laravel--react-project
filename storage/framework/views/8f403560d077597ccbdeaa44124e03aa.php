<?php $__env->startSection('title', 'Inventory'); ?>
<?php $__env->startSection('content'); ?>

<h1 class="font-syne font-extrabold text-2xl mb-6">🧾 Inventory</h1>

<div class="grid gap-5 mb-8" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #0d9f6e;">
        <div class="font-syne font-extrabold text-2xl"><?php echo e($totalCount); ?></div>
        <div class="text-sm text-gray-400 mt-1">Total Medicines</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #eab308;">
        <div class="font-syne font-extrabold text-2xl"><?php echo e($lowCount); ?></div>
        <div class="text-sm text-gray-400 mt-1">Low Stock (&lt;15)</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #f43f5e;">
        <div class="font-syne font-extrabold text-2xl"><?php echo e($outCount); ?></div>
        <div class="text-sm text-gray-400 mt-1">Out of Stock</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #8b5cf6;">
        <div class="font-syne font-extrabold text-2xl">৳<?php echo e(number_format($totalValue, 2)); ?></div>
        <div class="text-sm text-gray-400 mt-1">Stock Value</div>
    </div>
</div>

<form method="GET" class="flex gap-2 mb-5 flex-wrap">
    <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Medicine খুঁজুন..."
           class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald flex-1 min-w-[200px]">
    <select name="filter" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald">
        <option value="all" <?php echo e($filter === 'all' ? 'selected' : ''); ?>>সব</option>
        <option value="low" <?php echo e($filter === 'low' ? 'selected' : ''); ?>>Low Stock</option>
        <option value="out" <?php echo e($filter === 'out' ? 'selected' : ''); ?>>Out of Stock</option>
    </select>
</form>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">Name</th>
                <th class="p-4">Generic</th>
                <th class="p-4">Category</th>
                <th class="p-4">Company</th>
                <th class="p-4">Price</th>
                <th class="p-4">Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 font-semibold"><?php echo e($m->name); ?></td>
                    <td class="p-4 text-emerald"><?php echo e($m->generic_name); ?></td>
                    <td class="p-4 text-gray-500"><?php echo e($m->category->name ?? '—'); ?></td>
                    <td class="p-4 text-gray-500"><?php echo e($m->company); ?></td>
                    <td class="p-4 font-bold">৳<?php echo e(number_format($m->price, 2)); ?></td>
                    <td class="p-4">
                        <span class="font-bold <?php echo e($m->stock == 0 ? 'text-rose-500' : ($m->stock < 15 ? 'text-amber-500' : 'text-emerald-dark')); ?>"><?php echo e($m->stock); ?></span>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="p-8 text-center text-gray-400">কিছু পাওয়া যায়নি।</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/inventory/index.blade.php ENDPATH**/ ?>