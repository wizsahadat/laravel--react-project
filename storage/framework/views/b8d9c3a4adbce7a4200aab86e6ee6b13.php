<div id="login-modal" onclick="if(event.target===this) closeLoginModal()" class="fixed inset-0 z-[80] bg-black/60 backdrop-blur-sm items-center justify-center p-4">
    <div class="bg-white rounded-3xl w-full max-w-3xl overflow-hidden shadow-2xl grid grid-cols-1 md:grid-cols-2">

        
        <div class="hidden md:flex flex-col items-center justify-center text-center p-12 relative overflow-hidden" style="background:linear-gradient(160deg,#0a2e1e 0%,#0d9f6e 100%);">
            <div class="text-5xl mb-4 relative">🌿</div>
            <h2 class="font-syne font-extrabold text-2xl text-white mb-3 relative">MediCare Pharmacy</h2>
            <p class="text-white/70 text-sm leading-relaxed relative">Login করুন — order দিন, prescription upload করুন, order track করুন।</p>
            <div class="mt-6 flex flex-col gap-2 relative">
                <div class="text-sm text-white/80">✅ Genuine medicines</div>
                <div class="text-sm text-white/80">🚚 Fast home delivery</div>
                <div class="text-sm text-white/80">🕐 24/7 service</div>
            </div>
        </div>

        
        <div class="p-8 relative">
            <button onclick="closeLoginModal()" class="absolute top-6 right-6 text-2xl text-gray-400">×</button>

            <h2 id="auth-title" class="font-syne font-extrabold text-2xl mb-1">Welcome Back!</h2>
            <p id="auth-subtitle" class="text-gray-400 text-sm mb-5">আপনার account-এ login করুন</p>

            <div class="grid grid-cols-2 bg-gray-100 rounded-xl p-1 mb-5">
                <button id="tab-login" onclick="switchAuthTab('login')" class="py-2 rounded-lg font-syne font-bold text-sm bg-white text-emerald shadow-sm">Login</button>
                <button id="tab-register" onclick="switchAuthTab('register')" class="py-2 rounded-lg font-syne font-bold text-sm text-gray-400">Register</button>
            </div>

            <div id="auth-error" class="hidden bg-red-50 border border-red-200 text-red-600 rounded-xl px-3.5 py-2.5 mb-4 text-sm"></div>
            <div id="auth-success" class="hidden bg-emerald-light border border-emerald/40 text-emerald-dark rounded-xl px-3.5 py-2.5 mb-4 text-sm"></div>

            <form id="auth-form" class="flex flex-col gap-2.5" onsubmit="return submitAuthForm(event)">
                <?php echo csrf_field(); ?>
                <input id="auth-name" type="text" name="name" placeholder="আপনার নাম" class="hidden w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input id="auth-email" type="email" name="email" placeholder="Email Address" required class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input id="auth-phone" type="text" name="phone" placeholder="Phone Number (01XXXXXXXXX)" class="hidden w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <input id="auth-password" type="password" name="password" placeholder="Password" required class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">

                <button type="submit" id="auth-submit-btn" class="w-full py-3.5 mt-2 gradient-brand rounded-xl font-syne font-bold text-white shadow-lg shadow-emerald/30">
                    → Login করুন
                </button>
            </form>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\user\Downloads\medicare-merged\medicare-merged\resources\views/partials/login-modal.blade.php ENDPATH**/ ?>