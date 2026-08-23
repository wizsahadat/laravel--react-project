<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — MediCare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { syne: ['Syne', 'sans-serif'], dm: ['DM Sans', 'sans-serif'] },
            colors: { emerald: { DEFAULT: '#0d9f6e', dark: '#076b49' } }
        } } }
    </script>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body class="font-dm min-h-screen flex items-center justify-center p-4" style="background:linear-gradient(160deg,#0a2e1e 0%,#0d9f6e 100%);">

    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm p-8">
        <div class="text-center mb-6">
            <div class="w-14 h-14 rounded-2xl gradient-brand flex items-center justify-center text-2xl mx-auto mb-3">🌿</div>
            <h1 class="font-syne font-extrabold text-xl">MediCare Admin</h1>
            <p class="text-gray-400 text-sm mt-1">Admin Panel এ Login করুন</p>
        </div>

        <?php if($errors->any()): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-3.5 py-2.5 mb-4 text-sm">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.login.post')); ?>" class="flex flex-col gap-3">
            <?php echo csrf_field(); ?>
            <input type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="Admin Email" required
                   class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
            <input type="password" name="password" placeholder="Password" required
                   class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
            <button type="submit" class="w-full py-3.5 mt-2 gradient-brand rounded-xl font-syne font-bold text-white shadow-lg shadow-emerald/30">
                → Login করুন
            </button>
        </form>

        <a href="<?php echo e(route('home')); ?>" class="block text-center text-xs text-gray-400 mt-5 hover:text-emerald">← স্টোরফ্রন্টে ফিরে যান</a>
    </div>

</body>
</html>
<?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/login.blade.php ENDPATH**/ ?>