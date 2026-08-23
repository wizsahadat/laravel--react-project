<?php $__env->startSection('title', 'Orders'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">📦 Orders</h1>
        <p class="text-gray-400 text-sm mt-1">মোট <?php echo e($orders->total()); ?>টি অর্ডার</p>
    </div>
    <form method="GET" class="flex gap-2">
        <select name="status" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald">
            <option value="">সব Status</option>
            <?php $__currentLoopData = ['pending','processing','shipped','delivered','cancelled']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s); ?>" <?php echo e($status === $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
</div>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">Order #</th>
                <th class="p-4">Customer</th>
                <th class="p-4">Phone</th>
                <th class="p-4">Total</th>
                <th class="p-4">Payment</th>
                <th class="p-4">Status</th>
                <th class="p-4">Date</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 font-semibold">#<?php echo e($o->order_id); ?></td>
                    <td class="p-4"><?php echo e($o->name ?: ($o->user->name ?? 'Guest')); ?></td>
                    <td class="p-4 text-gray-500"><?php echo e($o->phone); ?></td>
                    <td class="p-4 font-bold">৳<?php echo e(number_format($o->total, 2)); ?></td>
                    <td class="p-4 uppercase text-xs text-gray-500"><?php echo e($o->payment); ?></td>
                    <td class="p-4">
                        <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full"
                              style="background:<?php echo e($o->status === 'pending' ? '#fef3c7' : ($o->status === 'cancelled' ? '#fee2e2' : '#d1fae5')); ?>;"><?php echo e($o->status); ?></span>
                    </td>
                    <td class="p-4 text-gray-400 text-xs"><?php echo e(optional($o->created_at)->format('d M, Y')); ?></td>
                    <td class="p-4">
                        <a href="<?php echo e(route('admin.orders.show', $o->order_id)); ?>" class="text-emerald font-semibold hover:underline">Details</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="p-8 text-center text-gray-400">কোনো অর্ডার নেই।</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6"><?php echo e($orders->links()); ?></div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>