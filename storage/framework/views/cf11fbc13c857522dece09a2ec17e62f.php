<?php $__env->startSection('title', 'MediCare Pharmacy — Your Health, Our Priority'); ?>

<?php
$categoryIcons = ['Cardiology'=>'❤️','Allergy'=>'🤧','Neurology'=>'🧠','Antibiotics'=>'💊','Vitamins'=>'🍎','Respiratory'=>'🫁','Orthopedic'=>'🦴','Eye Care'=>'👁️','Paracetamol'=>'💊','Gastroenterologist'=>'🫀','Diabetes'=>'🩺'];
$categoryColors = ['Cardiology'=>'#fee2e2','Allergy'=>'#fef3c7','Neurology'=>'#ede9fe','Antibiotics'=>'#fce7f3','Vitamins'=>'#d1fae5','Respiratory'=>'#e0f2fe','Orthopedic'=>'#fef9c3','Eye Care'=>'#f3e8ff'];
$features = [
    ['icon'=>'🛡️','title'=>'100% Genuine Medicines','desc'=>'সরকার অনুমোদিত, licensed companies থেকে সংগৃহীত সকল medicine।','color'=>'#0d9f6e'],
    ['icon'=>'📋','title'=>'Detailed Drug Information','desc'=>'Dosage, side effects, contraindications, generic name সহ বিস্তারিত তথ্য।','color'=>'#8b5cf6'],
    ['icon'=>'🚚','title'=>'Fast Home Delivery','desc'=>'ঢাকায় ২৪ ঘণ্টা এবং অন্যান্য শহরে ৭২ ঘণ্টার মধ্যে নিশ্চিত delivery।','color'=>'#f97316'],
    ['icon'=>'🔍','title'=>'Smart Search','desc'=>'Generic name বা brand name দিয়ে দ্রুত medicine খুঁজুন।','color'=>'#0ea5e9'],
    ['icon'=>'👨‍⚕️','title'=>'Pharmacist Consultation','desc'=>'Expert pharmacist থেকে পরামর্শ নিন বিনামূল্যে।','color'=>'#ec4899'],
    ['icon'=>'🔒','title'=>'Secure Payments','desc'=>'bKash, Nagad, Card সহ নিরাপদ payment options।','color'=>'#10b981'],
];
?>

<?php $__env->startSection('content'); ?>


<section class="relative min-h-[80vh] flex items-center overflow-hidden" style="background:linear-gradient(135deg,#0a2e1e 0%,#0d4a32 50%,#125e40 100%);">
    <div class="absolute inset-0" style="background-image: radial-gradient(circle at 20% 50%, #0d9f6e22 0%, transparent 50%), radial-gradient(circle at 80% 20%, #0d9f6e15 0%, transparent 40%);"></div>

    <?php for($i = 0; $i < 10; $i++): ?>
        <div class="absolute rounded-full animate-float" style="width:<?php echo e(20+($i%4)*15); ?>px;height:<?php echo e(10+($i%3)*6); ?>px;background:#0d9f6e18;left:<?php echo e(($i*9)%100); ?>%;top:<?php echo e(($i*13+10)%90); ?>%;animation-delay:<?php echo e($i*0.3); ?>s;"></div>
    <?php endfor; ?>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 w-full">
        <div class="max-w-2xl">
            <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 mb-6 animate-fadeUp" style="background:#0d9f6e22;border:1px solid #0d9f6e44;">
                <span>💊</span>
                <span class="font-syne font-bold text-xs text-emerald tracking-wider">MEDICARE PHARMACY</span>
            </div>
            <h1 class="font-syne font-extrabold text-white leading-tight mb-1 animate-fadeUp delay-1" style="font-size:clamp(2.5rem,6vw,4.5rem);">Your Health,</h1>
            <h1 class="font-serifitalic text-emerald leading-tight mb-6 animate-fadeUp delay-2" style="font-size:clamp(2.5rem,6vw,4.5rem);">Our Priority</h1>
            <p class="text-white/75 mb-10 max-w-md animate-fadeUp delay-3" style="font-size:clamp(1rem,2vw,1.2rem);">Genuine medicines, and fast doorstep delivery</p>

            <div class="flex gap-4 flex-wrap animate-fadeUp delay-4">
                <a href="<?php echo e(route('products.index')); ?>" class="gradient-brand rounded-2xl px-7 py-3.5 font-syne font-bold text-white shadow-xl shadow-emerald/40 flex items-center gap-2 hover:-translate-y-0.5 transition-transform">💊 Browse Medicines</a>
                <a href="<?php echo e(route('categories.index')); ?>" class="rounded-2xl px-7 py-3.5 font-syne font-bold text-white flex items-center gap-2 border-2 border-white/30 bg-white/10 backdrop-blur hover:bg-white/20">📋 View Categories</a>
            </div>
        </div>

        <div class="flex gap-8 mt-16 flex-wrap">
            <?php $__currentLoopData = [['900+','Medicines'],['10','Categories'],['24hr','Dhaka Delivery'],['100%','Genuine']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$num,$label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                    <div class="font-syne font-extrabold text-2xl text-emerald"><?php echo e($num); ?></div>
                    <div class="text-sm text-white/60 font-medium"><?php echo e($label); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="py-20 px-4 sm:px-6 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <div class="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs tracking-widest uppercase">Browse by Category</div>
            <h2 class="font-syne font-extrabold mb-3" style="font-size:clamp(1.8rem,4vw,2.8rem);">Medicine Categories</h2>
            <p class="text-gray-400">আপনার প্রয়োজন অনুযায়ী medicine খুঁজুন</p>
        </div>
        <div class="grid gap-4" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr));">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $icon = $categoryIcons[$cat->name] ?? '💉'; $color = $categoryColors[$cat->name] ?? '#f0fdf4'; ?>
                <a href="<?php echo e(route('products.index', ['category' => $cat->category_id])); ?>"
                   class="category-tile bg-white border-2 rounded-2xl p-6 text-center block" style="border-color:rgba(13,159,110,0.1);">
                    <div class="w-14 h-14 rounded-2xl mx-auto mb-3 flex items-center justify-center text-2xl" style="background:<?php echo e($color); ?>;"><?php echo e($icon); ?></div>
                    <div class="font-syne font-bold text-sm mb-1"><?php echo e($cat->name); ?></div>
                    <div class="text-xs text-gray-400"><?php echo e($cat->medicine_count); ?> medicines</div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section class="py-20 px-4 sm:px-6" style="background:#f7fdf9;">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-end justify-between mb-10 flex-wrap gap-4">
            <div>
                <div class="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-3 font-syne font-bold text-xs tracking-widest uppercase">Featured</div>
                <h2 class="font-syne font-extrabold" style="font-size:clamp(1.5rem,3vw,2.2rem);">Popular Medicines</h2>
                <p class="text-gray-400 mt-1">Click করুন — Dosage, Side Effects, Generic Name সহ বিস্তারিত দেখুন</p>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="border-2 border-emerald rounded-xl px-5 py-2.5 font-syne font-bold text-sm text-emerald hover:bg-emerald hover:text-white transition-colors">View All →</a>
        </div>

        <?php if($featured->isEmpty()): ?>
            <p class="text-center text-gray-400 py-12">কোনো featured medicine নেই।</p>
        <?php else: ?>
            <div class="grid gap-5" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));">
                <?php $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.medicine-card', ['m' => $m], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>


<section class="py-20 px-4 sm:px-6 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <div class="inline-block bg-emerald/10 text-emerald rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs tracking-widest uppercase">Why Medicare</div>
            <h2 class="font-serifitalic" style="font-size:clamp(2rem,4vw,3rem);">আমাদের বিশেষত্ব</h2>
        </div>
        <div class="grid gap-5" style="grid-template-columns:repeat(auto-fill,minmax(300px,1fr));">
            <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white border-2 rounded-2xl p-7 hover:-translate-y-1 transition-transform" style="border-color:rgba(13,159,110,0.08);border-top:4px solid <?php echo e($f['color']); ?>;">
                    <div class="w-13 h-13 rounded-2xl flex items-center justify-center text-2xl mb-4" style="width:52px;height:52px;background:<?php echo e($f['color']); ?>22;"><?php echo e($f['icon']); ?></div>
                    <h3 class="font-syne font-bold mb-2"><?php echo e($f['title']); ?></h3>
                    <p class="text-sm text-gray-500 leading-relaxed"><?php echo e($f['desc']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<?php echo $__env->make('partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/home.blade.php ENDPATH**/ ?>