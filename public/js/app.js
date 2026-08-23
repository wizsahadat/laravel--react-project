// ===== MediCare Pharmacy — Laravel Blade frontend JS =====
// Cart + Auth are session-based on the server. To keep the UI simple and
// reliable (no client-side state duplication), after any cart/auth mutation
// we reload the page — the server re-renders the navbar badge & cart sidebar.

const csrfToken = () => document.querySelector('meta[name=csrf-token]').content;

// ---------- Cart sidebar open/close ----------
function openCart() {
    document.getElementById('cart-overlay').classList.add('open');
    document.getElementById('cart-sidebar').classList.add('open');
}
function closeCart() {
    document.getElementById('cart-overlay').classList.remove('open');
    document.getElementById('cart-sidebar').classList.remove('open');
}

// ---------- Off-canvas nav sidebar (hamburger menu) ----------
function openNavMenu() {
    document.getElementById('nav-sidebar-overlay').classList.add('active');
    document.getElementById('nav-sidebar').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeNavMenu() {
    document.getElementById('nav-sidebar-overlay').classList.remove('active');
    document.getElementById('nav-sidebar').classList.remove('active');
    document.body.style.overflow = '';
}

document.addEventListener('DOMContentLoaded', () => {
    if (sessionStorage.getItem('openCart') === '1') {
        sessionStorage.removeItem('openCart');
        openCart();
    }
});

// ---------- Add to cart (from medicine cards) ----------
async function addToCartForm(e, form) {
    e.preventDefault();
    const btn = form.querySelector('button[type=submit]');
    const original = btn.innerHTML;
    btn.innerHTML = '…';
    try {
        const res = await fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
            body: new FormData(form)
        });
        const data = await res.json();
        if (data.success) {
            btn.innerHTML = '✓';
            sessionStorage.setItem('openCart', '1');
            setTimeout(() => window.location.reload(), 250);
            return false;
        }
    } catch (err) {}
    btn.innerHTML = original;
    return false;
}

// ---------- Update / remove cart quantity (from sidebar) ----------
async function updateCartQty(medicineId, qty) {
    try {
        await fetch('/cart/update', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken()
            },
            body: `medicine_id=${medicineId}&qty=${qty}`
        });
        sessionStorage.setItem('openCart', '1');
        window.location.reload();
    } catch (err) {
        window.location.reload();
    }
}

// ---------- Login modal ----------
let authTab = 'login';

function openLoginModal() {
    document.getElementById('login-modal').classList.add('open');
}
function closeLoginModal() {
    document.getElementById('login-modal').classList.remove('open');
    document.getElementById('auth-error').classList.add('hidden');
    document.getElementById('auth-success').classList.add('hidden');
}

function switchAuthTab(tab) {
    authTab = tab;
    const isLogin = tab === 'login';
    document.getElementById('tab-login').className = 'py-2 rounded-lg font-syne font-bold text-sm ' + (isLogin ? 'bg-white text-emerald shadow-sm' : 'text-gray-400');
    document.getElementById('tab-register').className = 'py-2 rounded-lg font-syne font-bold text-sm ' + (!isLogin ? 'bg-white text-emerald shadow-sm' : 'text-gray-400');
    document.getElementById('auth-title').textContent = isLogin ? 'Welcome Back!' : 'নতুন Account';
    document.getElementById('auth-subtitle').textContent = isLogin ? 'আপনার account-এ login করুন' : 'নতুন account তৈরি করুন';
    document.getElementById('auth-name').classList.toggle('hidden', isLogin);
    document.getElementById('auth-phone').classList.toggle('hidden', isLogin);
    document.getElementById('auth-submit-btn').textContent = isLogin ? '→ Login করুন' : '→ Account তৈরি করুন';
    document.getElementById('auth-error').classList.add('hidden');
    document.getElementById('auth-success').classList.add('hidden');
}

async function submitAuthForm(e) {
    e.preventDefault();
    const errBox = document.getElementById('auth-error');
    const okBox = document.getElementById('auth-success');
    errBox.classList.add('hidden');
    okBox.classList.add('hidden');

    const btn = document.getElementById('auth-submit-btn');
    const originalText = btn.textContent;
    btn.textContent = '⏳ অপেক্ষা করুন...';

    const form = document.getElementById('auth-form');
    const url = authTab === 'login' ? '/login' : '/register';

    try {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken() },
            body: new FormData(form)
        });
        const data = await res.json();
        if (data.success) {
            okBox.textContent = data.msg;
            okBox.classList.remove('hidden');
            setTimeout(() => window.location.reload(), 900);
        } else {
            errBox.textContent = data.msg || (data.errors ? Object.values(data.errors)[0][0] : 'কিছু ভুল হয়েছে।');
            errBox.classList.remove('hidden');
        }
    } catch (err) {
        errBox.textContent = '⚠️ Server connection error।';
        errBox.classList.remove('hidden');
    }
    btn.textContent = originalText;
    return false;
}
