<?php $__env->startSection('title', 'Medicine Categories — MediCare Pharmacy'); ?>

<?php
$categoryIcons = ['Cardiology'=>'❤️','Allergy'=>'🤧','Neurology'=>'🧠','Antibiotics'=>'💊','Vitamins'=>'🍎','Respiratory'=>'🫁','Orthopedic'=>'🦴','Eye Care'=>'👁️','Paracetamol'=>'💊','Gastroenterologist'=>'🫀'];
$categoryColors = [
    'Cardiology' => ['bg'=>'#fee2e2','accent'=>'#ef4444'],
    'Allergy' => ['bg'=>'#fef3c7','accent'=>'#f59e0b'],
    'Neurology' => ['bg'=>'#ede9fe','accent'=>'#8b5cf6'],
    'Antibiotics' => ['bg'=>'#fce7f3','accent'=>'#ec4899'],
    'Vitamins' => ['bg'=>'#d1fae5','accent'=>'#10b981'],
    'Respiratory' => ['bg'=>'#e0f2fe','accent'=>'#0ea5e9'],
    'Orthopedic' => ['bg'=>'#fef9c3','accent'=>'#eab308'],
    'Eye Care' => ['bg'=>'#f3e8ff','accent'=>'#a855f7'],
    'Gastroenterologist' => ['bg'=>'#ffedd5','accent'=>'#f97316'],
];
$default = ['bg'=>'#f0fdf4','accent'=>'#0d9f6e'];
?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen" style="background:#f7fdf9;">
    <div class="px-4 sm:px-6 py-12 text-center" style="background:linear-gradient(135deg,#1a1040,#3b1f7a);">
        <div class="inline-block rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs tracking-widest uppercase" style="background:rgba(139,92,246,0.2);color:#a78bfa;">Browse by Category</div>
        <h1 class="font-syne font-extrabold text-white mb-3" style="font-size:clamp(2rem,4vw,3rem);">Medicine Categories</h1>
        <p class="text-white/70">আপনার প্রয়োজন অনুযায়ী medicine খুঁজুন</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid gap-6" style="grid-template-columns:repeat(auto-fill,minmax(280px,1fr));">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $icon = $categoryIcons[$cat->name] ?? '💉'; $colors = $categoryColors[$cat->name] ?? $default; ?>
                <a href="<?php echo e(route('products.index', ['category' => $cat->category_id])); ?>"
                   class="category-tile bg-white border-2 rounded-3xl p-8 flex items-center gap-5"
                   style="border-color:rgba(13,159,110,0.1);box-shadow:0 2px 12px rgba(0,0,0,0.04);">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl shrink-0" style="background:<?php echo e($colors['bg']); ?>;"><?php echo e($icon); ?></div>
                    <div class="flex-1">
                        <h3 class="font-syne font-extrabold mb-1.5"><?php echo e($cat->name); ?></h3>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full" style="background:linear-gradient(90deg,<?php echo e($colors['accent']); ?>,<?php echo e($colors['accent']); ?>88);width:<?php echo e(min(100, ($cat->medicine_count/210)*100)); ?>%;"></div>
                            </div>
                            <span class="text-xs text-gray-400 shrink-0"><?php echo e($cat->medicine_count); ?></span>
                        </div>
                    </div>
                    <div class="shrink-0" style="color:<?php echo e($colors['accent']); ?>;">→</div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/categories/index.blade.php ENDPATH**/ ?>