<?php $__env->startSection('title', 'Settings'); ?>
<?php $__env->startSection('content'); ?>

<h1 class="font-syne font-extrabold text-2xl mb-6">⚙️ সেবাসমূহ ও সেটিংস</h1>

<form action="<?php echo e(route('admin.settings.update')); ?>" method="POST" class="flex flex-col gap-6 max-w-2xl">
    <?php echo csrf_field(); ?>

    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">🚚 ডেলিভারি চার্জ</h2>
        <div class="grid gap-4" style="grid-template-columns:1fr 1fr;">
            <div>
                <label class="text-xs font-bold text-gray-500 mb-1 block">ডেলিভারি চার্জ (৳)</label>
                <input type="number" step="0.01" name="delivery_charge" value="<?php echo e(old('delivery_charge', $settings['delivery_charge'])); ?>"
                       class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 mb-1 block">এই টাকার উপরে ফ্রি ডেলিভারি (৳)</label>
                <input type="number" step="0.01" name="free_delivery_threshold" value="<?php echo e(old('free_delivery_threshold', $settings['free_delivery_threshold'])); ?>"
                       class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
            </div>
        </div>
        <div class="mt-4">
            <label class="text-xs font-bold text-gray-500 mb-1 block">ডেলিভারি এলাকা (একটা লাইনে একটা)</label>
            <textarea name="delivery_areas" rows="4" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald"><?php echo e(old('delivery_areas', $settings['delivery_areas'])); ?></textarea>
        </div>
    </div>

    <div class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
        <h2 class="font-syne font-bold text-lg mb-4">💳 পেমেন্ট মেথড</h2>
        <div class="flex flex-col gap-3">
            <label class="flex items-center gap-2.5">
                <input type="checkbox" name="cod_enabled" <?php echo e($settings['cod_enabled'] === '1' ? 'checked' : ''); ?> class="w-4 h-4 accent-emerald">
                <span class="text-sm font-semibold">Cash on Delivery (COD)</span>
            </label>
            <label class="flex items-center gap-2.5">
                <input type="checkbox" name="bkash_enabled" <?php echo e($settings['bkash_enabled'] === '1' ? 'checked' : ''); ?> class="w-4 h-4 accent-emerald">
                <span class="text-sm font-semibold">bKash</span>
            </label>
            <div class="pl-6">
                <label class="text-xs font-bold text-gray-500 mb-1 block">bKash নম্বর</label>
                <input type="text" name="bkash_number" value="<?php echo e(old('bkash_number', $settings['bkash_number'])); ?>"
                       class="w-full max-w-xs border-2 border-gray-200 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-emerald">
            </div>
            <label class="flex items-center gap-2.5">
                <input type="checkbox" name="nagad_enabled" <?php echo e($settings['nagad_enabled'] === '1' ? 'checked' : ''); ?> class="w-4 h-4 accent-emerald">
                <span class="text-sm font-semibold">Nagad</span>
            </label>
            <div class="pl-6">
                <label class="text-xs font-bold text-gray-500 mb-1 block">Nagad নম্বর</label>
                <input type="text" name="nagad_number" value="<?php echo e(old('nagad_number', $settings['nagad_number'])); ?>"
                       class="w-full max-w-xs border-2 border-gray-200 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-emerald">
            </div>
        </div>
    </div>

    <button type="submit" class="gradient-brand rounded-xl px-6 py-3 font-syne font-bold text-white shadow-md shadow-emerald/30 self-start">✓ সেটিংস সেভ করুন</button>
</form>

<div class="bg-amber-50 border-2 border-amber-200 text-amber-800 text-sm rounded-xl px-4 py-3 mt-6 max-w-2xl">
    💡 এই সেটিংস এখন ডাটাবেজে সেভ হচ্ছে। Checkout পেজে এই মান অনুযায়ী delivery charge/payment option automatic দেখাতে চাইলে বলবেন — সেটা পরের ধাপে যুক্ত করে দেব।
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\JEE\Downloads\medicare-laravel-react-merged (1)\medicare-merged\resources\views/admin/settings/index.blade.php ENDPATH**/ ?>