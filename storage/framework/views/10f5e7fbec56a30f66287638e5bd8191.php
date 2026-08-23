<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'MediCare Pharmacy — For Better Health'); ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        syne: ['Syne', 'sans-serif'],
                        dm: ['DM Sans', 'sans-serif'],
                        serifitalic: ['Instrument Serif', 'serif'],
                    },
                    colors: {
                        emerald: { DEFAULT: '#0d9f6e', dark: '#076b49', light: '#d1fae5' },
                        mist: '#f0fdf8',
                        ink: '#0d1117',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body class="font-dm bg-mist text-ink antialiased">

<?php echo $__env->make('partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<main>
    <?php if(session('success')): ?>
        <div class="max-w-3xl mx-auto mt-4 px-4">
            <div class="bg-emerald-light border border-emerald/30 text-emerald-dark rounded-xl px-4 py-3 text-sm font-medium">
                <?php echo e(session('success')); ?>

            </div>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<?php echo $__env->make('partials.cart-sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('partials.login-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('partials.prescription-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\user\Downloads\medicare-merged\medicare-merged\resources\views/layouts/app.blade.php ENDPATH**/ ?>