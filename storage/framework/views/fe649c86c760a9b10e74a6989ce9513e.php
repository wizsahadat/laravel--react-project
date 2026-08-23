<?php $__env->startSection('title', 'AI Assistant — MediCare'); ?>
<?php $__env->startSection('content'); ?>

<div style="background:linear-gradient(135deg,#0a2e1e,#0d9f6e);padding:2.5rem 1.5rem;text-align:center;">
    <div class="inline-flex items-center gap-2 bg-white/15 rounded-full px-4 py-1.5 mb-4 font-syne font-bold text-xs text-emerald-200 tracking-widest">✨ AI POWERED PHARMACY ASSISTANT</div>
    <h1 class="font-syne font-extrabold text-3xl text-white">MediCare AI Assistant</h1>
    <p class="text-white/70 text-sm mt-2">ওষুধ সম্পর্কিত যেকোনো প্রশ্ন করুন — বাংলা বা English এ</p>
</div>

<div class="max-w-3xl mx-auto px-4 py-8">

    <div class="flex flex-wrap gap-2 mb-5" id="quick-questions">
        <?php $__currentLoopData = [
            '💊 Napa Extra এর ডোজ কী?',
            '🤧 জ্বরের জন্য কোন ওষুধ ভালো?',
            '❤️ উচ্চ রক্তচাপের ওষুধ কোনগুলো?',
            '⚠️ Paracetamol এর side effects কী?',
            '🧠 ঘুমের সমস্যায় কী খাওয়া যায়?',
            '💉 Antibiotic কতদিন খেতে হয়?',
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="quick-q text-xs font-semibold border-2 border-emerald/20 text-emerald-dark rounded-full px-3.5 py-2 hover:bg-emerald-light transition"><?php echo e($q); ?></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="bg-white rounded-3xl border-2 shadow-sm flex flex-col" style="border-color:rgba(13,159,110,0.1);height:60vh;">
        <div id="chat-box" class="flex-1 overflow-y-auto p-5 space-y-4"></div>

        <div class="border-t border-gray-100 p-3 flex gap-2">
            <input id="chat-input" type="text" placeholder="আপনার প্রশ্ন লিখুন..."
                   class="flex-1 border-2 border-gray-200 rounded-full px-4 py-2.5 text-sm outline-none focus:border-emerald">
            <button id="chat-send" class="gradient-brand rounded-full px-5 py-2.5 font-syne font-bold text-sm text-white shrink-0">পাঠান →</button>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-4">⚠️ এই তথ্য শুধুমাত্র সাধারণ ধারণার জন্য — গুরুতর সমস্যায় অবশ্যই ডাক্তারের পরামর্শ নিন।</p>
</div>

<script>
(function() {
    const box = document.getElementById('chat-box');
    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('chat-send');
    let messages = [];
    let loading = false;

    function addBubble(role, content) {
        const wrap = document.createElement('div');
        wrap.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';
        const bubble = document.createElement('div');
        bubble.className = role === 'user'
            ? 'gradient-brand text-white rounded-2xl rounded-br-sm px-4 py-2.5 text-sm max-w-[80%] whitespace-pre-wrap'
            : 'bg-mist text-ink rounded-2xl rounded-bl-sm px-4 py-2.5 text-sm max-w-[80%] whitespace-pre-wrap border border-emerald/10';
        bubble.textContent = content;
        wrap.appendChild(bubble);
        box.appendChild(wrap);
        box.scrollTop = box.scrollHeight;
        return bubble;
    }

    addBubble('assistant', 'আসসালামুয়ালাইকুম! আমি MediCare AI Assistant 🌿\n\nআমি আপনার ওষুধ সম্পর্কিত যেকোনো প্রশ্নের উত্তর দিতে পারি।\n\nআজ কীভাবে সাহায্য করতে পারি?');

    async function send(text) {
        const msg = (text ?? input.value).trim();
        if (!msg || loading) return;
        input.value = '';
        addBubble('user', msg);
        messages.push({ role: 'user', content: msg });
        loading = true;
        const thinking = addBubble('assistant', 'লিখছি...');

        try {
            const res = await fetch('<?php echo e(route('ai.chat')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify({ messages }),
            });
            const data = await res.json();
            thinking.textContent = data.success ? data.reply : ('⚠️ ' + (data.msg || 'সমস্যা হয়েছে।'));
            if (data.success) messages.push({ role: 'assistant', content: data.reply });
        } catch (e) {
            thinking.textContent = '⚠️ সংযোগে সমস্যা হয়েছে। আবার চেষ্টা করুন।';
        }
        loading = false;
        box.scrollTop = box.scrollHeight;
    }

    sendBtn.addEventListener('click', () => send());
    input.addEventListener('keydown', e => { if (e.key === 'Enter') send(); });
    document.querySelectorAll('.quick-q').forEach(btn => {
        btn.addEventListener('click', () => send(btn.textContent.trim()));
    });
})();
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\user\Downloads\medicare-merged\medicare-merged\resources\views/ai.blade.php ENDPATH**/ ?>