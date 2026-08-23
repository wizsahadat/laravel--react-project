<?php $__env->startSection('title', 'Sales'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <h1 class="font-syne font-extrabold text-2xl">💰 বিক্রির হিসাব</h1>
    <form method="GET" class="flex gap-2 items-center flex-wrap">
        <input type="date" name="from" value="<?php echo e($from); ?>" class="border-2 border-gray-200 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-emerald">
        <span class="text-gray-400">থেকে</span>
        <input type="date" name="to" value="<?php echo e($to); ?>" class="border-2 border-gray-200 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-emerald">
        <button class="gradient-brand rounded-xl px-4 py-2 font-syne font-bold text-sm text-white">দেখুন</button>
    </form>
</div>

<div class="grid gap-5 mb-8" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));">
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #0d9f6e;">
        <div class="font-syne font-extrabold text-2xl">৳<?php echo e(number_format($totalSales, 2)); ?></div>
        <div class="text-sm text-gray-400 mt-1">মোট বিক্রি</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #8b5cf6;">
        <div class="font-syne font-extrabold text-2xl"><?php echo e($totalOrders); ?></div>
        <div class="text-sm text-gray-400 mt-1">মোট অর্ডার</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border-2" style="border-color:rgba(13,159,110,0.08);border-top:4px solid #f97316;">
        <div class="font-syne font-extrabold text-2xl">৳<?php echo e(number_format($avgOrderValue, 2)); ?></div>
        <div class="text-sm text-gray-400 mt-1">গড় অর্ডার মূল্য</div>
    </div>
</div>

<div class="grid gap-6" style="grid-template-columns:1.4fr 1fr;">

    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">দৈনিক বিক্রি</h2>
        <?php $__empty_1 = true; $__currentLoopData = $dailySales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                <span class="text-sm text-gray-500"><?php echo e(\Carbon\Carbon::parse($row->day)->format('d M, Y')); ?></span>
                <span class="text-xs text-gray-400"><?php echo e($row->orders); ?> অর্ডার</span>
                <span class="font-syne font-bold text-emerald text-sm">৳<?php echo e(number_format($row->total, 2)); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-gray-400 text-sm">এই সময়ে কোনো বিক্রি নেই।</p>
        <?php endif; ?>
    </div>

    <div class="flex flex-col gap-6">
        <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
            <h2 class="font-syne font-bold text-lg mb-4">পেমেন্ট মেথড অনুযায়ী</h2>
            <?php $__empty_1 = true; $__currentLoopData = $paymentBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                    <span class="text-sm font-semibold uppercase"><?php echo e($p->payment); ?></span>
                    <span class="text-xs text-gray-400"><?php echo e($p->count); ?>টি</span>
                    <span class="font-syne font-bold text-emerald text-sm">৳<?php echo e(number_format($p->total, 2)); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-400 text-sm">ডাটা নেই।</p>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
            <h2 class="font-syne font-bold text-lg mb-4">সর্বাধিক বিক্রিত ওষুধ</h2>
            <?php $__empty_1 = true; $__currentLoopData = $topMedicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
                    <span class="text-sm font-semibold"><?php echo e($m->name); ?></span>
                    <span class="text-xs text-gray-400"><?php echo e($m->sold); ?> sold</span>
                    <span class="font-syne font-bold text-emerald text-sm">৳<?php echo e(number_format($m->revenue, 2)); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-400 text-sm">ডাটা নেই।</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Downloads\medicare-merged\medicare-merged\resources\views/admin/sales/index.blade.php ENDPATH**/ ?>