<footer class="pt-16 px-4 sm:px-6 text-white/75" style="background:linear-gradient(160deg,#0a2e1e 0%,#0d4a32 60%,#0a3d28 100%);">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-white/10">

            <div>
                <div class="flex items-center gap-2.5 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-white/15 flex items-center justify-center text-xl">🌿</div>
                    <span class="font-syne font-extrabold text-lg text-white">MediCare Pharmacy</span>
                </div>
                <p class="text-sm leading-relaxed text-white/60 max-w-xs">Bangladesh's most reliable online pharmacy. Genuine medicines, detailed drug info, and fast delivery.</p>
            </div>

            <div>
                <h4 class="font-syne font-bold text-white mb-4">Quick Links</h4>
                <div class="flex flex-col gap-2.5 text-sm">
                    <a href="<?php echo e(route('home')); ?>" class="text-white/60 hover:text-white">Home</a>
                    <a href="<?php echo e(route('products.index')); ?>" class="text-white/60 hover:text-white">Products</a>
                    <a href="<?php echo e(route('categories.index')); ?>" class="text-white/60 hover:text-white">Categories</a>
                </div>
            </div>

            <div>
                <h4 class="font-syne font-bold text-white mb-4">Categories</h4>
                <div class="flex flex-col gap-2.5 text-sm">
                    <?php $__currentLoopData = ['Cardiology','Antibiotics','Neurology','Vitamins','Respiratory']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('categories.index')); ?>" class="text-white/60 hover:text-white"><?php echo e($cat); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div>
                <h4 class="font-syne font-bold text-white mb-4">Contact Us</h4>
                <div class="flex flex-col gap-3 text-sm text-white/65">
                    <div class="flex gap-2.5"><span>📍</span><span>Siddhirgonj, Narayangonj</span></div>
                    <div class="flex gap-2.5"><span>📞</span><span>+880 1827505973</span></div>
                    <div class="flex gap-2.5"><span>✉️</span><span>wizsahadat@gmail.com</span></div>
                    <div class="flex gap-2.5"><span>🕐</span><span>Open 24/7</span></div>
                </div>
            </div>
        </div>

        <div class="py-5 flex items-center justify-center text-xs text-white/30">
            <span>© 2026 MediCare Pharmacy — All Rights Reserved</span>
        </div>
    </div>
</footer>
<?php /**PATH C:\xampp\htdocs\medicare-laravel\resources\views/partials/footer.blade.php ENDPATH**/ ?>