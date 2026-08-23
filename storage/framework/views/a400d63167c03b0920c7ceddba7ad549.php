<?php $__env->startSection('title', 'Prescriptions'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">📋 Prescriptions</h1>
        <p class="text-gray-400 text-sm mt-1">মোট <?php echo e($prescriptions->total()); ?>টি প্রেসক্রিপশন জমা হয়েছে</p>
    </div>
    <form method="GET">
        <select name="status" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald">
            <option value="">সব Status</option>
            <?php $__currentLoopData = ['pending','reviewed','approved','rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s); ?>" <?php echo e($status === $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
</div>

<div class="grid gap-5">
    <?php $__empty_1 = true; $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-2xl border-2 p-5 flex gap-5 flex-wrap" style="border-color:rgba(13,159,110,0.08);">
            <?php if($rx->image_url): ?>
                <a href="<?php echo e($rx->image_url); ?>" target="_blank" class="shrink-0">
                    <img src="<?php echo e($rx->image_url); ?>" class="w-28 h-28 rounded-xl object-cover border-2 border-gray-100">
                </a>
            <?php else: ?>
                <div class="w-28 h-28 rounded-xl bg-mist flex items-center justify-center text-3xl shrink-0">📄</div>
            <?php endif; ?>

            <div class="flex-1 min-w-[200px]">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-syne font-bold"><?php echo e($rx->patient_name); ?></span>
                    <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full"
                          style="background:<?php echo e($rx->status === 'pending' ? '#fef3c7' : ($rx->status === 'rejected' ? '#fee2e2' : '#d1fae5')); ?>;"><?php echo e($rx->status); ?></span>
                </div>
                <div class="text-sm text-gray-500 mt-1">📞 <?php echo e($rx->phone); ?> <?php if($rx->user): ?> · <?php echo e($rx->user->email); ?> <?php endif; ?></div>
                <?php if($rx->location): ?><div class="text-sm text-gray-500">📍 <?php echo e($rx->location); ?></div><?php endif; ?>
                <?php if($rx->duration): ?><div class="text-sm text-gray-500">💊 <?php echo e($rx->duration); ?> এর ওষুধ লাগবে</div><?php endif; ?>
                <?php if($rx->notes): ?><div class="text-sm text-gray-500 mt-1">📝 <?php echo e($rx->notes); ?></div><?php endif; ?>
                <div class="text-xs text-gray-400 mt-2"><?php echo e(optional($rx->created_at)->format('d M, Y h:i A')); ?></div>
            </div>

            <form action="<?php echo e(route('admin.prescriptions.status', $rx->id)); ?>" method="POST" class="flex flex-col gap-2 shrink-0 w-full sm:w-56">
                <?php echo csrf_field(); ?>
                <select name="status" class="border-2 border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:border-emerald">
                    <?php $__currentLoopData = ['pending','reviewed','approved','rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($s); ?>" <?php echo e($rx->status === $s ? 'selected' : ''); ?>><?php echo e(ucfirst($s)); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="admin_note" value="<?php echo e($rx->admin_note); ?>" placeholder="Admin note (optional)"
                       class="border-2 border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:border-emerald">
                <button class="gradient-brand rounded-xl px-4 py-2 font-syne font-bold text-sm text-white">আপডেট করুন</button>
            </form>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="bg-white rounded-2xl border-2 p-8 text-center text-gray-400" style="border-color:rgba(13,159,110,0.08);">কোনো প্রেসক্রিপশন জমা হয়নি।</div>
    <?php endif; ?>
</div>

<div class="mt-6"><?php echo e($prescriptions->links()); ?></div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/prescriptions/index.blade.php ENDPATH**/ ?>