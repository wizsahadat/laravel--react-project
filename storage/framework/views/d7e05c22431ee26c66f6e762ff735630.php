<?php $__env->startSection('title', 'Medicines'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">💊 Medicines</h1>
        <p class="text-gray-400 text-sm mt-1">মোট <?php echo e($medicines->total()); ?>টি ওষুধ</p>
    </div>
    <div class="flex gap-3">
        <form method="GET" class="flex">
            <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Medicine খুঁজুন..."
                   class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald w-56">
        </form>
        <a href="<?php echo e(route('admin.medicines.create')); ?>" class="gradient-brand rounded-xl px-5 py-2.5 font-syne font-bold text-sm text-white shadow-md shadow-emerald/30">+ নতুন ওষুধ</a>
    </div>
</div>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">#</th>
                <th class="p-4">Image</th>
                <th class="p-4">Name</th>
                <th class="p-4">Generic</th>
                <th class="p-4">Company</th>
                <th class="p-4">Price</th>
                <th class="p-4">Stock</th>
                <th class="p-4">Type</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 text-gray-400">#<?php echo e($m->medicine_id); ?></td>
                    <td class="p-4">
                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-mist">
                            <img src="<?php echo e($m->image_url); ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?php echo e(asset('images/default.png')); ?>'">
                        </div>
                    </td>
                    <td class="p-4 font-semibold"><?php echo e($m->name); ?></td>
                    <td class="p-4 text-emerald"><?php echo e($m->generic_name); ?></td>
                    <td class="p-4 text-gray-500"><?php echo e($m->company); ?></td>
                    <td class="p-4 font-bold">৳<?php echo e(number_format($m->price, 2)); ?></td>
                    <td class="p-4">
                        <span class="font-bold <?php echo e($m->stock < 10 ? 'text-rose-500' : 'text-emerald-dark'); ?>"><?php echo e($m->stock); ?></span>
                    </td>
                    <td class="p-4">
                        <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full" style="background:<?php echo e($m->type === 'OTC' ? '#d1fae5' : '#fee2e2'); ?>;"><?php echo e($m->type); ?></span>
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="<?php echo e(route('admin.medicines.edit', $m->medicine_id)); ?>" class="text-emerald font-semibold hover:underline">Edit</a>
                            <form action="<?php echo e(route('admin.medicines.destroy', $m->medicine_id)); ?>" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-rose-500 font-semibold hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="9" class="p-8 text-center text-gray-400">কোনো medicine পাওয়া যায়নি।</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6"><?php echo e($medicines->links()); ?></div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/medicines/index.blade.php ENDPATH**/ ?>