<?php $__env->startSection('title', 'Users'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">👥 Users</h1>
        <p class="text-gray-400 text-sm mt-1">মোট <?php echo e($users->total()); ?>জন ব্যবহারকারী</p>
    </div>
    <form method="GET">
        <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Name বা Email খুঁজুন..."
               class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald w-64">
    </form>
</div>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">#</th>
                <th class="p-4">Name</th>
                <th class="p-4">Email</th>
                <th class="p-4">Phone</th>
                <th class="p-4">Role</th>
                <th class="p-4">Joined</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 text-gray-400">#<?php echo e($u->user_id); ?></td>
                    <td class="p-4 font-semibold"><?php echo e($u->name); ?></td>
                    <td class="p-4 text-gray-500"><?php echo e($u->email); ?></td>
                    <td class="p-4 text-gray-500"><?php echo e($u->phone); ?></td>
                    <td class="p-4">
                        <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full" style="background:<?php echo e($u->role === 'admin' ? '#fee2e2' : '#d1fae5'); ?>;"><?php echo e($u->role); ?></span>
                    </td>
                    <td class="p-4 text-gray-400 text-xs"><?php echo e(optional($u->created_at)->format('d M, Y')); ?></td>
                    <td class="p-4">
                        <?php if($u->role !== 'admin'): ?>
                            <form action="<?php echo e(route('admin.users.destroy', $u->user_id)); ?>" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="text-rose-500 font-semibold hover:underline">Delete</button>
                            </form>
                        <?php else: ?>
                            <span class="text-gray-300 text-xs">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="p-8 text-center text-gray-400">কোনো ব্যবহারকারী পাওয়া যায়নি।</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="mt-6"><?php echo e($users->links()); ?></div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/users/index.blade.php ENDPATH**/ ?>