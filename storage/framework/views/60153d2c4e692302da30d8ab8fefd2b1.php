
<div id="rx-modal" class="hidden fixed inset-0 z-[9600] bg-black/70 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeRxModal()">
    <div class="bg-white rounded-3xl w-full max-w-lg max-h-[92vh] overflow-hidden flex flex-col shadow-2xl">

        
        <div class="px-6 py-5 flex items-center justify-between shrink-0" style="background:linear-gradient(135deg,#0a2e1e,#0d9f6e);">
            <div class="flex items-center gap-2.5">
                <span class="text-2xl">📋</span>
                <div>
                    <div class="font-syne font-extrabold text-white text-base">প্রেসক্রিপশন পাঠান</div>
                    <div class="text-white/60 text-xs">ছবি তুলুন বা গ্যালারি থেকে বেছে নিন</div>
                </div>
            </div>
            <button onclick="closeRxModal()" class="w-8 h-8 rounded-full bg-white/20 text-white text-lg flex items-center justify-center">×</button>
        </div>

        
        <div id="rx-progress" class="flex justify-center gap-2 py-3.5 bg-gray-50 shrink-0">
            <?php $__currentLoopData = ['choose','preview','form']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center gap-2">
                    <div data-dot="<?php echo e($s); ?>" class="w-7 h-7 rounded-full flex items-center justify-center font-syne font-bold text-xs text-white bg-gray-300"><?php echo e($i + 1); ?></div>
                    <?php if($i < 2): ?><div data-line="<?php echo e($s); ?>" class="w-6 h-0.5 bg-gray-300"></div><?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="flex-1 overflow-y-auto">
            <div id="rx-error" class="hidden mx-5 mt-5 bg-red-50 border-2 border-red-200 text-red-600 text-sm font-semibold rounded-xl px-3.5 py-2.5"></div>

            
            <div id="rx-step-choose" class="p-5">
                <?php if(auth()->guard()->guest()): ?>
                    <div class="bg-yellow-50 border-2 border-yellow-200 text-amber-800 text-sm rounded-xl px-4 py-3 mb-5">
                        ⚠️ প্রেসক্রিপশন পাঠাতে <button onclick="closeRxModal();openLoginModal();" class="text-emerald font-bold underline">Login করুন</button>
                    </div>
                <?php endif; ?>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div onclick="rxStartCamera()" class="border-2 border-dashed border-emerald rounded-2xl p-8 text-center cursor-pointer bg-emerald/[0.04] hover:bg-emerald/10 transition">
                        <div class="text-4xl mb-2">📷</div>
                        <div class="font-syne font-bold text-sm text-emerald">ক্যামেরা</div>
                        <div class="text-xs text-gray-400 mt-1">এখনই ছবি তুলুন</div>
                    </div>
                    <div onclick="document.getElementById('rx-gallery-input').click()" class="border-2 border-dashed rounded-2xl p-8 text-center cursor-pointer transition" style="border-color:#6366f1;background:rgba(99,102,241,0.04);">
                        <div class="text-4xl mb-2">🖼️</div>
                        <div class="font-syne font-bold text-sm" style="color:#6366f1;">গ্যালারি</div>
                        <div class="text-xs text-gray-400 mt-1">ফোন থেকে বেছে নিন</div>
                    </div>
                </div>
                <input id="rx-gallery-input" type="file" accept="image/*" class="hidden">
                <div class="bg-mist rounded-xl px-4 py-3 text-xs text-emerald-dark leading-relaxed">
                    💡 <strong>টিপস:</strong> প্রেসক্রিপশনটি পরিষ্কার আলোতে ছবি তুলুন। সব লেখা স্পষ্ট থাকতে হবে।
                </div>
            </div>

            
            <div id="rx-step-camera" class="hidden relative bg-black" style="min-height:300px;">
                <video id="rx-video" autoplay playsinline muted class="w-full block object-cover" style="max-height:55vh;"></video>
                <canvas id="rx-canvas" class="hidden"></canvas>
                <div class="p-4 bg-black/80 flex justify-around items-center">
                    <button onclick="rxStopCamera();rxShowStep('choose')" class="bg-white/15 rounded-full px-4.5 py-2.5 text-white text-sm font-semibold">← ফিরুন</button>
                    <button onclick="rxCapturePhoto()" class="w-16 h-16 rounded-full bg-white border-4 border-emerald flex items-center justify-center text-2xl">📷</button>
                    <button onclick="rxSwitchCamera()" class="bg-white/15 rounded-full px-4.5 py-2.5 text-white text-sm font-semibold">🔄 ঘুরান</button>
                </div>
            </div>

            
            <div id="rx-step-preview" class="hidden p-5">
                <div class="rounded-2xl overflow-hidden border-2 border-gray-200 mb-4 relative">
                    <img id="rx-preview-img" class="w-full object-contain bg-gray-50 block" style="max-height:320px;">
                </div>
                <p class="text-center text-gray-400 text-sm mb-4">ছবিটি কি স্পষ্ট? সব লেখা পড়া যাচ্ছে?</p>
                <div class="grid grid-cols-2 gap-3">
                    <button onclick="rxResetImage();rxShowStep('choose')" class="py-3 bg-gray-100 rounded-xl font-syne font-bold text-gray-600">← আবার তুলুন</button>
                    <button onclick="rxShowStep('form')" class="py-3 gradient-brand rounded-xl font-syne font-bold text-white shadow-md shadow-emerald/30">এগিয়ে যান →</button>
                </div>
            </div>

            
            <div id="rx-step-form" class="hidden p-5">
                <div class="flex items-center gap-3 bg-mist rounded-xl p-3.5 mb-5">
                    <img id="rx-form-thumb" class="w-14 h-14 rounded-lg object-cover border-2 border-emerald-light">
                    <div>
                        <div class="font-syne font-bold text-sm text-emerald-dark">✅ প্রেসক্রিপশন ছবি প্রস্তুত</div>
                        <button onclick="rxShowStep('preview')" class="text-emerald text-xs underline mt-0.5">পরিবর্তন করুন</button>
                    </div>
                </div>

                <div class="flex flex-col gap-3.5">
                    <div>
                        <label class="block font-syne font-bold text-xs text-gray-500 uppercase tracking-wide mb-1.5">আপনার নাম *</label>
                        <input id="rx-name" type="text" placeholder="পুরো নাম লিখুন" class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                    </div>
                    <div>
                        <label class="block font-syne font-bold text-xs text-gray-500 uppercase tracking-wide mb-1.5">মোবাইল নম্বর *</label>
                        <input id="rx-phone" type="text" placeholder="01XXXXXXXXX" maxlength="11" class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                    </div>
                    <div>
                        <label class="block font-syne font-bold text-xs text-gray-500 uppercase tracking-wide mb-1.5">ডেলিভারি ঠিকানা</label>
                        <div class="flex gap-2">
                            <input id="rx-location" type="text" placeholder="ঠিকানা লিখুন অথবা GPS দিয়ে নিন" class="flex-1 border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                            <button onclick="rxGetLocation()" title="GPS থেকে location নিন" class="px-3.5 border-2 border-emerald rounded-xl bg-mist text-emerald text-lg shrink-0">📍</button>
                        </div>
                        <div id="rx-gps-status" class="hidden text-xs text-emerald-dark mt-1">✅ GPS location নেওয়া হয়েছে</div>
                    </div>
                    <div>
                        <label class="block font-syne font-bold text-xs text-gray-500 uppercase tracking-wide mb-1.5">কত দিনের ওষুধ লাগবে?</label>
                        <select id="rx-duration" class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald cursor-pointer">
                            <option value="">— বেছে নিন —</option>
                            <option value="3 দিন">৩ দিন</option>
                            <option value="5 দিন">৫ দিন</option>
                            <option value="7 দিন">৭ দিন</option>
                            <option value="10 দিন">১০ দিন</option>
                            <option value="15 দিন">১৫ দিন</option>
                            <option value="30 দিন">৩০ দিন / ১ মাস</option>
                            <option value="চলমান">চলমান (Ongoing)</option>
                            <option value="অন্যান্য">অন্যান্য</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-syne font-bold text-xs text-gray-500 uppercase tracking-wide mb-1.5">অতিরিক্ত তথ্য <span class="text-gray-300 normal-case font-normal">(optional)</span></label>
                        <textarea id="rx-notes" rows="2" placeholder="যেমন: রোগীর বয়স, এলার্জি, বিশেষ নির্দেশনা..." class="w-full border-2 border-gray-200 bg-gray-50 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald resize-y"></textarea>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 mt-5">
                    <button onclick="rxShowStep('preview')" class="col-span-1 py-3.5 bg-gray-100 rounded-xl font-syne font-bold text-gray-600">← ফিরুন</button>
                    <button id="rx-submit-btn" onclick="rxSubmit()" class="col-span-2 py-3.5 gradient-brand rounded-xl font-syne font-extrabold text-white shadow-lg shadow-emerald/30">📤 প্রেসক্রিপশন পাঠান</button>
                </div>
            </div>

            
            <div id="rx-step-success" class="hidden p-6 text-center">
                <div class="text-6xl mb-4">✅</div>
                <h3 class="font-syne font-extrabold text-xl mb-2">প্রেসক্রিপশন জমা হয়েছে!</h3>
                <p id="rx-success-msg" class="text-gray-500 text-sm leading-relaxed mb-6"></p>
                <button onclick="closeRxModal()" class="px-8 py-3.5 gradient-brand rounded-2xl font-syne font-bold text-white">✓ বন্ধ করুন</button>
            </div>
        </div>
    </div>
</div>

<script>
let rxImgFile = null, rxImgPreviewUrl = '', rxCoords = null, rxStream = null, rxFacing = 'environment';

function rxShowStep(step) {
    ['choose','camera','preview','form','success'].forEach(s => {
        document.getElementById('rx-step-' + s).classList.toggle('hidden', s !== step);
    });
    const order = ['choose','preview','form'];
    const idx = order.indexOf(step === 'camera' ? 'choose' : step);
    order.forEach((s, i) => {
        const dot = document.querySelector(`[data-dot="${s}"]`);
        const line = document.querySelector(`[data-line="${s}"]`);
        const active = i <= idx;
        dot.style.background = active ? '#0d9f6e' : '#d1d5db';
        if (line) line.style.background = i < idx ? '#0d9f6e' : '#d1d5db';
    });
    document.getElementById('rx-progress').classList.toggle('hidden', step === 'success');
    rxError('');
}

function rxError(msg) {
    const el = document.getElementById('rx-error');
    if (!msg) { el.classList.add('hidden'); return; }
    el.textContent = '⚠️ ' + msg;
    el.classList.remove('hidden');
}

function openRxModal() {
    document.getElementById('rx-modal').classList.remove('hidden');
    rxShowStep('choose');
}

function closeRxModal() {
    document.getElementById('rx-modal').classList.add('hidden');
    rxStopCamera();
    rxResetImage();
    document.getElementById('rx-name').value = '';
    document.getElementById('rx-phone').value = '';
    document.getElementById('rx-location').value = '';
    document.getElementById('rx-duration').value = '';
    document.getElementById('rx-notes').value = '';
    document.getElementById('rx-gps-status').classList.add('hidden');
    rxCoords = null;
}

function rxResetImage() {
    rxImgFile = null;
    rxImgPreviewUrl = '';
}

// ── Camera ──
async function rxStartCamera() {
    rxError('');
    try {
        rxStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: rxFacing, width: { ideal: 1280 }, height: { ideal: 960 } } });
        rxShowStep('camera');
        setTimeout(() => { document.getElementById('rx-video').srcObject = rxStream; }, 100);
    } catch (err) {
        rxError(err.name === 'NotAllowedError' ? '📷 Camera permission দিন। Browser settings এ camera allow করুন।' : 'Camera চালু করা যায়নি। Gallery থেকে ছবি দিন।');
    }
}

function rxStopCamera() {
    if (rxStream) { rxStream.getTracks().forEach(t => t.stop()); rxStream = null; }
}

async function rxSwitchCamera() {
    rxStopCamera();
    rxFacing = rxFacing === 'environment' ? 'user' : 'environment';
    rxStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: rxFacing } });
    document.getElementById('rx-video').srcObject = rxStream;
}

function rxCapturePhoto() {
    const v = document.getElementById('rx-video'), c = document.getElementById('rx-canvas');
    c.width = v.videoWidth; c.height = v.videoHeight;
    c.getContext('2d').drawImage(v, 0, 0);
    c.toBlob(blob => {
        if (!blob) return;
        rxImgFile = new File([blob], `prescription_${Date.now()}.jpg`, { type: 'image/jpeg' });
        rxImgPreviewUrl = URL.createObjectURL(blob);
        rxStopCamera();
        document.getElementById('rx-preview-img').src = rxImgPreviewUrl;
        rxShowStep('preview');
    }, 'image/jpeg', 0.92);
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('rx-gallery-input').addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;
        if (file.size > 8 * 1024 * 1024) { rxError('ছবির সাইজ ৮MB এর বেশি হতে পারবে না'); return; }
        rxImgFile = file;
        rxImgPreviewUrl = URL.createObjectURL(file);
        document.getElementById('rx-preview-img').src = rxImgPreviewUrl;
        rxShowStep('preview');
    });
});

// ── GPS ──
function rxGetLocation() {
    if (!navigator.geolocation) { document.getElementById('rx-location').value = 'Location supported নয়'; return; }
    navigator.geolocation.getCurrentPosition(async pos => {
        const { latitude: lat, longitude: lng } = pos.coords;
        rxCoords = { lat, lng };
        try {
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`);
            const data = await res.json();
            document.getElementById('rx-location').value = data.display_name || `${lat.toFixed(4)}, ${lng.toFixed(4)}`;
        } catch {
            document.getElementById('rx-location').value = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;
        }
        document.getElementById('rx-gps-status').classList.remove('hidden');
    }, () => { document.getElementById('rx-location').value = 'Location নেওয়া যায়নি'; });
}

// ── Submit ──
async function rxSubmit() {
    rxError('');
    const name = document.getElementById('rx-name').value.trim();
    const phone = document.getElementById('rx-phone').value.trim();

    if (!name) { rxError('আপনার নাম দিন'); return; }
    if (!phone) { rxError('ফোন নম্বর দিন'); return; }
    if (!/^01[3-9]\d{8}$/.test(phone)) { rxError('সঠিক মোবাইল নম্বর দিন'); return; }

    const btn = document.getElementById('rx-submit-btn');
    btn.disabled = true;
    btn.textContent = 'পাঠানো হচ্ছে...';

    const fd = new FormData();
    if (rxImgFile) fd.append('image', rxImgFile);
    fd.append('patient_name', name);
    fd.append('phone', phone);
    fd.append('location', document.getElementById('rx-location').value.trim());
    fd.append('duration', document.getElementById('rx-duration').value);
    fd.append('notes', document.getElementById('rx-notes').value.trim());
    if (rxCoords) { fd.append('lat', rxCoords.lat); fd.append('lng', rxCoords.lng); }

    try {
        const res = await fetch('<?php echo e(route('prescriptions.store')); ?>', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: fd,
        });
        const data = await res.json();
        if (data.success) {
            document.getElementById('rx-success-msg').textContent = data.msg;
            rxShowStep('success');
        } else {
            rxError(data.msg || 'Submit হয়নি। আবার চেষ্টা করুন।');
        }
    } catch (e) {
        rxError('সার্ভারে সংযোগ করা যায়নি।');
    }
    btn.disabled = false;
    btn.textContent = '📤 প্রেসক্রিপশন পাঠান';
}
</script>
<?php /**PATH C:\Users\user\Downloads\medicare-merged\medicare-merged\resources\views/partials/prescription-modal.blade.php ENDPATH**/ ?>