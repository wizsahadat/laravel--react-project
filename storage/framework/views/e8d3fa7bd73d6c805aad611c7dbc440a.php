<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> — MediCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { syne: ['Syne', 'sans-serif'], dm: ['DM Sans', 'sans-serif'] },
            colors: { emerald: { DEFAULT: '#0d9f6e', dark: '#076b49', light: '#d1fae5' }, mist: '#f0fdf8' }
        } } }
    </script>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body class="font-dm bg-mist text-ink antialiased">
<div class="flex min-h-screen">

    
    <aside class="w-64 shrink-0 text-white flex flex-col" style="background:linear-gradient(180deg,#0a2e1e 0%,#0d1f16 100%);">
        <div class="p-6 flex items-center gap-2.5 border-b border-white/10">
            <div class="w-10 h-10 rounded-xl gradient-brand flex items-center justify-center text-xl">🌿</div>
            <div>
                <div class="font-syne font-extrabold text-lg">MediCare</div>
                <div class="text-[0.65rem] text-white/50 tracking-widest font-semibold -mt-0.5">ADMIN PANEL</div>
            </div>
        </div>

        <nav class="flex-1 p-4 flex flex-col gap-1">
            <?php $r = request()->routeIs(...); ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.dashboard') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
                📊 <span>ড্যাশবোর্ড<br><span class="text-[0.65rem] font-normal opacity-70">Dashboard</span></span>
            </a>
            <a href="<?php echo e(route('admin.medicines.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.medicines.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
                💊 <span>ওষুধের তালিকা<br><span class="text-[0.65rem] font-normal opacity-70">Medicines</span></span>
            </a>
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.orders.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
                📦 <span>অর্ডার<br><span class="text-[0.65rem] font-normal opacity-70">Orders</span></span>
            </a>
            <a href="<?php echo e(route('admin.users.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.users.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
                👥 <span>ব্যবহারকারী<br><span class="text-[0.65rem] font-normal opacity-70">Users</span></span>
            </a>
            <a href="<?php echo e(route('admin.inventory.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.inventory.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
                🧾 <span>ইনভেন্টরি<br><span class="text-[0.65rem] font-normal opacity-70">Inventory</span></span>
            </a>

            <a href="<?php echo e(route('admin.prescriptions.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.prescriptions.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
            📋 <span>প্রেসক্রিপশন<br><span class="text-[0.65rem] font-normal opacity-70">Prescriptions</span></span>
            </a>
            <a href="<?php echo e(route('admin.delivery.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.delivery.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
        🚚 <span>ডেলিভারি<br><span class="text-[0.65rem] font-normal opacity-70">Delivery</span></span>
            </a>
            <a href="<?php echo e(route('admin.sales.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.sales.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
            💰 <span>বিক্রির হিসাব<br><span class="text-[0.65rem] font-normal opacity-70">Sales</span></span>
            </a>
            <a href="<?php echo e(route('admin.settings.index')); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm <?php echo e($r('admin.settings.*') ? 'bg-emerald text-white' : 'text-white/70 hover:bg-white/5'); ?>">
            ⚙️ <span>সেবাসমূহ<br><span class="text-[0.65rem] font-normal opacity-70">Services</span></span>
                </a>

        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-2 px-3 py-2 mb-2">
                <div class="w-8 h-8 rounded-full bg-emerald flex items-center justify-center font-bold text-sm">A</div>
                <div class="leading-tight">
                    <div class="text-sm font-bold">Admin</div>
                    <div class="text-[0.65rem] text-white/50">Administrator</div>
                </div>
            </div>
            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold text-rose-300 hover:bg-rose-500/10">🚪 Logout</button>
            </form>
        </div>
    </aside>

    
    <main class="flex-1 p-8 overflow-x-hidden">
        <?php if(session('success')): ?>
            <div class="bg-emerald-light border border-emerald/30 text-emerald-dark rounded-xl px-4 py-3 text-sm font-medium mb-6"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm font-medium mb-6"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
</body>
</html>
<?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/layout.blade.php ENDPATH**/ ?>