<?php $__env->startSection('title', 'Delivery'); ?>
<?php $__env->startSection('content'); ?>

<h1 class="font-syne font-extrabold text-2xl mb-6">🚚 Delivery</h1>

<div class="grid gap-6" style="grid-template-columns:1.3fr 1fr;">

    
    <div>
        <div class="bg-white rounded-2xl border-2 overflow-hidden mb-6" style="border-color:rgba(13,159,110,0.08);">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                        <th class="p-4">Name</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Area</th>
                        <th class="p-4">Orders</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $deliveryMen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="border-b border-gray-50 hover:bg-mist/50">
                            <td class="p-4 font-semibold"><?php echo e($d->name); ?></td>
                            <td class="p-4 text-gray-500"><?php echo e($d->phone); ?></td>
                            <td class="p-4 text-gray-500"><?php echo e($d->area); ?></td>
                            <td class="p-4 font-bold text-emerald"><?php echo e($d->orders_count); ?></td>
                            <td class="p-4">
                                <form action="<?php echo e(route('admin.delivery.update', $d->delivery_man_id)); ?>" method="POST" class="inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <input type="hidden" name="name" value="<?php echo e($d->name); ?>">
                                    <input type="hidden" name="phone" value="<?php echo e($d->phone); ?>">
                                    <input type="hidden" name="email" value="<?php echo e($d->email); ?>">
                                    <input type="hidden" name="vehicle" value="<?php echo e($d->vehicle); ?>">
                                    <input type="hidden" name="area" value="<?php echo e($d->area); ?>">
                                    <select name="status" onchange="this.form.submit()" class="text-xs font-bold uppercase px-2 py-1 rounded-full border-0 outline-none cursor-pointer"
                                            style="background:<?php echo e($d->status === 'active' ? '#d1fae5' : '#fee2e2'); ?>;">
                                        <option value="active" <?php echo e($d->status === 'active' ? 'selected' : ''); ?>>Active</option>
                                        <option value="inactive" <?php echo e($d->status === 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                                    </select>
                                </form>
                            </td>
                            <td class="p-4">
                                <form action="<?php echo e(route('admin.delivery.destroy', $d->delivery_man_id)); ?>" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button class="text-rose-500 font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="p-8 text-center text-gray-400">এখনো কোনো ডেলিভারি ম্যান যোগ করা হয়নি।</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
            <h2 class="font-syne font-bold text-lg mb-4">➕ নতুন ডেলিভারি ম্যান যোগ করুন</h2>
            <form action="<?php echo e(route('admin.delivery.store')); ?>" method="POST" class="grid gap-4" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
                <?php echo csrf_field(); ?>
                <input type="text" name="name" placeholder="নাম *" required class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="text" name="phone" placeholder="ফোন নম্বর *" required class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="email" name="email" placeholder="ইমেইল" class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="text" name="vehicle" placeholder="যানবাহন (Bike/Cycle)" class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input type="text" name="area" placeholder="এলাকা" class="border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <button class="gradient-brand rounded-xl px-4 py-2.5 font-syne font-bold text-sm text-white">যোগ করুন</button>
            </form>
        </div>
    </div>

    
    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">📦 Assign করা বাকি অর্ডার</h2>
        <?php $__empty_1 = true; $__currentLoopData = $unassignedOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="border-b border-gray-100 last:border-0 py-3">
                <div class="flex items-center justify-between mb-2">
                    <span class="font-semibold text-sm">#<?php echo e($o->order_id); ?> — <?php echo e($o->name ?: 'Guest'); ?></span>
                    <span class="font-syne font-bold text-emerald text-sm">৳<?php echo e(number_format($o->total, 2)); ?></span>
                </div>
                <div class="text-xs text-gray-400 mb-2"><?php echo e($o->address ?: $o->delivery_address); ?></div>
                <form action="<?php echo e(route('admin.delivery.assign', $o->order_id)); ?>" method="POST" class="flex gap-2">
                    <?php echo csrf_field(); ?>
                    <select name="delivery_man_id" required class="flex-1 border-2 border-gray-200 rounded-lg px-2.5 py-1.5 text-xs outline-none focus:border-emerald">
                        <option value="">— ডেলিভারি ম্যান বেছে নিন —</option>
                        <?php $__currentLoopData = $deliveryMen->where('status', 'active'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($d->delivery_man_id); ?>"><?php echo e($d->name); ?> (<?php echo e($d->area); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <button class="gradient-brand rounded-lg px-3 py-1.5 font-syne font-bold text-xs text-white shrink-0">Assign</button>
                </form>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400 text-sm">সব অর্ডার assign করা আছে।</p>
        <?php endif; ?>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/delivery/index.blade.php ENDPATH**/ ?>